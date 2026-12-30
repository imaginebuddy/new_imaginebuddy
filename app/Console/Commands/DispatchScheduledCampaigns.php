<?php

namespace App\Console\Commands;

use App\Http\Controllers\AdminEmailMarketingController;
use App\Models\AdminSettings;
use App\Models\EmailCampaign;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DispatchScheduledCampaigns extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'email:dispatch-scheduled';

    /**
     * The console command description.
     */
    protected $description = 'Dispatch any email marketing campaigns whose scheduled_at time has arrived.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (AdminSettings::isBulkEmailKillSwitchActive()) {
            $this->warn('Bulk email kill-switch is engaged. Skipping scheduled campaigns.');
            return 0;
        }

        $dueCampaigns = EmailCampaign::where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at')
            ->get();

        if ($dueCampaigns->isEmpty()) {
            return 0;
        }

        foreach ($dueCampaigns as $campaign) {
            // Atomically claim the scheduled campaign so overlapping runs cannot dispatch twice
            $claimed = EmailCampaign::where('id', $campaign->id)
                ->where('status', 'scheduled')
                ->update(['status' => 'sending']);

            if ($claimed === 0) {
                continue;
            }

            $campaign->refresh();
            $result = AdminEmailMarketingController::queueCampaignDispatch($campaign);

            if ($result['dispatched']) {
                $this->info("Dispatched scheduled campaign #{$campaign->id} ({$campaign->name}) to {$result['count']} recipients.");
            } else {
                Log::warning("Scheduled campaign #{$campaign->id} could not be dispatched: {$result['message']}");
                $this->warn("Campaign #{$campaign->id} skipped: {$result['message']}");
            }
        }

        return 0;
    }
}
