<?php

namespace Tests\Feature;

use App\Models\AdminSettings;
use App\Models\Countries;
use App\Models\RolesAndPermissions;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminMembersManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        view()->share([
            'settings' => AdminSettings::first(),
            'categoriesCount' => \App\Models\Categories::count(),
            'categoriesMain' => \App\Models\Categories::where('mode', 'on')->orderBy('name')->take(5)->get(),
            'languages' => \App\Models\Languages::orderBy('name')->get(),
            'taxRatesCount' => \App\Models\TaxRates::whereStatus('1')->count(),
            'userCount' => User::whereStatus('active')->count(),
            'downloadsCount' => \App\Models\Downloads::count(),
            'imagesCount' => \App\Models\Images::whereStatus('active')->count(),
            'skillsCount' => \App\Models\Skill::published()->count(),
            'plansActive' => \App\Models\Plans::whereStatus('1')->count(),
            'depositsPendingCount' => 0,
            'withdrawalsPendingCount' => 0,
            'imagesPendingCount' => 0,
            'usersReported' => 0,
            'imagesReported' => 0,
            'hireNewInquiriesCount' => 0,
        ]);
    }

    protected function createUser(array $overrides = []): User
    {
        $country = Countries::first();
        $uniq = strtolower(Str::random(8));

        return User::create(array_merge([
            'username' => 'm_' . $uniq,
            'name' => 'Member ' . $uniq,
            'bio' => '',
            'countries_id' => $country ? $country->id : 1,
            'password' => bcrypt('SecretPass123!'),
            'email' => "member_{$uniq}@example.com",
            'avatar' => 'default.jpg',
            'cover' => 'cover.jpg',
            'status' => 'active',
            'type_account' => '1',
            'website' => '',
            'twitter' => '',
            'paypal_account' => '',
            'activation_code' => '',
            'oauth_uid' => '',
            'oauth_provider' => '',
            'token' => Str::random(60),
            'authorized_to_upload' => 'no',
            'role' => 0,
            'ip' => '127.0.0.1',
            'marketing_opt_in' => 0,
            'date' => now(),
        ], $overrides));
    }

    protected function createAdminUser(): User
    {
        $role = RolesAndPermissions::where('permissions', 'full_access')->first()
            ?? RolesAndPermissions::create([
                'name' => 'Test Super Admin',
                'permissions' => 'full_access',
            ]);

        return $this->createUser([
            'name' => 'Admin Tester',
            'role' => $role->id,
        ]);
    }

    public function test_guest_and_normal_user_cannot_access_admin_members(): void
    {
        $this->get('/panel/admin/members')->assertRedirect('/login');

        $normalUser = $this->createUser(['role' => 0]);
        $this->actingAs($normalUser)->get('/panel/admin/members')->assertRedirect('/');
    }

    public function test_admin_can_view_members_with_and_without_profile(): void
    {
        $admin = $this->createAdminUser();
        $legacyMember = $this->createUser(['name' => 'Legacy NoProfile User']);
        $modernMember = $this->createUser([
            'name' => 'Modern Profiled User',
            'company' => 'PixelCraft Co',
            'marketing_opt_in' => 1,
        ]);

        $profile = new UserProfile([
            'phone' => '+91 9123456789',
            'job_role' => 'Brand Owner / Founder',
            'industry' => 'Fashion & Apparel',
            'primary_purpose' => 'D2C Storefront & Product Pages',
            'completion_percentage' => 90,
            'profile_completed_at' => now(),
        ]);
        $profile->user_id = $modernMember->id;
        $profile->save();

        $response = $this->actingAs($admin)->get('/panel/admin/members');

        $response->assertStatus(200);
        $response->assertSee('Legacy NoProfile User');
        $response->assertSee('Modern Profiled User');
        $response->assertSee('PixelCraft Co');
        $response->assertSee('+91 9123456789');
        $response->assertSee('Brand Owner / Founder');
        $response->assertSee('Fashion &amp; Apparel', false);
    }

    public function test_search_and_combined_filters_work_and_reset_gracefully(): void
    {
        $admin = $this->createAdminUser();
        $uniqueTag = strtolower(Str::random(6));

        $match = $this->createUser([
            'name' => "Zara {$uniqueTag}",
            'company' => "ZaraStudio_{$uniqueTag}",
            'status' => 'active',
            'marketing_opt_in' => 1,
        ]);
        $matchProfile = new UserProfile([
            'phone' => '+44 7700900111',
            'job_role' => 'Creative Director / Art Director',
            'industry' => 'Jewelry & Watches',
            'primary_purpose' => 'Paid Social & Meta/Google Ads',
            'completion_percentage' => 80,
            'profile_completed_at' => now(),
        ]);
        $matchProfile->user_id = $match->id;
        $matchProfile->save();

        $nonMatch = $this->createUser([
            'name' => "Other {$uniqueTag}",
            'status' => 'pending',
            'marketing_opt_in' => 0,
        ]);
        $nonMatchProfile = new UserProfile([
            'job_role' => 'Student / Educator',
            'industry' => 'Pet Supplies',
            'primary_purpose' => 'Learning & Skill Building',
            'completion_percentage' => 50,
            'profile_completed_at' => null,
        ]);
        $nonMatchProfile->user_id = $nonMatch->id;
        $nonMatchProfile->save();

        // Search by company + combined filters
        $response = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => "ZaraStudio_{$uniqueTag}",
            'job_role' => 'Creative Director / Art Director',
            'industry' => 'Jewelry & Watches',
            'status' => 'active',
            'marketing' => 'opted_in',
            'profile_status' => 'completed',
        ]));

        $response->assertStatus(200);
        $response->assertSee("Zara {$uniqueTag}");
        $response->assertDontSee("Other {$uniqueTag}");

        // Search by phone
        $phoneRes = $this->actingAs($admin)->get('/panel/admin/members?q=' . urlencode('7700900111'));
        $phoneRes->assertStatus(200);
        $phoneRes->assertSee("Zara {$uniqueTag}");

        // Empty results keep search bar and show Reset Filters
        $emptyRes = $this->actingAs($admin)->get('/panel/admin/members?q=nonexistent_' . Str::random(10));
        $emptyRes->assertStatus(200);
        $emptyRes->assertSee('Reset Filters');
    }

    public function test_pagination_preserves_filters_and_handles_invalid_page(): void
    {
        $admin = $this->createAdminUser();
        $batchTag = 'batch_' . strtolower(Str::random(6));

        for ($i = 1; $i <= 23; $i++) {
            $u = $this->createUser(['name' => "{$batchTag}_{$i}"]);
            $p = new UserProfile([
                'job_role' => 'E-commerce Seller',
                'industry' => 'Electronics & Gadgets',
                'profile_completed_at' => now(),
                'completion_percentage' => 60,
            ]);
            $p->user_id = $u->id;
            $p->save();
        }

        $page1 = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $batchTag,
            'job_role' => 'E-commerce Seller',
            'per_page' => 20,
        ]));

        $page1->assertStatus(200);
        $page1->assertSee('page=2', false);
        $page1->assertSee('job_role=E-commerce%20Seller', false);

        $page2 = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $batchTag,
            'job_role' => 'E-commerce Seller',
            'per_page' => 20,
            'page' => 2,
        ]));
        $page2->assertStatus(200);

        // Out-of-range page redirects cleanly to last valid page (page 2)
        $invalidPage = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $batchTag,
            'job_role' => 'E-commerce Seller',
            'per_page' => 20,
            'page' => 999,
        ]));
        $invalidPage->assertRedirect();
        $this->assertStringContainsString('page=2', $invalidPage->headers->get('Location'));
        $this->assertStringContainsString('E-commerce', $invalidPage->headers->get('Location'));
    }

    public function test_admin_member_detail_modal_displays_profile_fields(): void
    {
        $admin = $this->createAdminUser();
        $member = $this->createUser([
            'name' => 'Detail Modal User',
            'company' => 'Modal Brand LLC',
            'state' => 'Delhi',
            'city' => 'New Delhi',
            'marketing_opt_in' => 1,
        ]);

        $profile = new UserProfile([
            'phone' => '+91 9811122233',
            'job_role' => 'Product Photographer / Studio',
            'industry' => 'Luxury & Lifestyle',
            'primary_purpose' => 'Client Campaigns & Agency Work',
            'team_size' => '11-50 people',
            'completion_percentage' => 100,
            'profile_completed_at' => now(),
        ]);
        $profile->user_id = $member->id;
        $profile->save();

        $response = $this->actingAs($admin)->get("/panel/admin/members/{$member->id}/detail");

        $response->assertStatus(200);
        $response->assertSee('Business, Profile &amp; Marketing', false);
        $response->assertSee('+91 9811122233');
        $response->assertSee('Modal Brand LLC');
        $response->assertSee('Product Photographer / Studio');
        $response->assertSee('Luxury &amp; Lifestyle', false);
        $response->assertSee('11-50 people');
        $response->assertSee('100% Completed');
    }
}
