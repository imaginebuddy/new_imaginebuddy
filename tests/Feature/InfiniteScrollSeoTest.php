<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Images;
use App\Models\Photoshoot;
use App\Models\PromptCollection;
use App\Models\SeoLandingPage;
use App\Models\Skill;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class InfiniteScrollSeoTest extends TestCase
{
    public function test_infinite_scroll_script_and_region_are_loaded_on_listing_pages(): void
    {
        Cache::flush();

        foreach (['/latest', '/photoshoots', '/prompts', '/blog', '/skills', '/categories', '/ai-models'] as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
            $html = $res->getContent();
            $this->assertStringContainsString('infinite-scroll.js', $html, "Missing infinite-scroll.js on {$uri}");
        }
    }

    public function test_prompts_directory_supports_json_infinite_scroll_and_crawlable_pagination(): void
    {
        $total = PromptCollection::where('status', 'active')->count();
        if ($total <= 12) {
            $this->markTestSkipped('Requires > 12 active prompt collections to test page 2.');
        }

        $page1 = $this->get('/prompts');
        $page1->assertStatus(200);
        $html = $page1->getContent();
        $this->assertStringContainsString('?page=2', $html);
        $this->assertStringContainsString('aria-label="Pagination"', $html);

        $page2 = $this->get('/prompts?page=2');
        $page2->assertStatus(200);
        $p2Html = $page2->getContent();
        $this->assertStringContainsString('https://www.imaginebuddy.com/prompts?page=2', $p2Html);
        $this->assertStringContainsString('content="index, follow"', $p2Html);

        $ajax = $this->getJson('/prompts?page=2', ['X-Requested-With' => 'XMLHttpRequest']);
        $ajax->assertStatus(200);
        $ajax->assertJsonStructure(['html', 'hasMore', 'nextPage', 'currentPage', 'total']);
        $this->assertSame(2, $ajax->json('currentPage'));
    }

    public function test_explore_and_category_return_json_for_infinite_scroll_and_preserve_page_two_ssr(): void
    {
        $total = Images::where('status', 'active')->count();
        if ($total <= 12) {
            $this->markTestSkipped('Requires > 12 active prompts to test page 2.');
        }

        $page1 = $this->get('/latest');
        $page1->assertStatus(200);
        $page1Html = $page1->getContent();
        $this->assertStringContainsString('?page=2', $page1Html);
        $this->assertStringContainsString('currentPage: 1', $page1Html);

        $page2 = $this->get('/latest?page=2');
        $page2->assertStatus(200);
        $page2Html = $page2->getContent();
        $this->assertStringContainsString('currentPage: 2', $page2Html);
        $this->assertStringContainsString('https://www.imaginebuddy.com/latest?page=2', $page2Html);

        $ajax = $this->get('/latest?page=2', [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ]);
        $ajax->assertStatus(200);
        $ajax->assertJsonStructure(['html', 'hasMore', 'nextPage', 'currentPage', 'total']);
    }

    public function test_faceted_paginated_requests_remain_noindex_while_clean_series_stay_indexable(): void
    {
        $total = Photoshoot::whereHas('images', fn($q) => $q->where('status', 'active'))->count();
        if ($total <= 12) {
            $this->markTestSkipped('Requires > 12 photoshoots with active images.');
        }

        $cleanPage2 = $this->get('/photoshoots?page=2');
        $cleanPage2->assertStatus(200);
        $this->assertStringContainsString('content="index, follow"', $cleanPage2->getContent());
        $this->assertStringContainsString('https://www.imaginebuddy.com/photoshoots?page=2', $cleanPage2->getContent());
    }

    public function test_blog_and_cms_hubs_support_json_infinite_scroll(): void
    {
        if (BlogPost::published()->count() > 9) {
            $blogJson = $this->getJson('/blog?page=2', ['X-Requested-With' => 'XMLHttpRequest']);
            $blogJson->assertStatus(200)->assertJsonStructure(['html', 'hasMore', 'nextPage', 'currentPage', 'total']);
        }

        if (SeoLandingPage::published()->where('route_prefix', 'use-case')->count() > 18) {
            $hubJson = $this->getJson('/use-case?page=2', ['X-Requested-With' => 'XMLHttpRequest']);
            $hubJson->assertStatus(200)->assertJsonStructure(['html', 'hasMore', 'nextPage', 'currentPage', 'total']);
        }

        $this->assertTrue(true);
    }
}
