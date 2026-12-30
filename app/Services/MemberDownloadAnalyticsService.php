<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MemberDownloadAnalyticsService
{
    public const PERIOD_TODAY = 'today';
    public const PERIOD_YESTERDAY = 'yesterday';
    public const PERIOD_THIS_WEEK = 'this_week';
    public const PERIOD_THIS_MONTH = 'this_month';
    public const PERIOD_CUSTOM = 'custom';

    public static function getPeriods(): array
    {
        return [
            self::PERIOD_TODAY => 'Today',
            self::PERIOD_YESTERDAY => 'Yesterday',
            self::PERIOD_THIS_WEEK => 'This Week',
            self::PERIOD_THIS_MONTH => 'This Month',
            self::PERIOD_CUSTOM => 'Custom Date Range',
        ];
    }

    /**
     * Resolve a predefined or custom date range in the configured app timezone.
     *
     * @return array{start: Carbon, end: Carbon, label: string}
     */
    public function resolveDateRange(string $period, ?string $from = null, ?string $to = null): array
    {
        $tz = config('app.timezone', 'Asia/Kolkata');
        $now = Carbon::now($tz);

        return match ($period) {
            self::PERIOD_TODAY => [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'label' => 'Today',
            ],
            self::PERIOD_YESTERDAY => [
                'start' => $now->copy()->subDay()->startOfDay(),
                'end' => $now->copy()->subDay()->endOfDay(),
                'label' => 'Yesterday',
            ],
            self::PERIOD_THIS_WEEK => [
                'start' => $now->copy()->startOfWeek(),
                'end' => $now->copy()->endOfWeek(),
                'label' => 'This Week',
            ],
            self::PERIOD_CUSTOM => $this->resolveCustomRange($from, $to, $now, $tz),
            default => [
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfMonth(),
                'label' => 'This Month',
            ],
        };
    }

    /**
     * Get grouped prompt download/copy counts for the given user IDs and date range.
     *
     * @param  array<int, int>  $userIds
     * @return array<int, int>
     */
    public function getPromptDownloadCounts(array $userIds, Carbon $start, Carbon $end): array
    {
        if (empty($userIds) || !Schema::hasTable('downloads')) {
            return [];
        }

        return DB::table('downloads')
            ->selectRaw('user_id, COUNT(*) as total')
            ->whereIn('user_id', $userIds)
            ->whereBetween('date', [$start->toDateTimeString(), $end->toDateTimeString()])
            ->where(function ($q) {
                $q->where('action_type', 'copy')
                    ->orWhere('size', 'prompt');
            })
            ->groupBy('user_id')
            ->pluck('total', 'user_id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    /**
     * Get grouped skill download counts for the given user IDs and date range.
     *
     * @param  array<int, int>  $userIds
     * @return array<int, int>
     */
    public function getSkillDownloadCounts(array $userIds, Carbon $start, Carbon $end): array
    {
        if (empty($userIds) || !Schema::hasTable('skill_downloads')) {
            return [];
        }

        return DB::table('skill_downloads')
            ->selectRaw('user_id, COUNT(*) as total')
            ->whereIn('user_id', $userIds)
            ->whereBetween('downloaded_at', [$start->toDateTimeString(), $end->toDateTimeString()])
            ->groupBy('user_id')
            ->pluck('total', 'user_id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    protected function resolveCustomRange(?string $from, ?string $to, Carbon $now, string $tz): array
    {
        if (empty($from) || empty($to)) {
            return [
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfMonth(),
                'label' => 'This Month',
            ];
        }

        $start = Carbon::createFromFormat('Y-m-d', $from, $tz)->startOfDay();
        $end = Carbon::createFromFormat('Y-m-d', $to, $tz)->endOfDay();

        return [
            'start' => $start,
            'end' => $end,
            'label' => $start->format('M d') . ' - ' . $end->format('M d, Y'),
        ];
    }
}
