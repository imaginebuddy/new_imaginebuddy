<?php

namespace App\Services;

use App\Models\User;
use App\Models\Skill;
use Carbon\Carbon;

class EntitlementService
{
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
