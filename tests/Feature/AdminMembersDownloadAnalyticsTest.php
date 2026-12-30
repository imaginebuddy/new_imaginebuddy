<?php

namespace Tests\Feature;

use App\Models\AdminSettings;
use App\Models\Countries;
use App\Models\Downloads;
use App\Models\Images;
use App\Models\Plans;
use App\Models\RolesAndPermissions;
use App\Models\Skill;
use App\Models\SkillDownload;
use App\Models\Subscriptions;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminMembersDownloadAnalyticsTest extends TestCase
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
            'downloadsCount' => Downloads::count(),
            'imagesCount' => Images::whereStatus('active')->count(),
            'skillsCount' => Skill::published()->count(),
            'plansActive' => Plans::whereStatus('1')->count(),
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
            'username' => 'da_' . $uniq,
            'name' => 'DA ' . $uniq,
            'bio' => '',
            'countries_id' => $country ? $country->id : 1,
            'password' => bcrypt('SecretPass123!'),
            'email' => "da_{$uniq}@example.com",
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
            'name' => 'Analytics Admin',
            'role' => $role->id,
        ]);
    }

    public function test_prompt_download_counts_respect_date_filters_and_exclude_non_prompt_downloads(): void
    {
        $admin = $this->createAdminUser();
        $member = $this->createUser(['name' => 'PromptAnalyticsMember']);
        $image = Images::first();
        if (!$image) {
            $this->markTestSkipped('No image record available for download test.');
        }

        $tz = config('app.timezone', 'Asia/Kolkata');
        $today = Carbon::now($tz);
        $yesterday = $today->copy()->subDay();
        $lastMonth = $today->copy()->subMonthsNoOverflow(1)->startOfMonth()->addDays(2);

        // 2 prompt copies today
        for ($i = 0; $i < 2; $i++) {
            $d = new Downloads();
            $d->images_id = $image->id;
            $d->user_id = $member->id;
            $d->ip = '127.0.0.1';
            $d->type = 'free';
            $d->size = 'prompt';
            $d->action_type = 'copy';
            $d->date = $today->copy()->setTime(10, $i, 0);
            $d->save();
        }

        // 1 non-prompt image download today (should NOT be counted as prompt download)
        $imgDl = new Downloads();
        $imgDl->images_id = $image->id;
        $imgDl->user_id = $member->id;
        $imgDl->ip = '127.0.0.1';
        $imgDl->type = 'free';
        $imgDl->size = 'large';
        $imgDl->action_type = 'download';
        $imgDl->date = $today->copy()->setTime(11, 0, 0);
        $imgDl->save();

        // 3 prompt copies yesterday
        for ($i = 0; $i < 3; $i++) {
            $d = new Downloads();
            $d->images_id = $image->id;
            $d->user_id = $member->id;
            $d->ip = '127.0.0.1';
            $d->type = 'free';
            $d->size = 'prompt';
            $d->action_type = 'copy';
            $d->date = $yesterday->copy()->setTime(14, $i, 0);
            $d->save();
        }

        // 4 prompt copies last month
        for ($i = 0; $i < 4; $i++) {
            $d = new Downloads();
            $d->images_id = $image->id;
            $d->user_id = $member->id;
            $d->ip = '127.0.0.1';
            $d->type = 'free';
            $d->size = 'prompt';
            $d->action_type = 'copy';
            $d->date = $lastMonth->copy()->setTime(12, $i, 0);
            $d->save();
        }

        // Today -> 2
        $resToday = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $member->email,
            'prompt_period' => 'today',
        ]));
        $resToday->assertStatus(200);
        $this->assertSame(2, $resToday->viewData('promptDownloadCounts')[$member->id] ?? 0);

        // Yesterday -> 3
        $resYesterday = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $member->email,
            'prompt_period' => 'yesterday',
        ]));
        $resYesterday->assertStatus(200);
        $this->assertSame(3, $resYesterday->viewData('promptDownloadCounts')[$member->id] ?? 0);

        // Custom range covering last month -> 4
        $resCustom = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $member->email,
            'prompt_period' => 'custom',
            'prompt_from' => $lastMonth->format('Y-m-d'),
            'prompt_to' => $lastMonth->format('Y-m-d'),
        ]));
        $resCustom->assertStatus(200);
        $this->assertSame(4, $resCustom->viewData('promptDownloadCounts')[$member->id] ?? 0);
    }

    public function test_skill_download_counts_and_subscription_eligibility(): void
    {
        $admin = $this->createAdminUser();
        $skill = Skill::first();
        if (!$skill) {
            $this->markTestSkipped('No skill record available for skill download test.');
        }

        $tz = config('app.timezone', 'Asia/Kolkata');
        $today = Carbon::now($tz);

        $freeMember = $this->createUser(['name' => 'FreeNoSkillMember']);
        $expiredSubMember = $this->createUser(['name' => 'ExpiredSkillMember']);

        // Record 2 historical skill downloads for the expired subscriber today
        for ($i = 0; $i < 2; $i++) {
            SkillDownload::create([
                'user_id' => $expiredSubMember->id,
                'skill_id' => $skill->id,
                'subscription_id' => null,
                'skill_version' => $skill->version ?? '1.0',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'PHPUnit',
                'downloaded_at' => $today->copy()->setTime(9, $i, 0),
            ]);
        }

        $resFree = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $freeMember->email,
            'skill_period' => 'today',
        ]));
        $resFree->assertStatus(200);
        $resFree->assertSee('N/A (Free)');

        $resExpired = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $expiredSubMember->email,
            'skill_period' => 'today',
        ]));
        $resExpired->assertStatus(200);
        $this->assertSame(2, $resExpired->viewData('skillDownloadCounts')[$expiredSubMember->id] ?? 0);
        $resExpired->assertSee('Expired Sub');
    }

    public function test_reversed_custom_date_range_shows_validation_error_and_does_not_crash(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'prompt_period' => 'custom',
            'prompt_from' => '2026-12-20',
            'prompt_to' => '2026-12-10',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Prompt Downloads end date must be on or after the start date.');
    }

    public function test_pagination_preserves_download_analytics_filters(): void
    {
        $admin = $this->createAdminUser();
        $tag = 'pdl_' . strtolower(Str::random(5));

        for ($i = 1; $i <= 22; $i++) {
            $this->createUser(['name' => "{$tag}_{$i}"]);
        }

        $response = $this->actingAs($admin)->get('/panel/admin/members?' . http_build_query([
            'q' => $tag,
            'prompt_period' => 'yesterday',
            'skill_period' => 'this_week',
            'per_page' => 20,
        ]));

        $response->assertStatus(200);
        $response->assertSee('prompt_period=yesterday', false);
        $response->assertSee('skill_period=this_week', false);
        $response->assertSee('page=2', false);
    }
}
