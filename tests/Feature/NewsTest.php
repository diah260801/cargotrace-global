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
            'https://www.antaranews.com/*' => Http::response($mockRss, 200),
            'https://www.cnbcindonesia.com/*' => Http::response('', 500),
            'https://feeds.bbci.co.uk/*' => Http::response('', 500),
            'https://www.freightwaves.com/*' => Http::response('', 500),
            'https://www.supplychaindive.com/*' => Http::response('', 500), // Failing feed does not break others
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
}
