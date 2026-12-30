<?php

namespace App\Services;

use App\Http\Controllers\AdminEmailMarketingController;
use App\Jobs\SendCampaignBatchJob;
use App\Models\AdminSettings;
use App\Models\CampaignRecipient;
use App\Models\EmailCampaign;
use App\Models\EmailSuppression;
use App\Models\Skill;
use App\Models\WeeklyDigestHistory;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class WeeklySkillsDigestService
{
    /**
     * Compute the previous week's reporting period: Monday 00:00:00 IST through Sunday 23:59:59 IST.
     */
    public static function getWeeklyDateRange(?Carbon $referenceDate = null): array
    {
        $timezone = config('app.schedule_timezone', config('app.timezone', 'Asia/Kolkata'));
        $now = $referenceDate ? $referenceDate->copy()->timezone($timezone) : Carbon::now($timezone);

        // Most recently completed Sunday 23:59:59 (if today is Sunday, use previous Sunday)
        $end = $now->copy()->previous(Carbon::SUNDAY)->endOfDay();

        // Monday starting 6 days before that Sunday (7-day Mon-Sun window)
        $start = $end->copy()->subDays(6)->startOfDay();

        $periodKey = 'skills_' . $start->format('Y-m-d') . '_to_' . $end->format('Y-m-d');
        $label = $start->format('M d') . ' - ' . $end->format('M d, Y');

        return [
            'start' => $start,
            'end' => $end,
            'period_key' => $periodKey,
            'label' => $label,
        ];
    }

    /**
     * Query newly published, publicly accessible Skills within the previous Mon-Sun period,
     * or all published unsent Skills when $start/$end are omitted.
     * Excludes drafts, unpublished, soft-deleted, and previously dispatched Skills.
     */
    public static function getEligibleSkills(?Carbon $start = null, ?Carbon $end = null, bool $excludePastDigests = true): Collection
    {
        $query = Skill::published()
            ->whereNotNull('slug')
            ->where('slug', '!=', '');

        if ($start && $end) {
            $query->whereBetween('created_at', [$start, $end]);
        }

        if ($excludePastDigests) {
            $pastIds = WeeklyDigestHistory::where('digest_type', 'skills')
                ->where('status', 'dispatched')
                ->whereNotNull('photoshoot_ids')
                ->pluck('photoshoot_ids')
                ->flatten()
                ->filter()
                ->unique()
                ->toArray();

            if (!empty($pastIds)) {
                $query->whereNotIn('id', $pastIds);
            }
        }

        return $query->with(['categoryRel', 'media'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique('id');
    }

    /**
     * Render the inner HTML body of the Weekly Skills Digest.
     */
    public static function renderDigestBody(Collection $skills, array $dateRange): string
    {
        $headline = $skills->count() === 1
            ? 'New AI Skill Added This Week'
            : 'New AI Skills Added This Week (' . $skills->count() . ' Skills)';

        return view('emails.components.weekly-skills-digest-body', [
            'skills' => $skills,
            'periodLabel' => $dateRange['label'],
            'headline' => $headline,
        ])->render();
    }

    /**
     * Execute the Weekly Drops Skills dispatch with controlled batching.
     */
    public static function run(
        bool $dryRun = false,
        bool $force = false,
        int $batchSize = 25,
        int $batchDelaySeconds = 15,
        ?Carbon $referenceDate = null,
        bool $allUnsent = false
    ): array {
        // 1. Emergency Kill-Switch Guard
        if (AdminSettings::isBulkEmailKillSwitchActive()) {
            Log::warning('Weekly skills digest skipped: Emergency bulk email kill-switch is active.');
            return [
                'success' => false,
                'status' => 'kill_switch_engaged',
                'message' => 'Emergency bulk email kill-switch is currently active. Dispatch halted.',
            ];
        }

        // 2. Date Range
        if ($allUnsent) {
            $timezone = config('app.schedule_timezone', config('app.timezone', 'Asia/Kolkata'));
            $now = Carbon::now($timezone);
            $range = [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'period_key' => 'skills_all_unsent_' . $now->format('Y-m-d'),
                'label' => 'All Unsent Published Skills (' . $now->format('M d, Y') . ')',
            ];
        } else {
            $range = self::getWeeklyDateRange($referenceDate);
        }

        // 3. Idempotency Check (prevent duplicate sends or repeated catch-up runs)
        $alreadyHandled = WeeklyDigestHistory::where('period_key', $range['period_key'])
            ->whereIn('status', ['dispatched', 'sending', 'skipped_no_skills', 'skipped_no_photoshoots'])
            ->exists();

        if ($alreadyHandled && !$force) {
            Log::info("Weekly skills digest skipped (already handled for {$range['period_key']}).");
            return [
                'success' => false,
                'status' => 'already_dispatched',
                'period_key' => $range['period_key'],
                'period_label' => $range['label'],
                'message' => "Weekly skills digest for {$range['label']} has already been processed. Use --force to override.",
            ];
        }

        // 4. Skill Selection
        $skills = $allUnsent
            ? self::getEligibleSkills(null, null, !$force)
            : self::getEligibleSkills($range['start'], $range['end'], !$force);

        if ($skills->isEmpty()) {
            Log::info("Weekly skills digest skipped: No newly published skills found between {$range['label']} ({$range['period_key']}).");
            if (!$dryRun) {
                WeeklyDigestHistory::updateOrCreate(
                    ['period_key' => $range['period_key']],
                    [
                        'digest_type' => 'skills',
                        'period_start' => $range['start'],
                        'period_end' => $range['end'],
                        'photoshoots_count' => 0,
                        'photoshoot_ids' => [],
                        'recipients_count' => 0,
                        'status' => 'skipped_no_skills',
                    ]
                );
            }

            return [
                'success' => true,
                'status' => 'skipped_no_skills',
                'period_key' => $range['period_key'],
                'period_label' => $range['label'],
                'skills_count' => 0,
                'skill_titles' => [],
                'recipients_count' => 0,
                'batch_size' => $batchSize,
                'batch_delay_seconds' => $batchDelaySeconds,
                'total_batches' => 0,
                'estimated_duration_seconds' => 0,
                'message' => "No newly published skills found between {$range['label']}. Digest skipped gracefully.",
            ];
        }

        // 5. Audience Resolution (verified opted-in + suppression guard)
        $rawAudience = AudienceService::getDeliverableMarketingAudience();
        $suppressed = EmailSuppression::where('channel_scope', 'all')
            ->orWhere('channel_scope', 'marketing_only')
            ->pluck('email')
            ->map(fn($e) => strtolower(trim($e)))
            ->flip();

        $audience = $rawAudience->filter(function ($recipient) use ($suppressed) {
            $email = strtolower(trim($recipient->email));
            return !empty($email) && !isset($suppressed[$email]);
        });

        $totalRecipients = $audience->count();
        $totalSkills = $skills->count();
        $totalBatches = (int) ceil($totalRecipients / max(1, $batchSize));
        $estimatedDurationSeconds = max(0, ($totalBatches - 1) * $batchDelaySeconds);

        if ($dryRun) {
            return [
                'success' => true,
                'status' => 'dry_run_simulation',
                'period_key' => $range['period_key'],
                'period_label' => $range['label'],
                'skills_count' => $totalSkills,
                'skill_titles' => $skills->pluck('title')->toArray(),
                'recipients_count' => $totalRecipients,
                'batch_size' => $batchSize,
                'batch_delay_seconds' => $batchDelaySeconds,
                'total_batches' => $totalBatches,
                'estimated_duration_seconds' => $estimatedDurationSeconds,
                'message' => "DRY RUN: {$totalSkills} skills would be sent to {$totalRecipients} subscribers across {$totalBatches} batches.",
            ];
        }

        if ($totalRecipients === 0) {
            return [
                'success' => false,
                'status' => 'no_eligible_recipients',
                'message' => 'No eligible deliverable subscribers found for marketing channel.',
            ];
        }

        // 6. Generate Dynamic Subject Line
        $firstTitle = $skills->first()->title;
        if ($totalSkills === 1) {
            $subject = "⚡ New AI Skill: {$firstTitle}";
        } else {
            $remaining = $totalSkills - 1;
            $subject = "⚡ {$totalSkills} New AI Skills: {$firstTitle} + {$remaining} More";
        }

        // 7. Render Inner Content
        $contentHtml = self::renderDigestBody($skills, $range);

        // 8. Clean up any incomplete orphaned campaign for this weekly skills drop if retrying
        EmailCampaign::where('name', "Weekly Skills Drop: {$range['label']}")
            ->whereIn('status', ['sending', 'stopped', 'cancelled', 'draft'])
            ->whereDoesntHave('recipients')
            ->delete();

        try {
            // Create EmailCampaign Record
            $campaign = EmailCampaign::create([
                'name' => "Weekly Skills Drop: {$range['label']}",
                'subject' => $subject,
                'preview_text' => "Explore this past week's newly published AI Skills ready to download and use.",
                'target_segment' => 'all_verified',
                'template_preset' => 'weekly_skills_drop',
                'content' => $contentHtml,
                'status' => 'sending',
                'recipients_count' => $totalRecipients,
                'track_opens' => 1,
                'track_clicks' => 1,
                'scheduled_at' => now(),
                'sent_at' => now(),
                'created_by' => auth()->id() ?? null,
            ]);

            // 9. Bulk Seed CampaignRecipients
            $recipientRows = [];
            $nowTimestamp = now();

            foreach ($audience as $user) {
                $recipientRows[] = [
                    'campaign_id' => $campaign->id,
                    'recipient_email' => strtolower(trim($user->email)),
                    'recipient_name' => $user->name ?: ($user->username ?: 'Creator'),
                    'tracking_token' => EmailTrackingService::generateToken(),
                    'status' => 'queued',
                    'created_at' => $nowTimestamp,
                    'updated_at' => $nowTimestamp,
                ];
            }

            foreach (array_chunk($recipientRows, 300) as $chunkRows) {
                CampaignRecipient::insert($chunkRows);
            }

            // 10. Sequential Batched Job Dispatching
            $recipientIds = CampaignRecipient::where('campaign_id', $campaign->id)
                ->where('status', 'queued')
                ->pluck('id')
                ->toArray();

            $chunks = array_chunk($recipientIds, max(5, $batchSize));
            $currentDelay = 0;

            foreach ($chunks as $batchIds) {
                SendCampaignBatchJob::dispatch($campaign->id, $batchIds)
                    ->delay(now()->addSeconds($currentDelay));

                $currentDelay += $batchDelaySeconds;
            }

            // 11. Record WeeklyDigestHistory as 'sending' until batches finish
            WeeklyDigestHistory::updateOrCreate(
                ['period_key' => $range['period_key']],
                [
                    'campaign_id' => $campaign->id,
                    'digest_type' => 'skills',
                    'period_start' => $range['start'],
                    'period_end' => $range['end'],
                    'photoshoots_count' => $totalSkills,
                    'photoshoot_ids' => $skills->pluck('id')->toArray(),
                    'recipients_count' => $totalRecipients,
                    'status' => 'sending',
                ]
            );

            AdminEmailMarketingController::spawnQueueWorker();

            Log::info("Weekly Skills Digest queued for dispatch.", [
                'campaign_id' => $campaign->id,
                'period_key' => $range['period_key'],
                'skills' => $totalSkills,
                'recipients' => $totalRecipients,
                'batches' => $totalBatches,
            ]);

            return [
                'success' => true,
                'status' => 'dispatched',
                'campaign_id' => $campaign->id,
                'period_key' => $range['period_key'],
                'skills_count' => $totalSkills,
                'recipients_count' => $totalRecipients,
                'batches_count' => $totalBatches,
                'duration_seconds' => $currentDelay,
                'message' => "Successfully launched Weekly Skills Digest campaign #{$campaign->id} ({$totalSkills} skills) to {$totalRecipients} subscribers in {$totalBatches} controlled batches.",
            ];
        } catch (\Throwable $e) {
            Log::error("Weekly Skills Digest execution stopped due to error: " . $e->getMessage(), [
                'exception' => $e,
                'period_key' => $range['period_key'] ?? null,
            ]);

            if (isset($campaign) && $campaign) {
                $campaign->update(['status' => 'cancelled']);
            }

            WeeklyDigestHistory::updateOrCreate(
                ['period_key' => $range['period_key']],
                [
                    'campaign_id' => isset($campaign) ? $campaign->id : null,
                    'digest_type' => 'skills',
                    'period_start' => $range['start'],
                    'period_end' => $range['end'],
                    'photoshoots_count' => $totalSkills,
                    'photoshoot_ids' => $skills->pluck('id')->toArray(),
                    'recipients_count' => $totalRecipients,
                    'status' => 'stopped',
                ]
            );

            return [
                'success' => false,
                'status' => 'stopped',
                'campaign_id' => isset($campaign) ? $campaign->id : null,
                'period_key' => $range['period_key'],
                'message' => 'Weekly skills drop encountered an error and was stopped: ' . $e->getMessage(),
            ];
        }
    }
}
