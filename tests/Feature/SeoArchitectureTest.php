<?php

namespace Tests\Feature;

use App\Http\Controllers\SitemapController;
use App\Models\Categories;
use App\Models\Images;
use App\Models\Photoshoot;
use App\Models\PromptCollection;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SeoArchitectureTest extends TestCase
{
    public function test_robots_txt_has_authoritative_rules_and_single_sitemap(): void
    {
        $rootRobots = base_path('robots.txt');
        $publicRobots = public_path('robots.txt');

        $this->assertFileExists($rootRobots);
        $this->assertFileExists($publicRobots);
        $this->assertSame(
            file_get_contents($publicRobots),
            file_get_contents($rootRobots),
            'Root and public robots.txt must stay identical'
        );

        $content = file_get_contents($publicRobots);
        $this->assertStringContainsString('Allow: /photo/', $content);
        $this->assertStringContainsString('Allow: /photoshoots/', $content);
        $this->assertStringContainsString('Allow: /prompts/', $content);
        $this->assertStringContainsString('Allow: /prompt/', $content);

        foreach (['/tags/', '/search', '/ajax/', '/members', '/collections', '*/collection/', '/panel/', '/admin/', '/api/'] as $disallowed) {
            $this->assertStringContainsString('Disallow: ' . $disallowed, $content);
        }

        $this->assertSame(1, preg_match_all('/^Sitemap:/mi', $content));
        $this->assertStringContainsString('Sitemap: https://www.imaginebuddy.com/sitemap_index.xml', $content);
    }

    public function test_nonexistent_legacy_photo_routes_return_410_gone(): void
    {
        $bySlug = $this->get('/photo/definitely-missing-legacy-photo-slug-99999');
        $bySlug->assertStatus(410);
        $bySlug->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $byId = $this->get('/photo/999999999/definitely-missing-legacy-slug');
        $byId->assertStatus(410);
        $byId->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_existing_legacy_photo_id_or_slug_redirects_301_to_prompt(): void
    {
        $activePrompt = Images::where('status', 'active')
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->first();
        if (!$activePrompt) {
            $this->markTestSkipped('No active prompt row with slug available in database.');
        }

        $byId = $this->get('/photo/' . $activePrompt->id);
        $byId->assertStatus(301);
        $location = $byId->headers->get('Location');
        $this->assertStringContainsString('/prompt/' . $activePrompt->slug, (string) $location);
    }

    public function test_soft_404_routes_return_404_status(): void
    {
        $this->get('/category/non-existent-category-99999')->assertStatus(404);
        $this->get('/category/non-existent-cat-999/non-existent-sub-999')->assertStatus(404);
        $this->get('/most/viewed?page=999999')->assertStatus(404);
        $this->get('/latest?page=999999')->assertStatus(404);
        $this->get('/photoshoots?category=non-existent-category-99999')->assertStatus(404);
        $this->get('/prompts?category=non-existent-category-99999')->assertStatus(404);
        $this->get('/tags/nonexistent-tag-slug-99999')->assertStatus(404);
    }

    public function test_legacy_sitemap_urls_301_redirect_and_segmented_sitemaps_are_valid_xml(): void
    {
        SitemapController::clearCache();

        foreach (['/sitemaps.xml', '/sitemap.xml', '/sitemaps-main.xml', '/sitemaps-media.xml'] as $legacyUrl) {
            $res = $this->get($legacyUrl);
            $res->assertStatus(301);
            $res->assertRedirect('https://www.imaginebuddy.com/sitemap_index.xml');
        }

        $index = $this->get('/sitemap_index.xml');
        $index->assertStatus(200);
        $index->assertSee('https://www.imaginebuddy.com/sitemap-core.xml', false);
        $index->assertSee('https://www.imaginebuddy.com/sitemap-photoshoots.xml', false);
        $index->assertSee('https://www.imaginebuddy.com/sitemap-prompts.xml', false);
        $index->assertSee('https://www.imaginebuddy.com/sitemap-skills.xml', false);
        $index->assertDontSee('sitemap-prompt-items.xml', false);

        foreach (['/sitemap_index.xml', '/sitemap-core.xml', '/sitemap-photoshoots.xml', '/sitemap-prompts.xml', '/sitemap-skills.xml', '/sitemap-prompt-items.xml'] as $endpoint) {
            $xmlRes = $this->get($endpoint);
            $xmlRes->assertStatus(200);
            $body = $xmlRes->getContent();
            $this->assertStringNotContainsString('<priority>', $body);
            $this->assertStringNotContainsString('<changefreq>', $body);
            $parsed = @simplexml_load_string($body);
            $this->assertNotFalse($parsed, "Invalid XML returned from {$endpoint}");
        }
    }

    public function test_search_and_faceted_pages_have_intentional_robots_and_canonical_directives(): void
    {
        $search = $this->get('/search?q=coffee');
        $search->assertStatus(200);
        $search->assertSee('noindex', false);

        $tagsTab = $this->get('/categories?tab=tags');
        $tagsTab->assertStatus(200);
        $tagsTab->assertSee('noindex, follow', false);

        $photoshootsFiltered = $this->get('/photoshoots?ai_model=gemini');
        $photoshootsFiltered->assertStatus(200);
        $photoshootsFiltered->assertSee('noindex, follow', false);
        $photoshootsFiltered->assertSee('https://www.imaginebuddy.com/photoshoots', false);
    }

    public function test_homepage_and_priority_pages_have_single_h1_and_canonical_domain(): void
    {
        Cache::flush();

        foreach (['/', '/photoshoots', '/prompts', '/pricing', '/skills'] as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
            $html = $res->getContent();
            $h1Count = preg_match_all('/<h1\b/i', $html);
            $this->assertSame(1, $h1Count, "Expected exactly 1 <h1> tag on {$uri}, found {$h1Count}");
            $this->assertStringContainsString('<link rel="canonical" href="https://www.imaginebuddy.com', $html);
        }
    }
}
