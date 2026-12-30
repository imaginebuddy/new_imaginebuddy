<?php

namespace App\Services;

use App\Models\EmailSuppression;
use App\Models\NewsletterSubscribers;
use App\Models\User;
use Illuminate\Support\Collection;

class AudienceService
{
    /**
     * Get deliverable marketing recipients based on strict zero-cost deliverability rules:
     * - Only Google OAuth users with marketing_opt_in = 1
     * - Only confirmed NewsletterSubscribers with status = 'subscribed'
     * - Strictly excludes legacy unverified manual emails (oauth_provider IS NULL)
     * - Strictly excludes suppressed addresses (bounces, complaints, unsubscribes)
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getDeliverableMarketingAudience(): Collection
    {
        $suppressedEmails = EmailSuppression::pluck('email')
            ->map(fn($e) => strtolower(trim($e)))
            ->flip();

        $recipients = collect();

        // 1. Verified Google OAuth users
        $googleUsers = User::where('status', 'active')
            ->where('marketing_opt_in', 1)
            ->where('oauth_provider', 'google')
            ->where('is_disposable_email', 0)
            ->whereNull('marketing_unsubscribed_at')
            ->select('id', 'name', 'username', 'email', 'token')
            ->get();

        foreach ($googleUsers as $user) {
            $email = strtolower(trim($user->email));
            if (!empty($email) && !isset($suppressedEmails[$email])) {
                $recipients->put($email, (object) [
                    'email' => $email,
                    'name' => $user->name ?: $user->username,
                    'user_id' => $user->id,
                    'unsubscribe_token' => $user->token ?: base64_encode($email),
                    'source' => 'google_user',
                ]);
            }
        }

        // 2. Confirmed newsletter subscribers (Double Opt-In)
        $subscribers = NewsletterSubscribers::where('status', 'subscribed')
            ->whereNotNull('confirmed_at')
            ->whereNull('unsubscribed_at')
            ->select('id', 'email', 'verification_token')
            ->get();

        foreach ($subscribers as $sub) {
            $email = strtolower(trim($sub->email));
            if (!empty($email) && !isset($suppressedEmails[$email])) {
                if (!$recipients->has($email)) {
                    $recipients->put($email, (object) [
                        'email' => $email,
                        'name' => 'Creator',
                        'user_id' => null,
                        'unsubscribe_token' => $sub->verification_token,
                        'source' => 'newsletter_subscriber',
                    ]);
                }
            }
        }

        return $recipients->values();
    }

    /**
     * Base query for deliverable Google OAuth opted-in users.
     */
    private static function baseGoogleUsersQuery()
    {
        return User::where('status', 'active')
            ->where('marketing_opt_in', 1)
            ->where('oauth_provider', 'google')
            ->where('is_disposable_email', 0)
            ->whereNull('marketing_unsubscribed_at');
    }

    /**
     * Base query for confirmed double opt-in newsletter subscribers.
     */
    private static function baseNewsletterQuery()
    {
        return NewsletterSubscribers::where('status', 'subscribed')
            ->whereNotNull('confirmed_at')
            ->whereNull('unsubscribed_at');
    }

    /**
     * Fast SQL-backed recipient count for a segment without hydrating full collections.
     */
    public static function getSegmentCount(string $segment = 'all_verified'): int
    {
        $suppressed = EmailSuppression::pluck('email')
            ->map(fn($e) => strtolower(trim($e)))
            ->flip();

        if ($segment === 'test_list') {
            $adminEmail = strtolower(trim((string) (auth()->user()->email ?? config('mail.from.address'))));
            return $adminEmail !== '' ? 1 : 0;
        }

        $emails = collect();

        if (in_array($segment, ['all_verified', 'google_users'], true)) {
            $emails = $emails->merge(self::baseGoogleUsersQuery()->pluck('email'));
        } elseif ($segment === 'paying_subscribers') {
            $emails = $emails->merge(
                self::baseGoogleUsersQuery()
                    ->whereHas('mySubscription', fn($q) => $q->where('status', 'active'))
                    ->pluck('email')
            );
        } elseif ($segment === 'free_users') {
            $emails = $emails->merge(
                self::baseGoogleUsersQuery()
                    ->whereDoesntHave('mySubscription', fn($q) => $q->where('status', 'active'))
                    ->pluck('email')
            );
        } elseif ($segment === 'churned_subscribers') {
            $emails = $emails->merge(
                self::baseGoogleUsersQuery()
                    ->whereHas('mySubscription')
                    ->whereDoesntHave('mySubscription', fn($q) => $q->where('status', 'active'))
                    ->pluck('email')
            );
        } elseif ($segment === 'inactive_30d') {
            $emails = $emails->merge(
                self::baseGoogleUsersQuery()
                    ->where('date', '<', now()->subDays(30))
                    ->pluck('email')
            );
        } elseif ($segment === 'recent_signups_7d') {
            $emails = $emails->merge(
                self::baseGoogleUsersQuery()
                    ->where('date', '>=', now()->subDays(7))
                    ->pluck('email')
            );
        }

        if (in_array($segment, ['all_verified', 'newsletter_subscribers'], true)) {
            $emails = $emails->merge(self::baseNewsletterQuery()->pluck('email'));
        }

        return $emails
            ->map(fn($e) => strtolower(trim((string) $e)))
            ->filter(fn($e) => $e !== '' && !isset($suppressed[$e]))
            ->unique()
            ->count();
    }

    /**
     * Get audience filtered by specific segment key.
     */
    public static function getSegmentAudience(string $segment = 'all_verified'): Collection
    {
        $suppressedEmails = EmailSuppression::pluck('email')
            ->map(fn($e) => strtolower(trim($e)))
            ->flip();

        $recipients = collect();

        $appendUsers = function ($users, string $sourceLabel) use (&$recipients, $suppressedEmails) {
            foreach ($users as $user) {
                $email = strtolower(trim($user->email));
                if (!empty($email) && !isset($suppressedEmails[$email]) && !$recipients->has($email)) {
                    $recipients->put($email, (object) [
                        'email' => $email,
                        'name' => $user->name ?: $user->username,
                        'user_id' => $user->id,
                        'unsubscribe_token' => $user->token ?: base64_encode($email),
                        'source' => $sourceLabel,
                        'joined_at' => $user->date,
                    ]);
                }
            }
        };

        $userColumns = ['id', 'name', 'username', 'email', 'token', 'date'];

        if (in_array($segment, ['all_verified', 'google_users'], true)) {
            $appendUsers(self::baseGoogleUsersQuery()->select($userColumns)->get(), 'Google User');
        } elseif ($segment === 'paying_subscribers') {
            $appendUsers(
                self::baseGoogleUsersQuery()
                    ->whereHas('mySubscription', fn($q) => $q->where('status', 'active'))
                    ->select($userColumns)
                    ->get(),
                'Active Subscriber'
            );
        } elseif ($segment === 'free_users') {
            $appendUsers(
                self::baseGoogleUsersQuery()
                    ->whereDoesntHave('mySubscription', fn($q) => $q->where('status', 'active'))
                    ->select($userColumns)
                    ->get(),
                'Free User'
            );
        } elseif ($segment === 'churned_subscribers') {
            $appendUsers(
                self::baseGoogleUsersQuery()
                    ->whereHas('mySubscription')
                    ->whereDoesntHave('mySubscription', fn($q) => $q->where('status', 'active'))
                    ->select($userColumns)
                    ->get(),
                'Churned Subscriber'
            );
        } elseif ($segment === 'inactive_30d') {
            $appendUsers(
                self::baseGoogleUsersQuery()
                    ->where('date', '<', now()->subDays(30))
                    ->select($userColumns)
                    ->get(),
                'Inactive 30+ Days'
            );
        } elseif ($segment === 'recent_signups_7d') {
            $appendUsers(
                self::baseGoogleUsersQuery()
                    ->where('date', '>=', now()->subDays(7))
                    ->select($userColumns)
                    ->get(),
                'New Signup (7d)'
            );
        }

        // Newsletter subscribers segment
        if (in_array($segment, ['all_verified', 'newsletter_subscribers'], true)) {
            $subscribers = self::baseNewsletterQuery()
                ->select('id', 'email', 'verification_token', 'confirmed_at')
                ->get();

            foreach ($subscribers as $sub) {
                $email = strtolower(trim($sub->email));
                if (!empty($email) && !isset($suppressedEmails[$email]) && !$recipients->has($email)) {
                    $recipients->put($email, (object) [
                        'email' => $email,
                        'name' => 'Creator',
                        'user_id' => null,
                        'unsubscribe_token' => $sub->verification_token,
                        'source' => 'Newsletter Subscriber',
                        'joined_at' => $sub->confirmed_at ? $sub->confirmed_at->format('Y-m-d') : null,
                    ]);
                }
            }
        }

        // Test list segment
        if ($segment === 'test_list') {
            $adminEmail = auth()->user()->email ?? config('mail.from.address');
            $recipients->put(strtolower($adminEmail), (object) [
                'email' => strtolower($adminEmail),
                'name' => 'Admin Preview',
                'user_id' => auth()->id(),
                'unsubscribe_token' => base64_encode($adminEmail),
                'source' => 'Admin Test',
                'joined_at' => now()->format('Y-m-d'),
            ]);
        }

        return $recipients->values();
    }

    /**
     * Get inactive Google OAuth users for re-engagement:
     * - Active account with Google OAuth
     * - marketing_opt_in = 1
     * - No login/activity for 30+ days
     * - Not suppressed
     */
    public static function getReengagementAudience(int $inactiveDays = 30): Collection
    {
        $suppressedEmails = EmailSuppression::pluck('email')
            ->map(fn($e) => strtolower(trim($e)))
            ->flip();

        $cutoff = now()->subDays($inactiveDays);

        $users = User::where('status', 'active')
            ->where('marketing_opt_in', 1)
            ->where('oauth_provider', 'google')
            ->whereNull('marketing_unsubscribed_at')
            ->where('date', '<', $cutoff)
            ->select('id', 'name', 'username', 'email', 'token', 'date')
            ->get();

        $recipients = collect();

        foreach ($users as $user) {
            $email = strtolower(trim($user->email));
            if (!empty($email) && !isset($suppressedEmails[$email])) {
                $recipients->put($email, (object) [
                    'email' => $email,
                    'name' => $user->name ?: $user->username,
                    'user_id' => $user->id,
                    'unsubscribe_token' => $user->token ?: base64_encode($email),
                    'created_date' => $user->date,
                ]);
            }
        }

        return $recipients->values();
    }
}
