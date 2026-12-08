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
        $region = $request->query('region');
        $category = $request->query('category');
        $search = $request->query('q');

        $query = NewsItem::latest('published_at');

        if ($region && in_array($region, ['id', 'intl'], true)) {
            $query->where('region', $region);
        }

        if ($category && $category !== 'ALL') {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('source', 'like', "%{$search}%");
            });
        }

        // Get Hero Breaking News article (most recent with image)
        $heroArticle = (clone $query)->whereNotNull('image_url')->where('image_url', '!=', '')->first();
        if (!$heroArticle) {
            $heroArticle = (clone $query)->first();
        }

        // If hero article is present, evaluate its impacted shipments
        $heroImpact = $heroArticle ? $this->newsService->detectImpactedShipments($heroArticle) : [];

        // Paginate remaining
        $news = $query->paginate(12)->withQueryString();

        // Attach impact detection to each item on the current page
        foreach ($news as $item) {
            $item->impact = $this->newsService->detectImpactedShipments($item);
        }

        // Live Market Data Widget
        $forex = $this->newsService->getLiveExchangeRates();
        $benchmarks = $this->newsService->getMarketBenchmarks();

        $categories = [
            'Politik Indonesia',
            'Politik Dunia',
            'Artis dan Selebriti',
            'Entertainment',
            'Ekonomi dan Bisnis',
            'Teknologi dan AI',
            'Olahraga',
            'Kriminal dan Hukum',
            'Sosial dan Masyarakat',
            'Transportasi dan Logistik',
            'Berita Dunia dan Peristiwa Penting',
            'Indonesia',
            'Internasional',
        ];

        return view('news.index', compact(
            'news',
            'heroArticle',
            'heroImpact',
            'region',
            'category',
            'search',
            'forex',
            'benchmarks',
            'categories'
        ));
    }

    public function trending(Request $request)
    {
        $region = $request->query('region');
        $category = $request->query('category');
        $topics = $this->newsService->getTrendingTopics($region, $category, 15);

        $trendingCategories = [
            'Politik Indonesia',
            'Politik Dunia',
            'Artis dan Selebriti',
            'Entertainment',
            'Teknologi dan AI',
            'Olahraga',
            'Sosial dan Masyarakat',
            'Ekonomi dan Bisnis',
        ];

        return view('news.trending', compact('topics', 'region', 'category', 'trendingCategories'));
    }

    public function refresh()
    {
        $result = $this->newsService->refreshFeeds();

        return redirect()->route('news.index')
            ->with('success', "RSS Feeds Synchronized! Processed {$result['saved']} verified articles.");
    }

    public function pollLatest(Request $request)
    {
        $lastId = (int) $request->query('last_id', 0);
        $latest = NewsItem::latest('id')->first();

        $hasNew = $latest && $latest->id > $lastId;
        $newCount = $hasNew ? NewsItem::where('id', '>', $lastId)->count() : 0;

        return response()->json([
            'latest_id' => $latest?->id ?? 0,
            'has_new' => $hasNew,
            'new_count' => $newCount,
        ]);
    }
}
