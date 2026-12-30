<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\DB;

class UserProfileService
{
    public static function getJobRoles(): array
    {
        return [
            'E-commerce Seller',
            'Brand Owner / Founder',
            'D2C / Retail Business Owner',
            'Creative Director / Art Director',
            'Graphic Designer / Visual Designer',
            'Marketing Manager / Growth Marketer',
            'Social Media Manager',
            'Performance / Paid Ads Specialist',
            'Product Photographer / Studio',
            'Agency Owner / Account Manager',
            'Freelancer / Consultant',
            'Content Creator / Influencer',
            'AI Prompt Engineer / Creator',
            'Video Editor / Motion Designer',
            'Student / Educator',
            'Developer / Product Manager',
            'Other',
        ];
    }

    public static function getIndustries(): array
    {
        return [
            'Fashion & Apparel',
            'Footwear & Accessories',
            'Beauty, Skincare & Cosmetics',
            'Jewelry & Watches',
            'Food & Beverage',
            'Health, Wellness & Supplements',
            'Electronics & Gadgets',
            'Home, Furniture & Decor',
            'Kitchen & Dining',
            'Baby, Kids & Toys',
            'Sports, Fitness & Outdoors',
            'Pet Supplies',
            'Automotive & Accessories',
            'Luxury & Lifestyle',
            'Print on Demand / Merch',
            'Agency / Creative Services',
            'Photography / Production Studio',
            'SaaS / Tech / Digital Products',
            'Other',
        ];
    }

    public static function getPrimaryPurposes(): array
    {
        return [
            'Amazon & Marketplace Listings',
            'D2C Storefront & Product Pages',
            'Paid Social & Meta/Google Ads',
            'Social Media & Content Creation',
            'AI Model & Lifestyle Photoshoots',
            'Client Campaigns & Agency Work',
            'Brand Identity & Packaging Visuals',
            'Email Marketing & Lookbooks',
            'Catalog & Seasonal Launches',
            'Exploring AI Photography Prompts',
            'Learning & Skill Building',
            'Other',
        ];
    }

    public static function getTeamSizes(): array
    {
        return [
            'Solo / Individual',
            '2-10 people',
            '11-50 people',
            '50+ people',
        ];
    }

    /**
     * Update user's core profile fields (on users) and segmentation fields (on user_profiles).
     */
    public function updateProfile(User $user, array $validated, ?string $clientIp = null): UserProfile
    {
        return DB::transaction(function () use ($user, $validated, $clientIp) {
            if (array_key_exists('full_name', $validated) && $validated['full_name'] !== null && $validated['full_name'] !== '') {
                $user->name = $this->cleanText($validated['full_name'], 100);
            }

            if (array_key_exists('countries_id', $validated) && !empty($validated['countries_id'])) {
                $user->countries_id = (int) $validated['countries_id'];
            }

            if (array_key_exists('state', $validated)) {
                $user->state = $this->cleanNullableText($validated['state'], 100);
            }

            if (array_key_exists('city', $validated)) {
                $user->city = $this->cleanNullableText($validated['city'], 100);
            }

            if (array_key_exists('company', $validated)) {
                $user->company = $this->cleanNullableText($validated['company'], 150);
            }

            if (array_key_exists('website', $validated)) {
                $website = trim((string) ($validated['website'] ?? ''));
                $user->website = $website !== '' ? strtolower($website) : '';
            }

            if (array_key_exists('marketing_opt_in', $validated)) {
                $optIn = (bool) $validated['marketing_opt_in'];
                if ($optIn && !$user->marketing_opt_in) {
                    $user->marketing_opt_in = 1;
                    $user->marketing_opt_in_at = now();
                    $user->marketing_opt_in_ip = $clientIp;
                    $user->marketing_unsubscribed_at = null;
                } elseif (!$optIn && $user->marketing_opt_in) {
                    $user->marketing_opt_in = 0;
                    $user->marketing_unsubscribed_at = now();
                }
            }

            $user->save();

            $profile = UserProfile::firstOrNew(['user_id' => $user->id]);
            if (!$profile->exists) {
                $profile->user_id = $user->id;
            }

            if (array_key_exists('phone', $validated)) {
                $profile->phone = $this->cleanNullableText($validated['phone'], 30);
            }

            if (array_key_exists('job_role', $validated)) {
                $profile->job_role = $this->cleanNullableText($validated['job_role'], 100);
            }

            if (array_key_exists('industry', $validated)) {
                $profile->industry = $this->cleanNullableText($validated['industry'], 100);
            }

            if (array_key_exists('primary_purpose', $validated)) {
                $profile->primary_purpose = $this->cleanNullableText($validated['primary_purpose'], 100);
            }

            if (array_key_exists('team_size', $validated)) {
                $profile->team_size = $this->cleanNullableText($validated['team_size'], 50);
            }

            $profile->completion_percentage = $this->calculateCompletionPercentage($user, $profile);

            // Mark completed once the user has provided at least core segmentation intent
            if ($this->hasMinimumCompletion($user, $profile) && $profile->profile_completed_at === null) {
                $profile->profile_completed_at = now();
            }

            $profile->save();

            return $profile;
        });
    }

    /**
     * Dismiss the post-auth profile completion nudge without blocking the user.
     */
    public function dismissPrompt(User $user): UserProfile
    {
        $profile = UserProfile::firstOrNew(['user_id' => $user->id]);
        if (!$profile->exists) {
            $profile->user_id = $user->id;
            $profile->completion_percentage = $this->calculateCompletionPercentage($user, $profile);
        }
        $profile->prompt_dismissed_at = now();
        $profile->save();

        return $profile;
    }

    /**
     * Determine whether the post-auth modal should be shown for the current user.
     * Uses session caching to avoid repeated DB queries on every page load.
     */
    public function shouldShowPostAuthModal(?User $user): bool
    {
        if (!$user || $user->status !== 'active') {
            return false;
        }

        $sessionKey = 'profile_prompt_resolved_' . $user->id;
        if (session($sessionKey) === true) {
            return false;
        }

        $profile = $user->profile;
        if ($profile && ($profile->profile_completed_at !== null || $profile->prompt_dismissed_at !== null)) {
            session()->put($sessionKey, true);
            return false;
        }

        return true;
    }

    /**
     * Calculate profile completion percentage (0-100).
     */
    public function calculateCompletionPercentage(User $user, ?UserProfile $profile = null): int
    {
        $profile = $profile ?? $user->profile;

        $checks = [
            !empty(trim((string) $user->name)),
            !empty($user->countries_id),
            !empty(trim((string) $user->state)),
            !empty(trim((string) $user->city)),
            !empty(trim((string) $user->company)),
            !empty(trim((string) $user->website)),
            !empty(trim((string) ($profile?->phone ?? ''))),
            !empty(trim((string) ($profile?->job_role ?? ''))),
            !empty(trim((string) ($profile?->industry ?? ''))),
            !empty(trim((string) ($profile?->primary_purpose ?? ''))),
        ];

        $filled = count(array_filter($checks));

        return (int) round(($filled / count($checks)) * 100);
    }

    protected function hasMinimumCompletion(User $user, UserProfile $profile): bool
    {
        return !empty($profile->job_role)
            || !empty($profile->industry)
            || !empty($profile->primary_purpose);
    }

    protected function cleanText(?string $value, int $maxLength): string
    {
        $cleaned = trim(strip_tags((string) $value));
        return mb_substr($cleaned, 0, $maxLength);
    }

    protected function cleanNullableText(?string $value, int $maxLength): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = trim(strip_tags($value));
        if ($cleaned === '') {
            return null;
        }

        return mb_substr($cleaned, 0, $maxLength);
    }
}
