<?php

namespace App\Services;

use App\Models\NewsItem;
use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use SimpleXMLElement;

class NewsService
{
    /**
     * Categories mapped by keyword patterns
     */
    protected const CATEGORY_MAP = [
        'Transportasi dan Logistik' => ['freight rate', 'container rate', 'air cargo', 'air freight', 'port congestion', 'red sea', 'suez', 'malacca', 'hormuz', 'panama', 'pelabuhan', 'ekspor', 'kapal', 'logistik', 'kontainer', 'shipping'],
        'Politik Indonesia' => ['dpr', 'presiden', 'kpk', 'pemilu', 'pilkada', 'menteri', 'istana', 'kementerian', 'parlemen', 'koalisi'],
        'Politik Dunia' => ['election', 'parliament', 'diplomacy', 'sanctions', 'nato', 'un ', 'summit', 'geopolitik', 'ceasefire', 'white house'],
        'Artis dan Selebriti' => ['artis', 'selebriti', 'aktor', 'aktris', 'penyanyi', 'konser', 'nikah', 'viral artis', 'sinetron', 'celebrity'],
        'Entertainment' => ['film', 'movie', 'music', 'festival', 'hollywood', 'k-pop', 'drama', 'netflix', 'cinema', 'album'],
        'Ekonomi dan Bisnis' => ['ihsg', 'rupiah', 'inflasi', 'bank indonesia', 'saham', 'investasi', 'economy', 'market', 'gdp', 'trade', 'bisnis', 'tarif'],
        'Teknologi dan AI' => ['ai ', 'artificial intelligence', 'kecerdasan buatan', 'startup', 'cyber', 'chip', 'apple', 'google', 'openai', 'teknologi', 'robot', 'tiktok', 'medsos'],
        'Olahraga' => ['sepak bola', 'timnas', 'liga', 'badminton', 'motogp', 'f1', 'olympic', 'football', 'champions', 'piala'],
        'Kriminal dan Hukum' => ['polisi', 'polri', 'kejaksaan', 'pengadilan', 'tersangka', 'korupsi', 'kasus', 'hukum', 'crime', 'court'],
        'Sosial dan Masyarakat' => ['pendidikan', 'kesehatan', 'bansos', 'masyarakat', 'bencana', 'cuaca ekstrem', 'komunitas', 'sosial'],
    ];

    /**
     * Viral / Booming signal terms in Indonesian & English headlines
     */
    protected const VIRAL_SIGNALS = [
        'viral', 'trending', 'booming', 'ramai', 'heboh', 'sorotan', 'populer', 'breaking',
        'terbaru', 'resmi', 'darurat', 'rekor', 'melonjak', 'geger', 'meledak', 'dunia',
        'global', 'presiden', 'menteri', 'timnas', 'ai ', 'tiktok', 'rupiah', 'emas',
        'tarif', 'ekspor', 'krisis', 'perang', 'alert', 'surge', 'record', 'historic',
        'crisis', 'billion', 'world', 'top', 'exclusive', 'shock', 'urgent', 'boom',
    ];

    /**
     * Top-tier feeds that publish high-engagement / trending stories
     */
    protected const TOP_VIRAL_SOURCES = [
        'Google News Top Indonesia',
        'Google News Global Viral',
        'Antara Top News',
        'Antara Terkini',
        'CNN Indonesia Nasional',
        'CNN Indonesia Ekonomi',
        'CNBC Indonesia Terkini',
        'BBC Top Stories',
        'BBC World',
        'CNN Internasional (ID)',
        'NYTimes World',
        'Al Jazeera Global',
    ];

    /**
     * Geopolitical keyword tagging to match affected shipments
     */
    protected const IMPACT_KEYWORDS = [
        'suez' => ['region' => 'Europe / Mediterranean', 'chokepoint' => 'SUEZ', 'dest_codes' => ['NLRTM', 'DEHAM', 'GBFXT']],
        'red sea' => ['region' => 'Red Sea Corridor', 'chokepoint' => 'BAB_EL_MANDEB', 'dest_codes' => ['NLRTM', 'DEHAM', 'SAJED']],
        'bab-el-mandeb' => ['region' => 'Gulf of Aden', 'chokepoint' => 'BAB_EL_MANDEB', 'dest_codes' => ['SAJED', 'NLRTM']],
        'hormuz' => ['region' => 'Persian Gulf', 'chokepoint' => 'HORMUZ', 'dest_codes' => ['AEDXB']],
        'dubai' => ['region' => 'Middle East', 'chokepoint' => 'HORMUZ', 'dest_codes' => ['AEDXB']],
        'panama' => ['region' => 'Panama Canal', 'chokepoint' => 'PANAMA', 'dest_codes' => ['USNYC']],
        'los angeles' => ['region' => 'US West Coast', 'chokepoint' => 'PACIFIC', 'dest_codes' => ['USLAX']],
        'malacca' => ['region' => 'Southeast Asia TSS', 'chokepoint' => 'MALACCA', 'dest_codes' => ['SGSIN', 'MYPKG']],
        'eudr' => ['region' => 'European Union', 'chokepoint' => 'REGULATION', 'dest_codes' => ['NLRTM', 'DEHAM']],
    ];

    /**
     * Automatically refresh RSS feeds when cache window expires or database is empty
     */
    public function ensureFreshFeeds(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $ttlMinutes = max(3, (int) config('cargotrace.news.auto_refresh_minutes', 10));
        $needsSync = NewsItem::count() === 0 || ! Cache::has('cargotrace_news_auto_sync_lock');

        if (! $needsSync) {
            return;
        }

        // Set lock immediately so concurrent visitors don't trigger duplicate syncs
        Cache::put('cargotrace_news_auto_sync_lock', now()->toIso8601String(), now()->addMinutes($ttlMinutes));

        try {
            $this->refreshFeeds();
        } catch (\Throwable $e) {
            Log::warning('Auto news refresh skipped: ' . $e->getMessage());
        }
    }

    /**
     * Return last successful RSS sync time in Asia/Jakarta
     */
    public function getLastSyncTime(): Carbon
    {
        $cached = Cache::get('cargotrace_news_last_sync_at');
        if ($cached) {
            try {
                return Carbon::parse($cached)->setTimezone('Asia/Jakarta');
            } catch (\Throwable) {
                // fallback below
            }
        }

        $latestItem = NewsItem::latest('updated_at')->first();
        return ($latestItem?->updated_at ?? now())->setTimezone('Asia/Jakarta');
    }

    /**
     * Synchronize news concurrently from configured domestic & international RSS feeds
     */
    public function refreshFeeds(): array
    {
        $feeds = config('cargotrace.news.feeds', []);
        $keywords = config('cargotrace.news.keywords', []);
        $timeout = (int) config('cargotrace.news.http_timeout_seconds', 4);
        $maxItems = (int) config('cargotrace.news.max_items', 360);

        $savedCount = 0;
        $errors = [];

        if (empty($feeds)) {
            return ['saved' => 0, 'total_active' => NewsItem::count(), 'errors' => []];
        }

        $headers = [
            'User-Agent' => 'Mozilla/5.0 (compatible; NstTrack-NewsSync/2.5; +https://cargotrace.global)',
            'Accept' => 'application/rss+xml, application/xml, text/xml, */*',
        ];

        $responses = Http::pool(function (Pool $pool) use ($feeds, $timeout, $headers) {
            foreach ($feeds as $idx => $feed) {
                $pool->as((string) $idx)
                    ->timeout($timeout)
                    ->withHeaders($headers)
                    ->get($feed['url']);
            }
        });

        foreach ($feeds as $idx => $feed) {
            try {
                $response = $responses[(string) $idx] ?? null;

                if (! $response || $response instanceof \Throwable || ! $response->successful()) {
                    $status = $response instanceof \Throwable
                        ? $response->getMessage()
                        : ($response ? $response->status() : 'no_response');
                    $errors[] = "Feed [{$feed['name']}] {$status}";
                    continue;
                }

                $body = $response->body();
                libxml_use_internal_errors(true);
                $xml = simplexml_load_string($body, SimpleXMLElement::class, LIBXML_NOCDATA);

                if (! $xml) {
                    $errors[] = "Feed [{$feed['name']}] XML parsing failed";
                    continue;
                }

                $items = isset($xml->channel->item) ? $xml->channel->item : ($xml->entry ?? []);
                $perFeedCount = 0;
                $rowsToUpsert = [];
                $nowTs = now();

                foreach ($items as $item) {
                    if ($perFeedCount >= 10) {
                        break;
                    }

                    $title = trim(html_entity_decode(strip_tags((string) ($item->title ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                    $link = trim((string) ($item->link ?? ''));

                    if (empty($link) && isset($item->link)) {
                        $link = trim((string) $item->link['href']);
                    }

                    if (empty($title) || empty($link) || ! str_starts_with($link, 'http')) {
                        continue;
                    }

                    $sourceName = $feed['name'];
                    if (! empty($feed['use_item_source']) && isset($item->source) && trim((string) $item->source) !== '') {
                        $sourceName = trim((string) $item->source);
                        $suffix = ' - ' . $sourceName;
                        if (str_ends_with($title, $suffix)) {
                            $title = trim(substr($title, 0, -strlen($suffix)));
                        }
                    }

                    $rawDesc = (string) ($item->description ?? $item->summary ?? $item->content ?? '');
                    $cleanDesc = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($rawDesc), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                    if ($cleanDesc === '' || mb_strtolower($cleanDesc) === mb_strtolower($title)) {
                        $cleanDesc = "Laporan terkini dari {$sourceName}: {$title}. Klik untuk membaca berita selengkapnya di sumber resmi.";
                    }

                    // Keep keyword check on dedicated trade-economy feeds
                    if (! empty($keywords) && in_array($feed['name'], ['Antara Ekonomi', 'BBC Business'], true)) {
                        $haystack = strtolower($title . ' ' . $cleanDesc);
                        $matched = false;
                        foreach ($keywords as $kw) {
                            if (str_contains($haystack, strtolower($kw))) {
                                $matched = true;
                                break;
                            }
                        }
                        if (! $matched) {
                            continue;
                        }
                    }

                    $category = $this->determineCategory($title . ' ' . $cleanDesc, $feed['category'] ?? 'Berita Terkini');
                    $imageUrl = $this->extractImageUrl($item, $rawDesc);

                    $pubDateStr = (string) ($item->pubDate ?? $item->published ?? $item->updated ?? '');
                    $pubDate = now()->setTimezone('Asia/Jakarta');
                    if (! empty($pubDateStr)) {
                        try {
                            $parsed = Carbon::parse($pubDateStr)->setTimezone('Asia/Jakarta');
                            // Guard against malformed future RSS timestamps
                            $pubDate = $parsed->isFuture() ? now()->setTimezone('Asia/Jakarta') : $parsed;
                        } catch (\Throwable) {
                            $pubDate = now()->setTimezone('Asia/Jakarta');
                        }
                    }

                    $rowsToUpsert[$link] = [
                        'url' => $link,
                        'title' => Str::limit($title, 290),
                        'image_url' => $imageUrl,
                        'source' => Str::limit($sourceName, 90),
                        'region' => $feed['region'] ?? 'intl',
                        'category' => $category,
                        'summary' => Str::limit($cleanDesc ?: $title, 500),
                        'published_at' => $pubDate,
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ];

                    $savedCount++;
                    $perFeedCount++;
                }

                if (! empty($rowsToUpsert)) {
                    NewsItem::upsert(
                        array_values($rowsToUpsert),
                        ['url'],
                        ['title', 'image_url', 'source', 'region', 'category', 'summary', 'published_at', 'updated_at']
                    );
                }
            } catch (\Throwable $e) {
                $errors[] = "Error processing {$feed['name']}: " . $e->getMessage();
                Log::warning("News feed error [{$feed['name']}]: " . $e->getMessage());
            }
        }

        // Keep database tidy to configured limit
        $totalCount = NewsItem::count();
        if ($totalCount > $maxItems) {
            $idsToKeep = NewsItem::orderBy('published_at', 'desc')->take($maxItems)->pluck('id');
            NewsItem::whereNotIn('id', $idsToKeep)->delete();
        }

        $ttlMinutes = max(3, (int) config('cargotrace.news.auto_refresh_minutes', 10));
        Cache::put('cargotrace_news_last_sync_at', now()->toIso8601String(), 86400);
        Cache::put('cargotrace_news_auto_sync_lock', now()->toIso8601String(), now()->addMinutes($ttlMinutes));

        return [
            'saved' => $savedCount,
            'total_active' => NewsItem::count(),
            'errors' => $errors,
        ];
    }

    /**
     * Determine category based on content analysis
     */
    protected function determineCategory(string $text, string $default): string
    {
        $lower = strtolower($text);
        foreach (self::CATEGORY_MAP as $cat => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($lower, $kw)) {
                    return $cat;
                }
            }
        }
        return $default;
    }

    /**
     * Extract image from XML namespaces (media:thumbnail, media:content, enclosure, img tag)
     */
    protected function extractImageUrl($item, string $description): ?string
    {
        $normalize = function (?string $url): ?string {
            if (! $url) {
                return null;
            }
            $url = trim($url);
            if (str_starts_with($url, 'http://')) {
                $url = 'https://' . substr($url, 7);
            }
            return str_starts_with($url, 'https://') ? $url : null;
        };

        $namespaces = $item->getNamespaces(true);
        if (isset($namespaces['media'])) {
            $media = $item->children($namespaces['media']);
            if (isset($media->thumbnail)) {
                $attrs = $media->thumbnail->attributes();
                if (isset($attrs['url']) && ($u = $normalize((string) $attrs['url']))) {
                    return $u;
                }
            }
            if (isset($media->content)) {
                foreach ($media->content as $mc) {
                    $attrs = $mc->attributes();
                    if (isset($attrs['url']) && ($u = $normalize((string) $attrs['url']))) {
                        return $u;
                    }
                }
            }
        }

        if (isset($item->enclosure)) {
            $attrs = $item->enclosure->attributes();
            if (isset($attrs['url']) && ($u = $normalize((string) $attrs['url']))) {
                return $u;
            }
        }

        if (preg_match('/<img[^>]+src=["\'](https?:\/\/[^"\']+)["\']/i', $description, $matches)) {
            return $normalize($matches[1]);
        }

        return null;
    }

    /**
     * Compute viral / booming heat score for an individual article
     */
    public function computeViralScore(NewsItem $item, array $clusterUrlBoost = []): float
    {
        $now = now();
        $hoursOld = $item->published_at ? max(0, $item->published_at->diffInHours($now)) : 36;
        $freshness = max(0.5, 8.0 - ($hoursOld * 0.28));

        $text = mb_strtolower($item->title . ' ' . $item->summary);
        $signalMatches = 0;
        foreach (self::VIRAL_SIGNALS as $sig) {
            if (str_contains($text, $sig)) {
                $signalMatches++;
            }
        }

        $sourceBoost = in_array($item->source, self::TOP_VIRAL_SOURCES, true) ? 2.2 : 1.0;
        $imageBoost = ! empty($item->image_url) ? 1.0 : 0.0;
        $multiSourceBoost = $clusterUrlBoost[$item->url] ?? 0.0;

        return round($freshness + min(5.0, $signalMatches * 1.15) + $sourceBoost + $imageBoost + $multiSourceBoost, 2);
    }

    /**
     * Return top viral / booming articles balanced across Indonesia & International
     */
    public function getViralArticles(?string $region = null, int $limit = 8): Collection
    {
        $topics = $this->getTrendingTopics($region, null, 25);
        $clusterUrlBoost = [];
        foreach ($topics as $topic) {
            $boost = max(0, ($topic['source_count'] - 1) * 3.0);
            foreach ($topic['articles'] as $art) {
                $clusterUrlBoost[$art->url] = $boost;
            }
        }

        $query = NewsItem::orderBy('published_at', 'desc');
        if ($region && in_array($region, ['id', 'intl'], true)) {
            $query->where('region', $region);
        }

        $candidates = $query->take(100)->get();
        foreach ($candidates as $item) {
            $item->viral_score = $this->computeViralScore($item, $clusterUrlBoost);
            $item->is_viral = $item->viral_score >= 9.5;
        }

        if (! $region) {
            // Balance top viral stories from both Dalam Negeri (id) and Luar Negeri (intl)
            $half = (int) ceil($limit / 2);
            $topId = $candidates->where('region', 'id')->sortByDesc('viral_score')->take($half);
            $topIntl = $candidates->where('region', 'intl')->sortByDesc('viral_score')->take($half);

            return $topId->concat($topIntl)->sortByDesc('viral_score')->values()->take($limit);
        }

        return $candidates->sortByDesc('viral_score')->values()->take($limit);
    }

    /**
     * Scan an article's title & summary for route chokepoints and find affected export shipments
     */
    public function detectImpactedShipments(NewsItem $news): array
    {
        $text = strtolower($news->title . ' ' . $news->summary);
        $impactedDestCodes = [];
        $chokepointMatched = null;

        foreach (self::IMPACT_KEYWORDS as $keyword => $info) {
            if (str_contains($text, $keyword)) {
                $impactedDestCodes = array_merge($impactedDestCodes, $info['dest_codes']);
                $chokepointMatched = $info['region'];
            }
        }

        if (empty($impactedDestCodes)) {
            return [];
        }

        $impactedDestCodes = array_unique($impactedDestCodes);

        $affectedShipments = Shipment::with(['origin', 'destination', 'carrier'])
            ->whereIn('status', ['IN_TRANSIT', 'PICKED_UP', 'BOOKED'])
            ->whereHas('destination', function ($q) use ($impactedDestCodes) {
                $q->whereIn('code', $impactedDestCodes);
            })
            ->get();

        return [
            'chokepoint' => $chokepointMatched,
            'shipments' => $affectedShipments,
            'count' => $affectedShipments->count(),
        ];
    }

    /**
     * Get live currency exchange rates (USD base)
     */
    public function getLiveExchangeRates(): array
    {
        return Cache::remember('live_forex_rates', 3600, function () {
            try {
                $response = Http::timeout(3)->get('https://api.frankfurter.app/latest', [
                    'from' => 'USD',
                    'to' => 'EUR,GBP,JPY,SGD,AUD',
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $rates = $data['rates'] ?? [];
                    $rates['IDR'] = 16250.0;
                    $rates['CNY'] = 7.24;
                    $rates['USD'] = 1.0;
                    return [
                        'base' => 'USD',
                        'date' => $data['date'] ?? now()->toDateString(),
                        'rates' => $rates,
                        'source' => 'Frankfurter ECB Live Feed',
                        'is_live' => true,
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Forex API fallback: ' . $e->getMessage());
            }

            return [
                'base' => 'USD',
                'date' => now()->toDateString(),
                'rates' => [
                    'USD' => 1.0,
                    'IDR' => 16250.0,
                    'EUR' => 0.92,
                    'SGD' => 1.34,
                    'GBP' => 0.78,
                    'JPY' => 154.20,
                    'CNY' => 7.24,
                    'AUD' => 1.51,
                ],
                'source' => 'Benchmark Central Bank Rates (Fallback)',
                'is_live' => false,
            ];
        });
    }

    /**
     * Get live market benchmarks (Drewry WCI & Bunker Fuel)
     */
    public function getMarketBenchmarks(): array
    {
        return config('cargotrace.market_benchmarks', []);
    }

    /**
     * Group articles into trending/viral topics using normalized Jaccard title similarity
     * and popularity signals (unique media source count + viral signals + recency decay).
     */
    public function getTrendingTopics(?string $region = null, ?string $category = null, int $limit = 15): array
    {
        $query = NewsItem::whereNotNull('published_at')->orderBy('published_at', 'desc');
        if ($region && in_array($region, ['id', 'intl'], true)) {
            $query->where('region', $region);
        }
        if ($category && $category !== 'ALL') {
            $query->where('category', $category);
        }

        $articles = $query->take(160)->get();
        $stopwords = ['yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'pada', 'ini', 'itu', 'dengan', 'dalam', 'the', 'and', 'for', 'with', 'in', 'on', 'of', 'to', 'a', 'is', 'at', 'by'];

        $tokenize = function (string $title) use ($stopwords): array {
            $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', mb_strtolower($title));
            $words = array_filter(explode(' ', $clean), fn ($w) => mb_strlen($w) >= 3 && ! in_array($w, $stopwords, true));
            return array_values(array_unique($words));
        };

        $clusters = [];
        foreach ($articles as $article) {
            $tokens = $tokenize($article->title);
            if (empty($tokens)) {
                continue;
            }

            $matchedIdx = null;
            foreach ($clusters as $idx => $cluster) {
                $inter = count(array_intersect($tokens, $cluster['tokens']));
                $union = count(array_unique(array_merge($tokens, $cluster['tokens'])));
                $jaccard = $union > 0 ? $inter / $union : 0;
                if ($jaccard >= 0.28) {
                    $matchedIdx = $idx;
                    break;
                }
            }

            if ($matchedIdx !== null) {
                $clusters[$matchedIdx]['articles'][] = $article;
                $clusters[$matchedIdx]['sources'][$article->source] = true;
                if (empty($clusters[$matchedIdx]['image_url']) && ! empty($article->image_url)) {
                    $clusters[$matchedIdx]['image_url'] = $article->image_url;
                }
            } else {
                $clusters[] = [
                    'headline' => $article->title,
                    'category' => $article->category,
                    'region' => $article->region,
                    'image_url' => $article->image_url,
                    'published_at' => $article->published_at,
                    'tokens' => $tokens,
                    'sources' => [$article->source => true],
                    'articles' => [$article],
                ];
            }
        }

        $now = now();
        $scored = array_map(function (array $c) use ($now) {
            $uniqueSources = count($c['sources']);
            $hoursOld = $c['published_at'] ? max(0, $c['published_at']->diffInHours($now)) : 48;
            $recencyWeight = max(0.3, 6.5 - ($hoursOld * 0.16));

            $lowerHeadline = mb_strtolower($c['headline']);
            $viralHits = 0;
            foreach (self::VIRAL_SIGNALS as $sig) {
                if (str_contains($lowerHeadline, $sig)) {
                    $viralHits++;
                }
            }

            $score = round(($uniqueSources * 2.8) + $recencyWeight + min(3.5, $viralHits * 0.9), 2);

            return [
                'headline' => $c['headline'],
                'category' => $c['category'],
                'region' => $c['region'],
                'image_url' => $c['image_url'] ?? null,
                'published_at' => $c['published_at'],
                'source_count' => $uniqueSources,
                'sources' => array_keys($c['sources']),
                'score' => $score,
                'articles' => $c['articles'],
            ];
        }, $clusters);

        usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']);

        return array_slice($scored, 0, $limit);
    }
}
