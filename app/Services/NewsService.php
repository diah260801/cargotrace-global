<?php

namespace App\Services;

use App\Models\NewsItem;
use App\Models\Shipment;
use Carbon\Carbon;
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
        'Ekonomi dan Bisnis' => ['ihsg', 'rupiah', 'inflasi', 'bank indonesia', 'saham', 'investasi', 'economy', 'market', 'gdp', 'trade', 'bisnis'],
        'Teknologi dan AI' => ['ai ', 'artificial intelligence', 'kecerdasan buatan', 'startup', 'cyber', 'chip', 'apple', 'google', 'openai', 'teknologi', 'robot'],
        'Olahraga' => ['sepak bola', 'timnas', 'liga', 'badminton', 'motogp', 'f1', 'olympic', 'football', 'champions', 'piala'],
        'Kriminal dan Hukum' => ['polisi', 'polri', 'kejaksaan', 'pengadilan', 'tersangka', 'korupsi', 'kasus', 'hukum', 'crime', 'court'],
        'Sosial dan Masyarakat' => ['pendidikan', 'kesehatan', 'bansos', 'masyarakat', 'bencana', 'cuaca ekstrem', 'komunitas', 'sosial'],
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
     * Synchronize news from configured RSS feeds
     */
    public function refreshFeeds(): array
    {
        $feeds = config('cargotrace.news.feeds', []);
        $keywords = config('cargotrace.news.keywords', []);
        $timeout = (int) config('cargotrace.news.http_timeout_seconds', 5);
        $maxItems = (int) config('cargotrace.news.max_items', 150);

        $savedCount = 0;
        $errors = [];

        foreach ($feeds as $feed) {
            try {
                $response = Http::timeout($timeout)
                    ->retry(2, 500)
                    ->withHeaders(['User-Agent' => 'CargoTrace-Enterprise-Bot/2.0'])
                    ->get($feed['url']);

                if (!$response->successful()) {
                    $errors[] = "Feed [{$feed['name']}] HTTP {$response->status()}";
                    continue;
                }

                $body = $response->body();
                libxml_use_internal_errors(true);
                $xml = simplexml_load_string($body, SimpleXMLElement::class, LIBXML_NOCDATA);

                if (!$xml) {
                    $errors[] = "Feed [{$feed['name']}] XML parsing failed";
                    continue;
                }

                $items = isset($xml->channel->item) ? $xml->channel->item : ($xml->entry ?? []);

                foreach ($items as $item) {
                    $title = trim((string) ($item->title ?? ''));
                    $link = trim((string) ($item->link ?? ''));

                    if (empty($link) && isset($item->link)) {
                        $link = (string) $item->link['href'];
                    }

                    if (empty($title) || empty($link) || !str_starts_with($link, 'http')) {
                        continue;
                    }

                    $rawDesc = (string) ($item->description ?? $item->summary ?? $item->content ?? '');
                    $cleanDesc = strip_tags($rawDesc);

                    // Broad keyword check for generic national news
                    if (!empty($keywords) && in_array($feed['name'], ['Antara Ekonomi', 'CNBC Indonesia', 'BBC Business'])) {
                        $haystack = strtolower($title . ' ' . $cleanDesc);
                        $matched = false;
                        foreach ($keywords as $kw) {
                            if (str_contains($haystack, strtolower($kw))) {
                                $matched = true;
                                break;
                            }
                        }
                        if (!$matched) continue;
                    }

                    // Auto-categorize
                    $category = $this->determineCategory($title . ' ' . $cleanDesc, $feed['category'] ?? 'Logistik');

                    // Extract Image: 1. RSS Enclosures/Media, 2. Page og:image fallback
                    $imageUrl = $this->extractImageUrl($item, $rawDesc);
                    if (!$imageUrl && !empty($link)) {
                        $imageUrl = $this->fetchOgImageWithCache($link);
                    }

                    $pubDateStr = (string) ($item->pubDate ?? $item->published ?? $item->updated ?? '');
                    $pubDate = null;
                    if (!empty($pubDateStr)) {
                        try {
                            $pubDate = Carbon::parse($pubDateStr)->setTimezone('Asia/Jakarta');
                        } catch (\Throwable) {
                            $pubDate = null;
                        }
                    }

                    NewsItem::updateOrCreate(
                        ['url' => $link],
                        [
                            'title' => Str::limit($title, 290),
                            'image_url' => $imageUrl,
                            'source' => $feed['name'],
                            'region' => $feed['region'] ?? 'intl',
                            'category' => $category,
                            'summary' => Str::limit($cleanDesc ?: $title, 500),
                            'published_at' => $pubDate,
                        ]
                    );

                    $savedCount++;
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
     * Extract image from XML namespaces (media:thumbnail, media:content, enclosure)
     */
    protected function extractImageUrl($item, string $description): ?string
    {
        $namespaces = $item->getNamespaces(true);
        if (isset($namespaces['media'])) {
            $media = $item->children($namespaces['media']);
            if (isset($media->thumbnail)) {
                $attrs = $media->thumbnail->attributes();
                if (isset($attrs['url']) && str_starts_with((string) $attrs['url'], 'https')) {
                    return (string) $attrs['url'];
                }
            }
            if (isset($media->content)) {
                $attrs = $media->content->attributes();
                if (isset($attrs['url']) && str_starts_with((string) $attrs['url'], 'https')) {
                    return (string) $attrs['url'];
                }
            }
        }

        if (isset($item->enclosure)) {
            $attrs = $item->enclosure->attributes();
            if (isset($attrs['url']) && str_starts_with((string) $attrs['url'], 'https')) {
                return (string) $attrs['url'];
            }
        }

        if (preg_match('/<img[^>]+src=["\'](https:\/\/[^"\']+)["\']/i', $description, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Scrape og:image tag with caching
     */
    protected function fetchOgImageWithCache(string $url): ?string
    {
        $cacheKey = 'og_img_' . md5($url);

        return Cache::remember($cacheKey, 86400, function () use ($url) {
            try {
                $res = Http::timeout(2)
                    ->withHeaders(['User-Agent' => 'CargoTrace-Enterprise-Bot/2.0'])
                    ->get($url);

                if ($res->successful()) {
                    $html = $res->body();
                    if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\'](https:\/\/[^"\']+)["\']/i', $html, $m)) {
                        return $m[1];
                    }
                    if (preg_match('/<meta[^>]+content=["\'](https:\/\/[^"\']+)["\'][^>]+property=["\']og:image["\']/i', $html, $m)) {
                        return $m[1];
                    }
                }
            } catch (\Throwable $e) {
                // Non-fatal
            }
            return null;
        });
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
                    // Add IDR & CNY approximate benchmark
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
                Log::warning("Forex API fallback: " . $e->getMessage());
            }

            // Benchmark fallback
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
     * and popularity signals (unique media source count + recency decay).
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

        $articles = $query->take(120)->get();
        $stopwords = ['yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'pada', 'ini', 'itu', 'the', 'and', 'for', 'with', 'in', 'on', 'of', 'to', 'a', 'is'];

        $tokenize = function (string $title) use ($stopwords): array {
            $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', mb_strtolower($title));
            $words = array_filter(explode(' ', $clean), fn ($w) => mb_strlen($w) >= 3 && !in_array($w, $stopwords, true));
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
                if ($jaccard >= 0.35) {
                    $matchedIdx = $idx;
                    break;
                }
            }

            if ($matchedIdx !== null) {
                $clusters[$matchedIdx]['articles'][] = $article;
                $clusters[$matchedIdx]['sources'][$article->source] = true;
            } else {
                $clusters[] = [
                    'headline' => $article->title,
                    'category' => $article->category,
                    'region' => $article->region,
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
            $recencyWeight = max(0.2, 6.0 - ($hoursOld * 0.15));
            $score = round(($uniqueSources * 2.5) + $recencyWeight, 2);

            return [
                'headline' => $c['headline'],
                'category' => $c['category'],
                'region' => $c['region'],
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
