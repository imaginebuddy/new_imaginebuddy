<?php

namespace App\Services;

use App\Models\AdminSettings;
use App\Models\Skill;
use App\Models\SkillDownload;
use App\Models\User;
use Carbon\Carbon;

class EntitlementService
{
    /**
     * Check whether the user has an admin/staff override for skill downloads.
     */
    public function hasSkillAdminOverride(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('skills') || $user->hasPermission('full_access');
    }

    /**
     * Get the configured daily skill download limit (0 = unlimited).
     */
    public function getDailySkillDownloadLimit(): int
    {
        $settings = AdminSettings::getCached();
        if (!$settings || !isset($settings->daily_limit_skills)) {
            return 5;
        }

        return max(0, (int) $settings->daily_limit_skills);
    }

    /**
     * Get the start and end bounds of the current calendar day in the website's timezone.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function getTodayBounds(): array
    {
        $tz = config('app.timezone', 'UTC');
        $startOfDay = Carbon::today($tz);
        $endOfDay = $startOfDay->copy()->addDay();

        return [$startOfDay, $endOfDay];
    }

    /**
     * Count how many skill downloads a user has performed today (website timezone).
     */
    public function getDailySkillDownloadsCount(User $user): int
    {
        [$startOfDay, $endOfDay] = $this->getTodayBounds();

        return SkillDownload::where('user_id', $user->id)
            ->where('downloaded_at', '>=', $startOfDay)
            ->where('downloaded_at', '<', $endOfDay)
            ->count();
    }

    /**
     * Check whether the user has reached today's skill download limit.
     */
    public function isDailySkillLimitReached(User $user): bool
    {
        if ($this->hasSkillAdminOverride($user)) {
            return false;
        }

        $limit = $this->getDailySkillDownloadLimit();
        if ($limit <= 0) {
            return false;
        }

        return $this->getDailySkillDownloadsCount($user) >= $limit;
    }

    /**
     * Check whether a user is entitled to download a skill ZIP pack
     *
     * @param User|null $user
     * @param Skill $skill
     * @return array [allowed => bool, code => string, message => string]
     */
    public function checkSkillDownloadAccess(?User $user, Skill $skill): array
    {
        // 1. Guest visitor
        if (!$user) {
            return [
                'allowed' => false,
                'code' => 'auth_required',
                'message' => 'Please log in to your account or subscribe to download AI Skill packs.',
            ];
        }

        // 2. Superadmin or Skills Administrator override
        if ($user->isSuperAdmin() || $user->hasPermission('skills') || $user->hasPermission('full_access')) {
            return [
                'allowed' => true,
                'code' => 'admin_granted',
                'message' => 'Full administrative access granted.',
            ];
        }

        // 3. User must have an active subscription
        $subscription = $user->getSubscription();

        if (!$subscription) {
            return [
                'allowed' => false,
                'code' => 'no_subscription',
                'message' => 'An active subscription with AI Skills Access is required to download this pack.',
            ];
        }

        // 4. Verify subscription expiration
        if ($subscription->ends_at && Carbon::parse($subscription->ends_at)->isPast()) {
            return [
                'allowed' => false,
                'code' => 'subscription_expired',
                'message' => 'Your subscription has expired. Please renew your plan to continue downloading skills.',
            ];
        }

        // 5. Verify payment/stripe status
        if ($subscription->stripe_status && !in_array($subscription->stripe_status, ['active', 'trialing'])) {
            return [
                'allowed' => false,
                'code' => 'subscription_inactive',
                'message' => 'Your subscription is currently inactive or payment is pending.',
            ];
        }

        // 6. Check specific entitlement: skills_download_access
        $plan = $subscription->plan;
        if (!$plan || !$plan->skills_download_access) {
            return [
                'allowed' => false,
                'code' => 'upgrade_required',
                'message' => 'Your current plan (' . ($plan->name ?? 'Pro Plan') . ') includes photography prompts only. Upgrade to "Pro Photography + AI Skills Access" to download skill packs.',
            ];
        }

        // 7. Entitlement verified!
        return [
            'allowed' => true,
            'code' => 'access_granted',
            'message' => 'Download access verified.',
        ];
    }
}
