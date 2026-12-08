<?php

namespace Tests\Feature;

use App\Models\NewsItem;
use App\Services\NewsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_refresh_parses_feed_with_http_fake(): void
    {
        $mockRss = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:media="http://search.yahoo.com/mrss/">
    <channel>
        <title>Mock Freight Feed</title>
        <item>
            <title>Suez Canal Container Transit Rates Updated</title>
            <link>https://example.com/news/suez-transit-2026</link>
            <description>Carriers report stable schedule reliability on Red Sea and Malacca chokepoints.</description>
            <pubDate>Thu, 20 Nov 2026 10:00:00 GMT</pubDate>
            <media:content url="https://example.com/images/ship1.jpg"/>
        </item>
        <item>
            <title>Irrelevant Football Match Result</title>
            <link>https://example.com/news/football-match</link>
            <description>Score was 2-1.</description>
            <pubDate>Thu, 20 Nov 2026 11:00:00 GMT</pubDate>
        </item>
    </channel>
</rss>
XML;

        // Fake all HTTP requests
        Http::fake([
            'https://www.antaranews.com/rss/ekonomi.xml' => Http::response($mockRss, 200),
            '*' => Http::response('', 500),
        ]);

        $service = app(NewsService::class);
        $result = $service->refreshFeeds();

        $this->assertGreaterThanOrEqual(1, $result['saved']);
        $this->assertDatabaseHas('news_items', [
            'url' => 'https://example.com/news/suez-transit-2026',
            'image_url' => 'https://example.com/images/ship1.jpg',
        ]);

        // Irrelevant football news was filtered out by keyword filter
        $this->assertDatabaseMissing('news_items', [
            'url' => 'https://example.com/news/football-match',
        ]);
    }

    public function test_trending_now_page_loads_and_clusters_topics(): void
    {
        $user = \App\Models\User::factory()->create();

        NewsItem::create([
            'url' => 'https://example.com/1',
            'title' => 'Ekspor Kopi Gayo Meningkat Pesat di Pasar Eropa',
            'source' => 'Antara Ekonomi',
            'region' => 'id',
            'category' => 'Ekonomi dan Bisnis',
            'summary' => 'Ekspor kopi meningkat.',
            'published_at' => now(),
        ]);

        NewsItem::create([
            'url' => 'https://example.com/2',
            'title' => 'Ekspor Kopi Gayo Meningkat di Pasar Eropa Tahun Ini',
            'source' => 'CNBC Indonesia',
            'region' => 'id',
            'category' => 'Ekonomi dan Bisnis',
            'summary' => 'Permintaan kopi Eropa naik.',
            'published_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/news/trending')
            ->assertStatus(200)
            ->assertSee('Trending Now')
            ->assertSee('2 Sumber Media');
    }
}
