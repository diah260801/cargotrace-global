<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsWebController extends Controller
{
    public function __construct(
        protected NewsService $newsService
    ) {}

    public function index(Request $request)
    {
        $this->newsService->ensureFreshFeeds();

        $region = $request->query('region');
        $tab = $request->query('tab');
        $search = $request->query('q');

        $query = NewsItem::latest('published_at');

        if ($region && in_array($region, ['id', 'intl'], true)) {
            $query->where('region', $region);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('source', 'like', "%{$search}%");
            });
        }

        // Top Viral / Booming Highlights (balanced Dalam Negeri & Luar Negeri)
        $viralHighlights = $this->newsService->getViralArticles($region, 4);

        // If user selected ?tab=viral, filter main list to top viral IDs
        if ($tab === 'viral') {
            $viralPoolIds = $this->newsService->getViralArticles($region, 24)->pluck('id')->all();
            if (! empty($viralPoolIds)) {
                $query->whereIn('id', $viralPoolIds);
            }
        }

        // Editorial Hero Breaking News article (most recent with image)
        $heroArticle = (clone $query)->whereNotNull('image_url')->where('image_url', '!=', '')->first()
            ?: (clone $query)->first();

        $heroImpact = $heroArticle ? $this->newsService->detectImpactedShipments($heroArticle) : [];

        $news = $query->paginate(12)->withQueryString();

        foreach ($news as $item) {
            $item->viral_score = $this->newsService->computeViralScore($item);
            $item->is_viral = $item->viral_score >= 9.5;
            $item->impact = $this->newsService->detectImpactedShipments($item);
        }

        $idCount = NewsItem::where('region', 'id')->count();
        $intlCount = NewsItem::where('region', 'intl')->count();
        $lastSyncAt = $this->newsService->getLastSyncTime();
        $forex = $this->newsService->getLiveExchangeRates();
        $benchmarks = $this->newsService->getMarketBenchmarks();

        return view('news.index', compact(
            'news',
            'heroArticle',
            'heroImpact',
            'viralHighlights',
            'region',
            'tab',
            'search',
            'idCount',
            'intlCount',
            'lastSyncAt',
            'forex',
            'benchmarks'
        ));
    }

    public function show(NewsItem $newsItem)
    {
        $newsItem->viral_score = $this->newsService->computeViralScore($newsItem);
        $newsItem->is_viral = $newsItem->viral_score >= 9.5;
        $impact = $this->newsService->detectImpactedShipments($newsItem);

        // Related news from same region + top viral from opposite region
        $relatedRegion = NewsItem::where('id', '!=', $newsItem->id)
            ->where('region', $newsItem->region)
            ->latest('published_at')
            ->take(3)
            ->get();

        $otherRegion = $newsItem->region === 'id' ? 'intl' : 'id';
        $viralOther = $this->newsService->getViralArticles($otherRegion, 3);

        return view('news.show', compact('newsItem', 'impact', 'relatedRegion', 'viralOther'));
    }

    public function trending(Request $request)
    {
        $this->newsService->ensureFreshFeeds();

        $region = $request->query('region');
        $topics = $this->newsService->getTrendingTopics($region, null, 16);
        $lastSyncAt = $this->newsService->getLastSyncTime();

        return view('news.trending', compact('topics', 'region', 'lastSyncAt'));
    }

    public function refresh(Request $request)
    {
        $result = $this->newsService->refreshFeeds();

        $backTo = $request->input('redirect_to') === 'trending' ? 'news.trending' : 'news.index';

        return redirect()->route($backTo)
            ->with('success', "Berita berhasil diperbarui! {$result['saved']} artikel terkini dari dalam & luar negeri telah disinkronkan.");
    }

    public function pollLatest(Request $request)
    {
        $this->newsService->ensureFreshFeeds();

        $lastId = (int) $request->query('last_id', 0);
        $latest = NewsItem::latest('id')->first();

        $hasNew = $latest && $latest->id > $lastId;
        $newCount = $hasNew ? NewsItem::where('id', '>', $lastId)->count() : 0;

        return response()->json([
            'latest_id' => $latest?->id ?? 0,
            'has_new' => $hasNew,
            'new_count' => $newCount,
            'last_sync' => $this->newsService->getLastSyncTime()->format('H:i') . ' WIB',
        ]);
    }
}
