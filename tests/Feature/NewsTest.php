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

    public function test_guest_redirected_to_login_and_authenticated_user_can_access_news_hub(): void
    {
        $user = \App\Models\User::factory()->create();

        $domestic = NewsItem::create([
            'url' => 'https://www.cnnindonesia.com/nasional/contoh-berita-viral',
            'title' => 'Viral Ekspor Produk Indonesia Melonjak Tajam di Pasar Global',
            'source' => 'CNN Indonesia Nasional',
            'region' => 'id',
            'category' => 'Nasional',
            'summary' => 'Berita viral dalam negeri terkait lonjakan perdagangan internasional.',
            'published_at' => now(),
        ]);

        $intl = NewsItem::create([
            'url' => 'https://www.bbc.com/news/world-viral-global-story',
            'title' => 'Breaking Global Trade & AI Boom Across International Markets',
            'source' => 'BBC Top Stories',
            'region' => 'intl',
            'category' => 'Berita Dunia',
            'summary' => 'International breaking news from global markets.',
            'published_at' => now(),
        ]);

        // Unauthenticated guests must be redirected to login before entering news pages
        $this->get('/news')->assertRedirect('/login');
        $this->get('/news/trending')->assertRedirect('/login');
        $this->get("/news/read/{$domestic->id}")->assertRedirect('/login');

        // Authenticated user accesses main News hub
        $this->actingAs($user)
            ->get('/news')
            ->assertStatus(200)
            ->assertSee($domestic->title)
            ->assertSee($intl->title)
            ->assertSee('Dalam Negeri')
            ->assertSee('Luar Negeri');

        // Authenticated user accesses Viral tab & region filters
        $this->actingAs($user)->get('/news?tab=viral')->assertStatus(200)->assertSee('Sedang Viral');
        $this->actingAs($user)->get('/news?region=id')->assertStatus(200)->assertSee($domestic->title);
        $this->actingAs($user)->get('/news?region=intl')->assertStatus(200)->assertSee($intl->title);

        // Authenticated user opens accessible in-app Article Reader detail page
        $this->actingAs($user)
            ->get("/news/read/{$domestic->id}")
            ->assertStatus(200)
            ->assertSee($domestic->title)
            ->assertSee($domestic->summary)
            ->assertSee($domestic->url);

        // Authenticated polling endpoint returns JSON cleanly
        $this->actingAs($user)
            ->getJson('/news/poll?last_id=0')
            ->assertStatus(200)
            ->assertJsonStructure(['latest_id', 'has_new', 'new_count', 'last_sync']);
    }
}
