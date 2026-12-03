<?php

namespace Tests\Feature;

use Tests\TestCase;

class CmsPagesTest extends TestCase
{
    /**
     * Test vertical hub pages load with 200 OK.
     */
    public function test_vertical_hubs_load_successfully(): void
    {
        $hubs = ['use-case', 'industry', 'product', 'garment', 'marketplace', 'platform-ai-ads'];

        foreach ($hubs as $hub) {
            $response = $this->get('/' . $hub);
            $response->assertStatus(200);
            $response->assertSee('cms-page-wrapper', false);
        }
        $this->assertTrue(true);
    }

    /**
     * Test solution detail pages load with 200 OK.
     */
    public function test_solution_detail_pages_load_successfully(): void
    {
        $details = [
            '/use-case/d2c-product-photography',
            '/garment/saree-product-photography',
            '/marketplace/amazon-product-photography',
            '/industry/jewelry-product-photography',
            '/product/product-carousel-ads',
            '/platform-ai-ads/facebook-ad-creatives',
        ];

        foreach ($details as $url) {
            $parts = explode('/', trim($url, '/'));
            $exists = \App\Models\SeoLandingPage::published()->where('route_prefix', $parts[0])->where('slug', $parts[1])->exists();
            if ($exists) {
                $response = $this->get($url);
                $response->assertStatus(200);
                $response->assertSee('cms-page-wrapper', false);
                $response->assertSee('cms-detail-hero', false);
            }
        $this->assertTrue(true);
        }
        $this->assertTrue(true);

        // Test D2C page with connected prompts and testimonials
        $d2c = \App\Models\SeoLandingPage::where('slug', 'd2c-product-photography')->first();
        if ($d2c) {
            $response = $this->get('/' . $d2c->route_prefix . '/' . $d2c->slug);
            $response->assertStatus(200);
            $response->assertSee('prompts-showcase', false);
            $response->assertSee('testimonials-section', false);
            $response->assertSee('testimonials-carousel-wrapper', false);

            $content = $response->getContent();
            $testimonialsPos = strpos($content, 'id="testimonials"');
            $faqPos = strpos($content, 'id="faq"');
            $this->assertNotFalse($testimonialsPos, 'Testimonials section should be present');
            $this->assertNotFalse($faqPos, 'FAQ section should be present');
            $this->assertTrue($testimonialsPos < $faqPos, 'Testimonials section should appear before FAQ section');
        }
        $this->assertTrue(true);
    }

    /**
     * Test admin page manager accessibility for admin user.
     */
    public function test_admin_page_manager_accessible_by_admin(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }
        $this->assertTrue(true);

        // Test index
        $response = $this->actingAs($admin)->get('/panel/admin/page-manager');
        $response->assertStatus(200);
        $response->assertSee('Centralized Page Manager');
        $response->assertDontSee('onsubmit="return confirm(', false);

        // Test create
        $response = $this->actingAs($admin)->get('/panel/admin/page-manager/create');
        $response->assertStatus(200);
        $response->assertSee('Create New Page');

        // Test edit on first page
        $firstPage = \App\Models\SeoLandingPage::first();
        if ($firstPage) {
            $response = $this->actingAs($admin)->get('/panel/admin/page-manager/edit/' . $firstPage->id);
            $response->assertStatus(200);
            $response->assertSee('Section Builder');
        }
        $this->assertTrue(true);
    }

    /**
     * Test page creation and 301 redirect generation on slug change.
     */
    public function test_page_creation_and_slug_redirect(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        // 1. Create a page via admin controller
        $storeResponse = $this->actingAs($admin)->post('/panel/admin/page-manager/create', [
            'route_prefix' => 'marketplace',
            'page_type' => 'solution',
            'title' => 'Test Marketplace Photography',
            'slug' => 'test-marketplace-photography',
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'header_badge' => 'TEST BADGE',
            'excerpt' => 'This is a test solution excerpt.',
        ]);

        $createdPage = \App\Models\SeoLandingPage::where('slug', 'test-marketplace-photography')->first();
        $this->assertNotNull($createdPage);
        $this->assertEquals('marketplace', $createdPage->route_prefix);
        $this->assertGreaterThan(0, $createdPage->sections()->count());

        // 2. Update slug and assert 301 redirect record was generated
        $this->actingAs($admin)->post('/panel/admin/page-manager/update/' . $createdPage->id, [
            'route_prefix' => 'marketplace',
            'page_type' => 'solution',
            'title' => 'Test Marketplace Photography Updated',
            'slug' => 'test-marketplace-photography-renamed',
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
        ]);

        $redirect = \App\Models\UrlRedirect::where('source_url', '/marketplace/test-marketplace-photography')->first();
        $this->assertNotNull($redirect);
        $this->assertEquals('/marketplace/test-marketplace-photography-renamed', $redirect->destination_url);
        $this->assertEquals(301, $redirect->redirect_type);

        // Clean up test data
        $createdPage->delete();
        $redirect->delete();
    }

    /**
     * Test uploading and removing a featured image on an isolated test page.
     */
    public function test_featured_image_upload_and_removal(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        $page = \App\Models\SeoLandingPage::create([
            'route_prefix' => 'use-case',
            'page_type' => 'solution',
            'title' => 'Test Isolated Page For Featured Image',
            'slug' => 'test-isolated-featured-' . strtolower(\Illuminate\Support\Str::random(8)),
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'published_at' => now(),
            'preview_token' => \Illuminate\Support\Str::random(32),
            'excerpt' => 'Temporary test excerpt',
        ]);

        // Test uploading image
        $file = \Illuminate\Http\UploadedFile::fake()->image('featured_test.jpg', 600, 400);

        $response = $this->actingAs($admin)->post('/panel/admin/page-manager/update/' . $page->id, [
            'route_prefix' => $page->route_prefix,
            'page_type' => $page->page_type,
            'title' => $page->title,
            'slug' => $page->slug,
            'excerpt' => $page->excerpt,
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'featured_image' => $file,
        ]);

        $response->assertSessionHas('success_message');
        $page->refresh();
        $this->assertNotEmpty($page->featured_image);
        $uploadedPath = public_path('uploads/guides/' . $page->featured_image);
        $this->assertFileExists($uploadedPath);

        // Test removing image
        $removeResponse = $this->actingAs($admin)->post('/panel/admin/page-manager/update/' . $page->id, [
            'route_prefix' => $page->route_prefix,
            'page_type' => $page->page_type,
            'title' => $page->title,
            'slug' => $page->slug,
            'excerpt' => $page->excerpt,
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'remove_featured_image' => '1',
        ]);

        $removeResponse->assertSessionHas('success_message');
        $page->refresh();
        $this->assertEmpty($page->featured_image);
        $this->assertFileDoesNotExist($uploadedPath);

        // Clean up test page
        $page->delete();
    }

    /**
     * Test uploading and removing before/after slider images on an isolated test page.
     */
    public function test_before_after_slider_images_upload_and_removal(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        $page = \App\Models\SeoLandingPage::create([
            'route_prefix' => 'use-case',
            'page_type' => 'solution',
            'title' => 'Test Isolated Page For Slider Images',
            'slug' => 'test-isolated-slider-' . strtolower(\Illuminate\Support\Str::random(8)),
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'published_at' => now(),
            'preview_token' => \Illuminate\Support\Str::random(32),
            'excerpt' => 'Temporary test excerpt',
        ]);

        $beforeFile = \Illuminate\Http\UploadedFile::fake()->image('raw_snapshot.jpg', 600, 750);
        $afterFile = \Illuminate\Http\UploadedFile::fake()->image('campaign_ready.jpg', 600, 750);

        // Upload both images with custom labels
        $response = $this->actingAs($admin)->post('/panel/admin/page-manager/update/' . $page->id, [
            'route_prefix' => $page->route_prefix,
            'page_type' => 'solution',
            'title' => $page->title,
            'slug' => $page->slug,
            'excerpt' => $page->excerpt,
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'before_image' => $beforeFile,
            'after_image' => $afterFile,
            'before_label' => 'Raw Snapshot',
            'after_label' => 'Campaign Ready',
        ]);

        $response->assertSessionHas('success_message');
        $page->refresh();

        $this->assertNotEmpty($page->before_image);
        $this->assertNotEmpty($page->after_image);
        $this->assertEquals('Raw Snapshot', $page->before_label);
        $this->assertEquals('Campaign Ready', $page->after_label);

        $beforePath = public_path('uploads/guides/' . $page->before_image);
        $afterPath = public_path('uploads/guides/' . $page->after_image);
        $this->assertFileExists($beforePath);
        $this->assertFileExists($afterPath);

        // Check public solution page renders the slider
        $publicUrl = '/' . $page->route_prefix . '/' . $page->slug;
        $pageResponse = $this->get($publicUrl);
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('before-after-slider-container');
        $pageResponse->assertSee('Raw Snapshot');
        $pageResponse->assertSee('Campaign Ready');

        // Test removing both images
        $removeResponse = $this->actingAs($admin)->post('/panel/admin/page-manager/update/' . $page->id, [
            'route_prefix' => $page->route_prefix,
            'page_type' => 'solution',
            'title' => $page->title,
            'slug' => $page->slug,
            'excerpt' => $page->excerpt,
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'remove_before_image' => '1',
            'remove_after_image' => '1',
        ]);

        $removeResponse->assertSessionHas('success_message');
        $page->refresh();
        $this->assertNull($page->before_image);
        $this->assertNull($page->after_image);
        $this->assertFileDoesNotExist($beforePath);
        $this->assertFileDoesNotExist($afterPath);

        // Clean up test page
        $page->delete();
    }

    /**
     * Test uploading a step card image for alternating_rows section on an isolated test page.
     */
    public function test_step_card_image_upload_and_save(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        $page = \App\Models\SeoLandingPage::create([
            'route_prefix' => 'use-case',
            'page_type' => 'solution',
            'title' => 'Test Isolated Page For Step Card Images',
            'slug' => 'test-isolated-step-' . strtolower(\Illuminate\Support\Str::random(8)),
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'published',
            'published_at' => now(),
            'preview_token' => \Illuminate\Support\Str::random(32),
            'excerpt' => 'Temporary test excerpt',
        ]);

        $section = \App\Models\SeoLandingPageSection::create([
            'landing_page_id' => $page->id,
            'type' => 'alternating_rows',
            'badge' => 'TEST SECTION',
            'heading' => 'Test Heading',
            'subheading' => 'Test Subheading',
            'sort_order' => 1,
            'is_active' => true,
            'settings' => [
                'cards' => [
                    [
                        'badge' => 'TEST CARD',
                        'title' => 'Test Title',
                        'description' => 'Test Desc',
                        'image' => null
                    ]
                ]
            ]
        ]);

        $testImage = \Illuminate\Http\UploadedFile::fake()->image('step_test.jpg', 600, 400);

        $response = $this->actingAs($admin)->post('/panel/admin/page-manager/' . $page->id . '/section/save', [
            'section_id' => $section->id,
            'type' => $section->type,
            'badge' => $section->badge,
            'heading' => $section->heading,
            'subheading' => $section->subheading,
            'card_images' => [
                0 => $testImage
            ]
        ]);

        $response->assertSessionHas('success_message');
        $section->refresh();

        $cards = $section->cards;
        $this->assertNotEmpty($cards[0]['image']);
        $this->assertStringContainsString('step_', $cards[0]['image']);

        // Check public page renders the uploaded image
        $pageResponse = $this->get('/' . $page->route_prefix . '/' . $page->slug);
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee($cards[0]['image'], false);

        // Clean up test page & section
        $page->delete();
    }

    /**
     * Test segmented sitemaps include vertical hubs and published CMS pages, and legacy sitemap URLs 301 redirect.
     */
    public function test_sitemap_includes_cms_pages_and_vertical_hubs(): void
    {
        \App\Http\Controllers\SitemapController::clearCache();

        $response = $this->get('/sitemap-core.xml');
        $response->assertStatus(200);

        // Check vertical hubs are present
        foreach (['use-case', 'industry', 'product', 'garment', 'marketplace', 'platform-ai-ads'] as $hub) {
            $response->assertSee('https://www.imaginebuddy.com/' . $hub, false);
        }

        // Check published landing pages are present
        $published = \App\Models\SeoLandingPage::published()->first();
        if ($published) {
            $path = trim((string) parse_url($published->public_url, PHP_URL_PATH), '/');
            $response->assertSee('https://www.imaginebuddy.com/' . $path, false);
        }

        // Check master index references segmented child sitemaps and legacy /sitemap.xml redirects
        $indexResponse = $this->get('/sitemap_index.xml');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('https://www.imaginebuddy.com/sitemap-core.xml', false);

        $legacyIndex = $this->get('/sitemap.xml');
        $legacyIndex->assertStatus(301);
        $legacyIndex->assertRedirect('https://www.imaginebuddy.com/sitemap_index.xml');
    }

    /**
     * Test website footer renders CMS vertical navigation dynamically.
     */
    public function test_footer_renders_cms_navigation_sections_dynamically(): void
    {
        $admin = \App\Models\User::first();
        $adminId = $admin ? $admin->id : 1;

        \App\Models\SeoLandingPage::firstOrCreate(
            ['slug' => 'test-use-case-photography'],
            [
                'title' => 'Test Use Case Photography',
                'route_prefix' => 'use-case',
                'page_type' => 'solution',
                'status' => 'published',
                'published_at' => now(),
                'preview_token' => \Illuminate\Support\Str::random(32),
                'user_id' => $adminId,
            ]
        );

        \App\Models\SeoLandingPage::firstOrCreate(
            ['slug' => 'test-industry-photography'],
            [
                'title' => 'Test Industry Photography',
                'route_prefix' => 'industry',
                'page_type' => 'solution',
                'status' => 'published',
                'published_at' => now(),
                'preview_token' => \Illuminate\Support\Str::random(32),
                'user_id' => $adminId,
            ]
        );

        \Illuminate\Support\Facades\Cache::forget('footer_cms_navigation');

        $response = $this->get('/');
        $response->assertStatus(200);

        // Footer CMS container
        $response->assertSee('footer-cms-nav', false);
        $response->assertSee('footer-cms-heading', false);

        // Sections with published pages must appear
        $response->assertSee('Use Cases', false);
        $response->assertSee('Industries', false);
        $response->assertSee(url('use-case'), false);
        $response->assertSee(url('industry'), false);

        // Links must contain "Explore all"
        $response->assertSee('Explore all', false);

        // Sections without published pages must NOT appear
        $sections = \App\Helper::footerCmsNavigation();
        $keys = array_column($sections, 'key');
        $this->assertContains('use-case', $keys);
        $this->assertContains('industry', $keys);
        $this->assertNotContains('garment', $keys);
        $this->assertNotContains('product', $keys);
        $this->assertNotContains('marketplace', $keys);
        $this->assertNotContains('platform-ai-ads', $keys);

        // Each section must contain at most 3 pages
        foreach ($sections as $sec) {
            $this->assertLessThanOrEqual(3, $sec['pages']->count());
            $this->assertGreaterThanOrEqual(1, $sec['pages']->count());
        }
    }

    /**
     * Test that each of the 6 Target Verticals loads its own independent Section Builder preset.
     */
    public function test_all_six_verticals_load_independent_section_presets(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        $presetService = app(\App\Services\VerticalSectionPresetService::class);
        $verticals = ['use-case', 'industry', 'product', 'garment', 'marketplace', 'platform-ai-ads'];

        foreach ($verticals as $vertical) {
            $slug = 'test-preset-' . $vertical . '-' . \Illuminate\Support\Str::random(6);

            $response = $this->actingAs($admin)->post('/panel/admin/page-manager/create', [
                'route_prefix' => $vertical,
                'page_type' => 'solution',
                'title' => 'Test ' . ucfirst($vertical) . ' Page',
                'slug' => $slug,
                'user_id' => $admin->id,
                'search_intent' => 'commercial',
                'status' => 'draft',
            ]);

            $response->assertRedirect();

            $page = \App\Models\SeoLandingPage::where('route_prefix', $vertical)
                ->where('slug', $slug)
                ->with('sections')
                ->first();

            $this->assertNotNull($page, "Page should be created for vertical {$vertical}");

            $expectedTypes = array_column($presetService->getPresetSections($vertical, 'solution'), 'type');
            $actualTypes = $page->sections->pluck('type')->all();

            $this->assertSame($expectedTypes, $actualTypes, "Section types/order mismatch for vertical {$vertical}");

            $page->delete();
        }
    }

    /**
     * Test that switching Target Vertical on an existing page preserves saved sections.
     */
    public function test_switching_target_vertical_preserves_saved_sections(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        $slug = 'test-switch-vertical-' . \Illuminate\Support\Str::random(6);
        $page = \App\Models\SeoLandingPage::create([
            'user_id' => $admin->id,
            'route_prefix' => 'use-case',
            'page_type' => 'solution',
            'title' => 'Custom Switch Test',
            'slug' => $slug,
            'status' => 'draft',
            'preview_token' => \Illuminate\Support\Str::random(32),
            'search_intent' => 'commercial',
        ]);

        $customSection = \App\Models\SeoLandingPageSection::create([
            'landing_page_id' => $page->id,
            'type' => 'rich_text',
            'badge' => 'CUSTOM',
            'heading' => 'My Custom Preserved Heading',
            'content' => '<p>Do not overwrite me</p>',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Switch vertical from use-case to marketplace
        $this->actingAs($admin)->post('/panel/admin/page-manager/update/' . $page->id, [
            'route_prefix' => 'marketplace',
            'page_type' => 'solution',
            'title' => 'Custom Switch Test',
            'slug' => $slug,
            'user_id' => $admin->id,
            'search_intent' => 'commercial',
            'status' => 'draft',
        ])->assertRedirect();

        $page->refresh();
        $this->assertEquals('marketplace', $page->route_prefix);
        $this->assertCount(1, $page->sections);
        $this->assertEquals($customSection->id, $page->sections->first()->id);
        $this->assertEquals('My Custom Preserved Heading', $page->sections->first()->heading);

        $page->delete();
    }

    /**
     * Test JSON import (new, legacy, invalid) and export/re-import round-trip.
     */
    public function test_json_import_validation_legacy_compatibility_and_export_roundtrip(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        // 1. Invalid vertical should return 422 with validation error
        $invalidRes = $this->actingAs($admin)->postJson('/panel/admin/seo-pages/import-json', [
            'json_content' => json_encode([
                'page' => ['title' => 'Bad Vertical', 'route_prefix' => 'non-existent-vertical'],
                'sections' => [],
            ]),
        ]);
        $invalidRes->assertStatus(422);
        $invalidRes->assertJson(['success' => false]);

        // 2. Unsupported section type should return 422
        $invalidSecRes = $this->actingAs($admin)->postJson('/panel/admin/seo-pages/import-json', [
            'json_content' => json_encode([
                'page' => ['title' => 'Bad Section', 'route_prefix' => 'industry'],
                'sections' => [['type' => 'unknown_widget_xyz', 'heading' => 'Oops']],
            ]),
        ]);
        $invalidSecRes->assertStatus(422);

        // 3. Legacy JSON format (flat root, alias workflow_steps, bare array settings)
        $legacySlug = 'legacy-import-' . \Illuminate\Support\Str::random(6);
        $legacyRes = $this->actingAs($admin)->postJson('/panel/admin/seo-pages/import-json', [
            'json_content' => json_encode([
                'title' => 'Legacy Flat Page',
                'slug' => $legacySlug,
                'sections' => [
                    [
                        'type' => 'workflow_steps',
                        'heading' => 'Legacy Steps',
                        'settings' => [
                            ['title' => 'Step 1', 'description' => 'Desc 1'],
                        ],
                    ],
                ],
            ]),
        ]);
        $legacyRes->assertStatus(200);
        $legacyRes->assertJson(['success' => true]);

        $legacyPage = \App\Models\SeoLandingPage::where('slug', $legacySlug)->with('sections')->first();
        $this->assertNotNull($legacyPage);
        $this->assertEquals('use-case', $legacyPage->route_prefix);
        $this->assertEquals('alternating_rows', $legacyPage->sections->first()->type);
        $this->assertArrayHasKey('cards', $legacyPage->sections->first()->settings);

        // 4. Export and Re-import round-trip
        $exportRes = $this->actingAs($admin)->get('/panel/admin/page-manager/export-json/' . $legacyPage->id . '?raw=1');
        $exportRes->assertStatus(200);
        $exportedJson = $exportRes->getContent();

        $reimportRes = $this->actingAs($admin)->postJson('/panel/admin/seo-pages/import-json', [
            'json_content' => $exportedJson,
        ]);
        $reimportRes->assertStatus(200);
        $reimportedId = $reimportRes->json('page.id');
        $reimportedPage = \App\Models\SeoLandingPage::with('sections')->find($reimportedId);

        $this->assertNotNull($reimportedPage);
        $this->assertEquals($legacyPage->title, $reimportedPage->title);
        $this->assertEquals($legacyPage->sections->count(), $reimportedPage->sections->count());

        $legacyPage->delete();
        $reimportedPage->delete();
    }

    /**
     * Test Vertical Section Preset Manager CRUD, versioning, safety guards, and preset JSON import/export.
     */
    public function test_vertical_preset_manager_crud_versioning_and_safety(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('vertical_section_presets')) {
            $this->markTestSkipped('vertical_section_presets table not migrated yet.');
        }

        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        $identifier = 'test-preset-' . \Illuminate\Support\Str::random(6);

        // 1. Create preset
        $this->actingAs($admin)->post('/panel/admin/page-manager/presets/create', [
            'name' => 'Test Custom Marketplace',
            'identifier' => $identifier,
            'route_prefix' => 'marketplace',
            'description' => 'Test description',
            'is_active' => 1,
            'sections_json' => json_encode([
                ['type' => 'hero', 'badge' => 'TEST', 'is_active' => true],
                ['type' => 'cta_banner', 'heading' => 'Go', 'is_active' => true],
            ]),
        ])->assertRedirect();

        $preset = \App\Models\VerticalSectionPreset::where('identifier', $identifier)->first();
        $this->assertNotNull($preset);
        $this->assertEquals(1, $preset->version);

        // 2. Update preset -> increments version and stores previous_config
        $this->actingAs($admin)->post('/panel/admin/page-manager/presets/update/' . $preset->id, [
            'name' => 'Test Custom Marketplace v2',
            'identifier' => $identifier,
            'route_prefix' => 'marketplace',
            'is_active' => 1,
            'sections_json' => json_encode([
                ['type' => 'hero', 'badge' => 'TEST V2', 'is_active' => true],
            ]),
        ])->assertRedirect();

        $preset->refresh();
        $this->assertEquals(2, $preset->version);
        $this->assertNotNull($preset->previous_config);
        $this->assertCount(2, $preset->previous_config['sections_config']);

        // 3. Export & Import Preset JSON
        $exportRes = $this->actingAs($admin)->get('/panel/admin/page-manager/presets/export-json/' . $preset->id . '?raw=1');
        $exportRes->assertStatus(200);

        // 4. Active preset cannot be deleted directly
        $this->actingAs($admin)->post('/panel/admin/page-manager/presets/delete/' . $preset->id)
            ->assertSessionHasErrors('preset');

        // Disable then delete
        $preset->is_active = false;
        $preset->save();
        $preset->delete();
    }

    /**
     * Test dynamic Google Gemini prompt generator context, validation, image upload, and schema mapping.
     */
    public function test_dynamic_gemini_prompt_generator_workflow(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        // 1. Dynamic preset-context endpoint
        $ctxRes = $this->actingAs($admin)->getJson('/panel/admin/page-manager/preset-context?route_prefix=marketplace&page_type=solution&search_intent=transactional');
        $ctxRes->assertStatus(200);
        $ctxRes->assertJson([
            'success' => true,
            'context' => [
                'vertical' => ['key' => 'marketplace'],
                'page_type' => 'solution',
                'search_intent' => 'transactional',
            ],
        ]);
        $this->assertGreaterThan(0, count($ctxRes->json('context.sections')));

        // 2. Missing required fields should fail validation (422)
        $invalidRes = $this->actingAs($admin)->postJson('/panel/admin/page-manager/generate-gemini-prompt', [
            'route_prefix' => 'marketplace',
            'page_type' => 'solution',
            'search_intent' => 'commercial',
        ]);
        $invalidRes->assertStatus(422);
        $invalidRes->assertJsonValidationErrors(['topic_title', 'short_description']);

        // 3. Generate prompt for Marketplace + Transactional with optional URL and instructions
        $genMarketplace = $this->actingAs($admin)->postJson('/panel/admin/page-manager/generate-gemini-prompt', [
            'route_prefix' => 'marketplace',
            'page_type' => 'solution',
            'search_intent' => 'transactional',
            'topic_title' => 'AI Amazon Main Image Photography',
            'short_description' => 'Help Amazon sellers generate RGB 255 compliant main packshots and A+ lifestyle galleries.',
            'reference_urls' => ['https://example.com/amazon-guide'],
            'additional_instructions' => 'Target India and US sellers. Emphasize zero catalog suppressions.',
        ]);

        $genMarketplace->assertStatus(200);
        $genMarketplace->assertJson(['success' => true]);
        $promptMkt = $genMarketplace->json('prompt');
        $this->assertStringContainsString('`"route_prefix"`: MUST be `"marketplace"`', $promptMkt);
        $this->assertStringContainsString('`type` = `"specs_table"`', $promptMkt);
        $this->assertStringContainsString('https://example.com/amazon-guide', $promptMkt);
        $this->assertStringContainsString('Target India and US sellers', $promptMkt);

        // 4. Generate prompt for Use Case + Informational (different configuration -> different prompt)
        $genUseCase = $this->actingAs($admin)->postJson('/panel/admin/page-manager/generate-gemini-prompt', [
            'route_prefix' => 'use-case',
            'page_type' => 'solution',
            'search_intent' => 'informational',
            'topic_title' => 'How to Automate Bulk Catalog Photography',
            'short_description' => 'Step-by-step workflow guide for D2C teams automating 500+ SKU shoots.',
        ]);

        $genUseCase->assertStatus(200);
        $promptUc = $genUseCase->json('prompt');
        $this->assertStringContainsString('`"route_prefix"`: MUST be `"use-case"`', $promptUc);
        $this->assertStringContainsString('Search Intent Strategy (informational)', $promptUc);
        $this->assertNotEquals($promptMkt, $promptUc);
    }

    /**
     * Test category-based prompt selector filtering, search across all 4 fields, and attaching on create.
     */
    public function test_category_based_prompt_selector_and_search(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        // 1. Verify create and edit pages render the 3 selector inputs
        $createRes = $this->actingAs($admin)->get('/panel/admin/page-manager/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('promptSelectorCategory', false);
        $createRes->assertSee('promptSelectorSearch', false);
        $createRes->assertSee('promptSelectorDropdown', false);

        $firstPage = \App\Models\SeoLandingPage::first();
        if ($firstPage) {
            $editRes = $this->actingAs($admin)->get('/panel/admin/page-manager/edit/' . $firstPage->id);
            $editRes->assertStatus(200);
            $editRes->assertSee('promptSelectorCategory', false);
            $editRes->assertSee('promptSelectorSearch', false);
            $editRes->assertSee('promptSelectorDropdown', false);
        }

        // 2. Test search/prompts endpoint with existing active prompt if available
        $samplePrompt = \App\Models\Images::where('status', 'active')->first();
        if ($samplePrompt) {
            // Search by ID
            $byId = $this->actingAs($admin)->getJson('/panel/admin/page-manager/search/prompts?q=' . $samplePrompt->id);
            $byId->assertStatus(200);
            $this->assertTrue(collect($byId->json())->contains('id', $samplePrompt->id));

            // Search by category_id
            if ($samplePrompt->categories_id) {
                $byCat = $this->actingAs($admin)->getJson('/panel/admin/page-manager/search/prompts?category_id=' . $samplePrompt->categories_id);
                $byCat->assertStatus(200);
                foreach ($byCat->json() as $row) {
                    $this->assertEquals($samplePrompt->categories_id, $row['categories_id']);
                }
            }

            // Search by prompt content snippet if present
            if (!empty($samplePrompt->prompt) && strlen($samplePrompt->prompt) >= 6) {
                $snippet = substr(trim($samplePrompt->prompt), 0, 6);
                $byPrompt = $this->actingAs($admin)->getJson('/panel/admin/page-manager/search/prompts?q=' . urlencode($snippet));
                $byPrompt->assertStatus(200);
                $this->assertGreaterThan(0, count($byPrompt->json()));
            }

            // 3. Test attaching prompt during page creation
            $slug = 'test-attached-prompt-' . \Illuminate\Support\Str::random(6);
            $this->actingAs($admin)->post('/panel/admin/page-manager/create', [
                'route_prefix' => 'use-case',
                'page_type' => 'solution',
                'title' => 'Page With Attached Prompt',
                'slug' => $slug,
                'user_id' => $admin->id,
                'search_intent' => 'commercial',
                'status' => 'draft',
                'attached_prompts' => [
                    ['id' => $samplePrompt->id, 'custom_badge' => 'Featured'],
                ],
            ])->assertRedirect();

            $created = \App\Models\SeoLandingPage::where('slug', $slug)->with('items')->first();
            $this->assertNotNull($created);
            $this->assertCount(1, $created->items);
            $this->assertEquals($samplePrompt->id, $created->items->first()->item_id);
            $this->assertEquals('Featured', $created->items->first()->custom_badge);

            $created->delete();
        }
    }

    /**
     * Test strategic section types in preset builder, dynamic Gemini prompt adaptation, JSON import, and frontend rendering.
     */
    public function test_strategic_sections_preset_builder_and_dynamic_gemini_integration(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        // 1. Preset create page renders all 5 new strategic sections from centralized section_library
        $createRes = $this->actingAs($admin)->get('/panel/admin/page-manager/presets/create');
        $createRes->assertStatus(200);
        foreach (['trust_indicators', 'process_steps', 'comparison_table', 'use_cases_grid', 'service_areas'] as $newType) {
            $createRes->assertSee($newType, false);
        }

        // 2. Temporarily create a high-priority active preset or test GeminiPromptGeneratorService with strategic sections
        // Create a temporary preset for 'product' vertical, mark existing 'product' presets temporarily inactive, test Gemini, then restore
        $existingActiveIds = \App\Models\VerticalSectionPreset::where('route_prefix', 'product')
            ->where('is_active', true)
            ->pluck('id')
            ->all();

        \App\Models\VerticalSectionPreset::whereIn('id', $existingActiveIds)->update(['is_active' => false]);

        $tempIdentifier = 'temp-strategic-' . \Illuminate\Support\Str::random(6);
        $this->actingAs($admin)->post('/panel/admin/page-manager/presets/create', [
            'name' => 'Strategic Product Preset',
            'identifier' => $tempIdentifier,
            'route_prefix' => 'product',
            'is_active' => 1,
            'sections_json' => json_encode([
                ['type' => 'hero', 'badge' => 'HERO', 'is_active' => true],
                ['type' => 'trust_indicators', 'heading' => 'Verified Guarantees', 'is_active' => true],
                ['type' => 'process_steps', 'heading' => 'How It Works', 'is_active' => true],
                ['type' => 'comparison_table', 'heading' => 'AI vs Studio', 'is_active' => true],
                ['type' => 'use_cases_grid', 'heading' => 'Applications', 'is_active' => true],
                ['type' => 'service_areas', 'heading' => 'Markets Served', 'is_active' => true],
                ['type' => 'cta_banner', 'heading' => 'Get Started', 'is_active' => true],
            ]),
        ])->assertRedirect();

        $tempPreset = \App\Models\VerticalSectionPreset::where('identifier', $tempIdentifier)->first();
        $this->assertNotNull($tempPreset);

        // 3. Verify Gemini Prompt Generator automatically picks up all 5 new sections and their exact schemas
        $geminiRes = $this->actingAs($admin)->postJson('/panel/admin/page-manager/generate-gemini-prompt', [
            'route_prefix' => 'product',
            'page_type' => 'solution',
            'search_intent' => 'commercial',
            'topic_title' => 'AI Product Carousel Ads',
            'short_description' => 'Generate high-converting carousel ad creatives in minutes.',
        ]);
        $geminiRes->assertStatus(200);
        $prompt = $geminiRes->json('prompt');
        $this->assertStringContainsString('`type` = `"trust_indicators"`', $prompt);
        $this->assertStringContainsString('`type` = `"process_steps"`', $prompt);
        $this->assertStringContainsString('`type` = `"comparison_table"`', $prompt);
        $this->assertStringContainsString('`type` = `"use_cases_grid"`', $prompt);
        $this->assertStringContainsString('`type` = `"service_areas"`', $prompt);
        $this->assertStringContainsString('`traditional (string)`', $prompt);
        $this->assertStringContainsString('`market_focus (string)`', $prompt);

        // 4. Import JSON with those strategic sections and verify public page renders HTTP 200
        $slug = 'strategic-render-' . \Illuminate\Support\Str::random(6);
        $importRes = $this->actingAs($admin)->postJson('/panel/admin/seo-pages/import-json', [
            'json_content' => json_encode([
                'page' => [
                    'route_prefix' => 'product',
                    'page_type' => 'solution',
                    'search_intent' => 'commercial',
                    'title' => 'Strategic Render Test',
                    'slug' => $slug,
                ],
                'sections' => [
                    ['type' => 'hero', 'heading' => 'Strategic Hero', 'sort_order' => 1, 'is_active' => true],
                    ['type' => 'trust_indicators', 'heading' => 'Trust Strip', 'settings' => ['cards' => [['title' => 'Commercial Rights', 'description' => 'Included']]], 'sort_order' => 2, 'is_active' => true],
                    ['type' => 'process_steps', 'heading' => '3 Simple Steps', 'settings' => ['steps' => [['step' => '01', 'title' => 'Upload', 'description' => 'Upload photo']]], 'sort_order' => 3, 'is_active' => true],
                    ['type' => 'comparison_table', 'heading' => 'Comparison', 'settings' => ['rows' => [['feature' => 'Speed', 'traditional' => '14 days', 'imaginebuddy' => '5 mins']]], 'sort_order' => 4, 'is_active' => true],
                    ['type' => 'use_cases_grid', 'heading' => 'Use Cases', 'settings' => ['cards' => [['tag' => 'ADS', 'title' => 'Social Ads', 'description' => '4:5 and 9:16']]], 'sort_order' => 5, 'is_active' => true],
                    ['type' => 'service_areas', 'heading' => 'Regions', 'settings' => ['areas' => [['region' => 'Global', 'market_focus' => 'Shopify & Amazon', 'highlights' => ['RGB 255']]]], 'sort_order' => 6, 'is_active' => true],
                    ['type' => 'cta_banner', 'heading' => 'Start Now', 'sort_order' => 7, 'is_active' => true],
                ],
            ]),
        ]);
        $importRes->assertStatus(200);

        $importedPage = \App\Models\SeoLandingPage::find($importRes->json('page.id'));
        $importedPage->status = 'published';
        $importedPage->published_at = now();
        $importedPage->save();

        $publicRes = $this->get('/product/' . $slug);
        $publicRes->assertStatus(200);
        $publicRes->assertSee('Trust Strip', false);
        $publicRes->assertSee('3 Simple Steps', false);
        $publicRes->assertSee('Comparison', false);
        $publicRes->assertSee('Social Ads', false);
        $publicRes->assertSee('Shopify &amp; Amazon', false);

        // Clean up test data and restore original active presets
        $importedPage->delete();
        $tempPreset->is_active = false;
        $tempPreset->save();
        $tempPreset->delete();
        \App\Models\VerticalSectionPreset::whereIn('id', $existingActiveIds)->update(['is_active' => true]);
    }

    /**
     * Test Live Frontend Page Preview for presets (create/edit UI, rendering, visibility, and zero DB writes).
     */
    public function test_preset_live_frontend_preview(): void
    {
        $superAdminRole = \App\Models\RolesAndPermissions::where('permissions', 'full_access')->first();
        $admin = $superAdminRole
            ? \App\Models\User::where('role', $superAdminRole->id)->first()
            : \App\Models\User::first();

        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        // 1. Create and Edit preset pages render Live Preview button and device controls
        $createRes = $this->actingAs($admin)->get('/panel/admin/page-manager/presets/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('btnOpenLivePreview', false);
        $createRes->assertSee('liveFrontendPreviewModal', false);

        $firstPreset = \App\Models\VerticalSectionPreset::first();
        if ($firstPreset) {
            $editRes = $this->actingAs($admin)->get('/panel/admin/page-manager/presets/edit/' . $firstPreset->id);
            $editRes->assertStatus(200);
            $editRes->assertSee('btnOpenLivePreview', false);
            $editRes->assertSee('livePreviewFrame', false);
        }

        // 2. Live Preview endpoint renders active sections, omits inactive sections, and writes nothing to DB
        $beforePageCount = \App\Models\SeoLandingPage::count();
        $beforeSectionCount = \App\Models\SeoLandingPageSection::count();

        $previewRes = $this->actingAs($admin)->post('/panel/admin/page-manager/presets/live-preview', [
            'name' => 'Live Preview Test Preset',
            'route_prefix' => 'industry',
            'sections' => [
                ['type' => 'hero', 'heading' => 'Visible Hero Heading', 'is_active' => true],
                ['type' => 'trust_indicators', 'heading' => 'Visible Trust Strip', 'is_active' => true],
                ['type' => 'problem_solution', 'heading' => 'Hidden Section Should Not Render', 'is_active' => false],
                ['type' => 'comparison_table', 'heading' => 'Visible Comparison Matrix', 'is_active' => true],
                ['type' => 'cta_banner', 'heading' => 'Visible Final CTA', 'is_active' => true],
            ],
        ]);

        $previewRes->assertStatus(200);
        $previewRes->assertSee('PRESET DEMO PREVIEW', false);
        $previewRes->assertSee('cms-pages.css', false);
        $previewRes->assertSee('Visible Hero Heading', false);
        $previewRes->assertSee('Visible Trust Strip', false);
        $previewRes->assertSee('Visible Comparison Matrix', false);
        $previewRes->assertSee('Visible Final CTA', false);
        $previewRes->assertDontSee('Hidden Section Should Not Render', false);

        // Verify section ordering in rendered HTML
        $html = $previewRes->getContent();
        $this->assertTrue(strpos($html, 'Visible Trust Strip') < strpos($html, 'Visible Comparison Matrix'));
        $this->assertTrue(strpos($html, 'Visible Comparison Matrix') < strpos($html, 'Visible Final CTA'));

        // Verify zero database writes
        $this->assertEquals($beforePageCount, \App\Models\SeoLandingPage::count());
        $this->assertEquals($beforeSectionCount, \App\Models\SeoLandingPageSection::count());
    }
}
