<?php

namespace Tests\Feature;

use App\Models\AdminSettings;
use App\Models\Plans;
use App\Models\Skill;
use App\Models\SkillDownload;
use App\Models\Subscriptions;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Tests\TestCase;

class SkillDailyDownloadLimitTest extends TestCase
{
    protected ?int $originalSkillLimit = null;
    protected array $createdUserIds = [];
    protected array $createdPlanIds = [];
    protected array $createdSubscriptionIds = [];
    protected array $createdSkillIds = [];
    protected array $createdZipPaths = [];

    protected function setUp(): void
    {
        parent::setUp();

        $settings = AdminSettings::first();
        if ($settings) {
            $this->originalSkillLimit = $settings->daily_limit_skills;
            View::share('settings', $settings);
        }
    }

    protected function tearDown(): void
    {
        if (!empty($this->createdUserIds)) {
            SkillDownload::whereIn('user_id', $this->createdUserIds)->delete();
        }
        if (!empty($this->createdSubscriptionIds)) {
            Subscriptions::whereIn('id', $this->createdSubscriptionIds)->delete();
        }
        if (!empty($this->createdPlanIds)) {
            Plans::whereIn('id', $this->createdPlanIds)->delete();
        }
        if (!empty($this->createdSkillIds)) {
            Skill::whereIn('id', $this->createdSkillIds)->forceDelete();
        }
        if (!empty($this->createdUserIds)) {
            User::whereIn('id', $this->createdUserIds)->delete();
        }
        foreach ($this->createdZipPaths as $path) {
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
        }

        if ($this->originalSkillLimit !== null) {
            $settings = AdminSettings::first();
            if ($settings) {
                $settings->daily_limit_skills = $this->originalSkillLimit;
                $settings->save();
            }
        }

        parent::tearDown();
    }

    protected function createTestUser(): User
    {
        $unique = Str::random(8);
        $user = new User();
        $user->name = 'Test Skill User ' . $unique;
        $user->username = 'testskill_' . strtolower($unique);
        $user->email = 'testskill_' . strtolower($unique) . '@example.com';
        $user->password = bcrypt('password123');
        $user->role = 'normal';
        $user->status = 'active';
        $user->save();

        $this->createdUserIds[] = $user->id;
        return $user;
    }

    protected function createSkillPlan(bool $skillsAccess = true): Plans
    {
        if ($skillsAccess) {
            $existing = Plans::where('skills_download_access', 1)->first();
            if ($existing) {
                return $existing;
            }
        }

        $unique = strtolower(Str::random(5));
        $plan = new Plans();
        $plan->plan_id = 'ts_' . $unique;
        $plan->name = 'Test Skill Plan ' . $unique;
        $plan->price = 9.00;
        $plan->price_year = 99.00;
        $plan->download_limits = 100;
        $plan->skills_download_access = $skillsAccess ? 1 : 0;
        $plan->status = '1';
        $plan->save();

        $this->createdPlanIds[] = $plan->id;
        return $plan;
    }

    protected function createSubscription(User $user, Plans $plan, bool $expired = false): Subscriptions
    {
        $sub = new Subscriptions();
        $sub->user_id = $user->id;
        $sub->name = $plan->plan_id;
        $sub->stripe_id = 'sub_test_' . Str::random(10);
        $sub->stripe_status = 'active';
        $sub->stripe_price = $plan->plan_id;
        $sub->quantity = 1;
        $sub->cancelled = 'no';
        $sub->ends_at = $expired ? now()->subDay() : now()->addMonth();
        $sub->save();

        $this->createdSubscriptionIds[] = $sub->id;
        return $sub;
    }

    protected function createPublishedSkill(bool $withZipFile = true): Skill
    {
        $unique = Str::random(8);
        $zipPath = 'private/skills_zips/test_' . strtolower($unique) . '.zip';

        if ($withZipFile) {
            Storage::disk('local')->put($zipPath, 'PK-DUMMY-ZIP-CONTENT');
            $this->createdZipPaths[] = $zipPath;
        }

        $skill = new Skill();
        $skill->title = 'Test Skill ' . $unique;
        $skill->slug = 'test-skill-' . strtolower($unique);
        $skill->category = 'image';
        $skill->short_description = 'Test short description';
        $skill->description = 'Test full description';
        $skill->ai_platform = 'Gemini';
        $skill->cover_image = 'default.jpg';
        $skill->zip_file_path = $zipPath;
        $skill->zip_file_name = 'test-skill-' . strtolower($unique) . '.zip';
        $skill->file_size = 20;
        $skill->version = '1.0.0';
        $skill->status = 'published';
        $skill->save();

        $this->createdSkillIds[] = $skill->id;
        return $skill;
    }

    protected function setDailySkillLimit(int $limit): void
    {
        $settings = AdminSettings::first();
        $settings->daily_limit_skills = $limit;
        $settings->save();
    }

    public function test_admin_can_configure_and_validate_daily_limit_skills(): void
    {
        $admin = User::where('role', '1')->first() ?? User::where('permissions', 'full_access')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        // Guest cannot access limits page
        $this->get('panel/admin/settings/limits')->assertRedirect('login');

        // Verify the limits blade view contains the daily_limit_skills input
        $limitsViewHtml = file_get_contents(resource_path('views/admin/limits.blade.php'));
        $this->assertStringContainsString('name="daily_limit_skills"', $limitsViewHtml);

        $settings = AdminSettings::first();
        $basePayload = [
            'result_request' => $settings->result_request,
            'limit_upload_user' => $settings->limit_upload_user,
            'daily_limit_downloads' => $settings->daily_limit_downloads,
            'daily_limit_prompts' => $settings->daily_limit_prompts,
            'title_length' => $settings->title_length,
            'message_length' => $settings->message_length,
            'comment_length' => $settings->comment_length,
            'file_size_allowed' => $settings->file_size_allowed,
            'auto_approve_images' => $settings->auto_approve_images,
            'downloads' => $settings->downloads,
            'tags_limit' => $settings->tags_limit,
            'description_length' => $settings->description_length,
            'min_width_height_image' => $settings->min_width_height_image,
            'file_size_allowed_vector' => $settings->file_size_allowed_vector,
        ];

        // Invalid negative value fails validation
        $this->actingAs($admin)
            ->post('panel/admin/settings/limits', array_merge($basePayload, ['daily_limit_skills' => -5]))
            ->assertSessionHasErrors('daily_limit_skills');

        // Valid value persists and updates cache
        $this->actingAs($admin)
            ->post('panel/admin/settings/limits', array_merge($basePayload, ['daily_limit_skills' => 3]))
            ->assertRedirect('panel/admin/settings/limits');

        $this->assertSame(3, (int) AdminSettings::getCached()->daily_limit_skills);
    }

    public function test_subscription_access_rules_are_preserved(): void
    {
        $this->setDailySkillLimit(2);
        $skill = $this->createPublishedSkill();

        // 1. User without subscription
        $userNoSub = $this->createTestUser();
        $this->actingAs($userNoSub)
            ->getJson(route('skills.download', $skill->slug))
            ->assertStatus(403)
            ->assertJsonPath('code', 'no_subscription');

        // 2. User with expired subscription
        $plan = $this->createSkillPlan(true);
        $userExpired = $this->createTestUser();
        $this->createSubscription($userExpired, $plan, true);

        $this->actingAs($userExpired)
            ->getJson(route('skills.download', $skill->slug))
            ->assertStatus(403);
    }

    public function test_daily_skill_limit_enforcement_deduplication_and_midnight_reset(): void
    {
        $this->setDailySkillLimit(2);

        $user = $this->createTestUser();
        $plan = $this->createSkillPlan(true);
        $this->createSubscription($user, $plan, false);

        $skill1 = $this->createPublishedSkill(true);
        $skill2 = $this->createPublishedSkill(true);
        $skill3 = $this->createPublishedSkill(true);
        $missingSkill = $this->createPublishedSkill(false);

        // 1. Missing ZIP returns 404 and does NOT consume allowance
        $accessCheck = app(\App\Services\EntitlementService::class)->checkSkillDownloadAccess($user, $missingSkill);
        $this->assertTrue($accessCheck['allowed'], 'Entitlement failed: ' . ($accessCheck['message'] ?? 'unknown'));

        $this->actingAs($user)
            ->get(route('skills.download', $missingSkill->slug))
            ->assertStatus(404);
        $this->assertSame(0, SkillDownload::where('user_id', $user->id)->count());

        // 2. Download skill 1 -> succeeds and counts as 1
        $this->actingAs($user)
            ->get(route('skills.download', $skill1->slug))
            ->assertStatus(200);
        $this->assertSame(1, SkillDownload::where('user_id', $user->id)->count());

        // 3. Rapid duplicate request for skill 1 within 10s -> succeeds without consuming 2nd slot
        $this->actingAs($user)
            ->get(route('skills.download', $skill1->slug))
            ->assertStatus(200);
        $this->assertSame(1, SkillDownload::where('user_id', $user->id)->count());

        // 4. Download skill 2 -> succeeds and counts as 2 (limit reached)
        $this->actingAs($user)
            ->get(route('skills.download', $skill2->slug))
            ->assertStatus(200);
        $this->assertSame(2, SkillDownload::where('user_id', $user->id)->count());

        // 5. Preflight AJAX check for skill 3 -> 429 JSON
        $this->actingAs($user)
            ->getJson(route('skills.download', $skill3->slug) . '?preflight=1')
            ->assertStatus(429)
            ->assertJsonPath('code', 'daily_skill_limit_reached');

        // 6. Direct URL hit for skill 3 -> blocked and redirected with SweetAlert flash, count stays 2
        $this->actingAs($user)
            ->from(route('skills.show', $skill3->slug))
            ->get(route('skills.download', $skill3->slug))
            ->assertRedirect(route('skills.show', $skill3->slug))
            ->assertSessionHas('skill_daily_limit_reached');
        $this->assertSame(2, SkillDownload::where('user_id', $user->id)->count());

        // 7. Simulate next day (move previous downloads to yesterday in website timezone)
        $yesterday = Carbon::yesterday(config('app.timezone', 'UTC'))->addHours(12);
        SkillDownload::where('user_id', $user->id)->update(['downloaded_at' => $yesterday]);

        // 8. Skill 3 is now downloadable today
        $this->actingAs($user)
            ->get(route('skills.download', $skill3->slug))
            ->assertStatus(200);
        $this->assertSame(3, SkillDownload::where('user_id', $user->id)->count());
    }

    public function test_public_pages_do_not_disclose_daily_skill_limit(): void
    {
        $filesToCheck = [
            resource_path('views/default/pricing.blade.php'),
            resource_path('views/includes/compare-plans-matrix.blade.php'),
            resource_path('views/default/skills/index.blade.php'),
            resource_path('views/default/skills/show.blade.php'),
            resource_path('views/default/skills/partials/card.blade.php'),
            resource_path('views/default/skills/partials/quick_view_modal.blade.php'),
        ];

        foreach ($filesToCheck as $file) {
            $contents = file_get_contents($file);
            $this->assertStringNotContainsString('daily_limit_skills', $contents, "Public view {$file} must not reference daily_limit_skills");
        }
    }
}
