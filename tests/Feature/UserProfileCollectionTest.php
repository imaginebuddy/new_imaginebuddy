<?php

namespace Tests\Feature;

use App\Models\AdminSettings;
use App\Models\Countries;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserProfileCollectionTest extends TestCase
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
        ]);
    }

    protected function createTestUser(array $overrides = []): User
    {
        $country = Countries::first();
        $uniq = strtolower(Str::random(8));

        return User::create(array_merge([
            'username' => 'u_' . $uniq,
            'name' => '',
            'bio' => '',
            'countries_id' => $country ? $country->id : '',
            'password' => bcrypt('SecretPass123!'),
            'email' => "test_{$uniq}@example.com",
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
        ], $overrides));
    }

    public function test_guest_cannot_access_profile_completion_endpoints(): void
    {
        $this->get('/account/complete-profile')->assertRedirect('/login');
        $this->post('/account/complete-profile', [])->assertRedirect('/login');
        $this->post('/account/complete-profile/dismiss', [])->assertRedirect('/login');
    }

    public function test_existing_user_without_profile_can_login_without_blocking(): void
    {
        $user = $this->createTestUser(['name' => 'Existing User']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->fresh()->profile);
    }

    public function test_authenticated_user_can_view_complete_profile_page(): void
    {
        $user = $this->createTestUser();

        $response = $this->actingAs($user)->get('/account/complete-profile');

        $response->assertStatus(200);
        $response->assertSee('Personalize Your Experience');
        $response->assertSee('Profession / Job Role');
        $response->assertSee('Industry / Business Category');
        $response->assertSee('Primary Purpose of Using the Platform');
    }

    public function test_authenticated_user_can_save_profile_via_json_modal_and_prevents_mass_assignment(): void
    {
        $user = $this->createTestUser();
        $country = Countries::first();

        $response = $this->actingAs($user)->postJson('/account/complete-profile', [
            'full_name' => '<b>Aarav Mehta</b>',
            'phone' => '+91 98765-43210',
            'countries_id' => $country ? $country->id : null,
            'state' => 'Maharashtra',
            'city' => 'Mumbai',
            'company' => 'Mehta Studio',
            'website' => 'mehtastudio.example.com',
            'job_role' => 'Brand Owner / Founder',
            'industry' => 'Fashion & Apparel',
            'primary_purpose' => 'D2C Storefront & Product Pages',
            'team_size' => '2-10 people',
            'marketing_opt_in' => '1',
            // Attempted mass-assignment of protected fields
            'role' => 1,
            'status' => 'suspended',
            'balance' => 99999,
            'user_id' => 999999,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'completed' => true,
            ]);

        $user->refresh();
        $profile = $user->profile;

        $this->assertNotNull($profile);
        $this->assertSame('Aarav Mehta', $user->name);
        $this->assertSame('Maharashtra', $user->state);
        $this->assertSame('Mumbai', $user->city);
        $this->assertSame('Mehta Studio', $user->company);
        $this->assertSame('https://mehtastudio.example.com', $user->website);
        $this->assertSame(0, (int) $user->role);
        $this->assertSame('active', $user->status);
        $this->assertTrue((bool) $user->marketing_opt_in);
        $this->assertNotNull($user->marketing_opt_in_at);

        $this->assertSame($user->id, $profile->user_id);
        $this->assertSame('+91 98765-43210', $profile->phone);
        $this->assertSame('Brand Owner / Founder', $profile->job_role);
        $this->assertSame('Fashion & Apparel', $profile->industry);
        $this->assertSame('D2C Storefront & Product Pages', $profile->primary_purpose);
        $this->assertSame('2-10 people', $profile->team_size);
        $this->assertNotNull($profile->profile_completed_at);
        $this->assertSame(100, $profile->completion_percentage);
    }

    public function test_validation_rejects_invalid_phone_and_invalid_enum_values(): void
    {
        $user = $this->createTestUser();

        $response = $this->actingAs($user)->postJson('/account/complete-profile', [
            'phone' => 'invalid-abc',
            'job_role' => 'Hacker Role',
            'industry' => 'Invalid Industry',
            'primary_purpose' => 'Invalid Purpose',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['phone', 'job_role', 'industry', 'primary_purpose']);
    }

    public function test_user_can_dismiss_post_auth_modal(): void
    {
        $user = $this->createTestUser();

        $response = $this->actingAs($user)->postJson('/account/complete-profile/dismiss');

        $response->assertStatus(200)->assertJson(['success' => true]);

        $profile = UserProfile::where('user_id', $user->id)->first();
        $this->assertNotNull($profile);
        $this->assertNotNull($profile->prompt_dismissed_at);
    }

    public function test_existing_user_can_update_profile_and_marketing_opt_in_from_account_settings(): void
    {
        $country = Countries::first();
        $user = $this->createTestUser([
            'name' => 'Priya Nair',
            'marketing_opt_in' => 1,
        ]);

        $response = $this->actingAs($user)->post('/account', [
            'full_name' => 'Priya Nair',
            'username' => $user->username,
            'email' => $user->email,
            'countries_id' => $country ? $country->id : 1,
            'state' => 'Karnataka',
            'city' => 'Bengaluru',
            'company' => 'Nair Organics',
            'website' => 'https://nairorganics.example.com',
            'phone' => '+91 9988776655',
            'job_role' => 'Marketing Manager / Growth Marketer',
            'industry' => 'Beauty, Skincare & Cosmetics',
            'primary_purpose' => 'Paid Social & Meta/Google Ads',
            'team_size' => '11-50 people',
            'marketing_opt_in' => '0',
            'author_exclusive' => $user->author_exclusive ?? 'yes',
            'paypal_account' => '',
            'facebook' => '',
            'twitter' => '',
            'instagram' => '',
            'description' => 'Brand marketing lead',
        ]);

        $response->assertRedirect('account');
        $user->refresh();
        $profile = $user->profile;

        $this->assertNotNull($profile);
        $this->assertSame('Marketing Manager / Growth Marketer', $profile->job_role);
        $this->assertSame('Beauty, Skincare & Cosmetics', $profile->industry);
        $this->assertFalse((bool) $user->marketing_opt_in);
        $this->assertNotNull($user->marketing_unsubscribed_at);
    }

    public function test_registration_remains_low_friction_and_creates_user_without_profile_fields(): void
    {
        $settings = AdminSettings::first();
        if (!$settings || $settings->registration_active != '1') {
            $this->markTestSkipped('Registration is disabled in AdminSettings.');
        }

        $uniq = strtolower(Str::random(8));
        $email = "newuser_{$uniq}@gmail.com";

        $response = $this->post('/register', [
            'email' => $email,
            'password' => 'Password123!',
            'agree_gdpr' => '1',
            'marketing_opt_in' => '1',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'marketing_opt_in' => 1,
        ]);
        $response->assertSessionHasNoErrors();
    }
}
