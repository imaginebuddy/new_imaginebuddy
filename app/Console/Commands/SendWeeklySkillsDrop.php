<?php

namespace App\Console\Commands;

use App\Services\WeeklySkillsDigestService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendWeeklySkillsDrop extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'email:send-weekly-skills-drop
                            {--dry-run : Simulate sending without dispatching jobs}
                            {--force : Force execution even if already sent for this period}
                            {--batch-size=25 : Number of recipients per batch}
                            {--batch-delay=15 : Delay between batches in seconds}
                            {--date= : Reference date (YYYY-MM-DD) for backtesting}
                            {--all-unsent : Include all published Skills not yet sent in any previous Weekly Skills Drop}';

    /**
     * The console command description.
     */
    protected $description = 'Send the Weekly Skills Drop Digest featuring newly published Skills from the previous week';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $batchSize = max(5, (int) $this->option('batch-size') ?: 25);
        $batchDelay = max(0, (int) $this->option('batch-delay') ?: 15);
        $dateStr = $this->option('date');
        $referenceDate = $dateStr ? Carbon::parse($dateStr, config('app.schedule_timezone', config('app.timezone', 'Asia/Kolkata'))) : null;
        $allUnsent = (bool) $this->option('all-unsent');

        $this->info('Starting Weekly Skills Drop Digest workflow...');
        if ($dryRun) {
            $this->warn('DRY RUN MODE ENABLED: No campaigns or batches will be dispatched.');
        }

        $result = WeeklySkillsDigestService::run(
            dryRun: $dryRun,
            force: $force,
            batchSize: $batchSize,
            batchDelaySeconds: $batchDelay,
            referenceDate: $referenceDate,
            allUnsent: $allUnsent
        );

        if (!$result['success']) {
            if (($result['status'] ?? '') === 'already_dispatched') {
                $this->comment($result['message'] ?? 'Already processed.');
                return 0;
            }
            $this->warn($result['message'] ?? 'Workflow aborted.');
            return 1;
        }

        if ($dryRun) {
            $this->newLine();
            $this->info('--- DRY RUN SUMMARY ---');
            $this->line("Period: {$result['period_label']} ({$result['period_key']})");
            $this->line("Eligible Skills: {$result['skills_count']}");
            if (!empty($result['skill_titles'])) {
                foreach ($result['skill_titles'] as $idx => $title) {
                    $this->line("  " . ($idx + 1) . ". {$title}");
                }
            }
            $this->line("Audience Size: {$result['recipients_count']} subscribers");
            $this->line("Batches: {$result['total_batches']} (Batch size: {$result['batch_size']})");
            $this->line("Staggered Delay: {$result['batch_delay_seconds']}s between batches");
            $this->line("Estimated Dispatch Window: {$result['estimated_duration_seconds']}s");
            $this->newLine();
            return 0;
        }

        if (($result['status'] ?? '') === 'skipped_no_skills') {
            $this->comment($result['message']);
            return 0;
        }

        $this->newLine();
        $this->info("SUCCESS: {$result['message']}");
        $this->line("Campaign ID: #{$result['campaign_id']}");
        $this->line("Monitor progress in Admin Panel at: " . url('panel/admin/email-marketing/campaigns?tab=weekly-skills-drops'));
        $this->newLine();

        return 0;
    }
}
