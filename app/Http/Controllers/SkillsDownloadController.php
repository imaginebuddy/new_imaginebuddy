<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillDownload;
use App\Models\User;
use App\Services\EntitlementService;
use App\Services\SkillZipVaultService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class SkillsDownloadController extends Controller
{
    protected EntitlementService $entitlementService;
    protected SkillZipVaultService $vaultService;

    public function __construct(EntitlementService $entitlementService, SkillZipVaultService $vaultService)
    {
        $this->entitlementService = $entitlementService;
        $this->vaultService = $vaultService;
    }

    /**
     * Download Skill Pack ZIP File
     */
    public function download(Request $request, $slug)
    {
        if ($request->isMethod('head')) {
            return response('', 200);
        }

        $skill = Skill::published()->where('slug', $slug)->firstOrFail();

        // 1. Check Authentication
        if (!auth()->check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'code' => 'auth_required',
                    'message' => 'Please sign in or create an account to download AI Skill packs.',
                    'redirect' => url('login?return=' . urlencode(url('skills/' . $slug))),
                ], 401);
            }
            return redirect('login?return=' . urlencode(url('skills/' . $slug)))
                ->with('error', 'Please log in to your account to download AI Skill packs.');
        }

        $user = auth()->user();

        // 2. Server-side Entitlement Verification
        $access = $this->entitlementService->checkSkillDownloadAccess($user, $skill);

        if (!$access['allowed']) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'code' => $access['code'],
                    'message' => $access['message'],
                    'redirect' => url('pricing?upgrade=skills&plan=pro_skills_399'),
                ], 403);
            }

            return redirect('pricing?upgrade=skills&plan=pro_skills_399')
                ->with('error_subscription', $access['message']);
        }

        // 3. Verify archive exists before any limit check or counting (failed 404s never consume allowance)
        if (!$this->vaultService->hasZipFile($skill)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'code' => 'file_not_found',
                    'message' => 'The requested skill archive file was not found in vault storage.',
                ], 404);
            }
            abort(404, 'The requested skill archive file was not found in vault storage.');
        }

        // 4. Optional read-only preflight check for seamless UI SweetAlert without page reload
        if ($request->boolean('preflight') && ($request->ajax() || $request->wantsJson())) {
            if ($this->entitlementService->isDailySkillLimitReached($user)) {
                return $this->dailyLimitExceededResponse($request, $skill);
            }

            return response()->json([
                'success' => true,
                'allowed' => true,
            ]);
        }

        // 5. Atomic Daily Limit Enforcement & Download Audit Logging
        $isAdminOverride = $this->entitlementService->hasSkillAdminOverride($user);
        $limit = $this->entitlementService->getDailySkillDownloadLimit();
        [$startOfDay, $endOfDay] = $this->entitlementService->getTodayBounds();
        $subscription = $user->getSubscription();

        $outcome = DB::transaction(function () use ($request, $user, $skill, $subscription, $isAdminOverride, $limit, $startOfDay, $endOfDay) {
            if (!$isAdminOverride) {
                // Serialize concurrent download requests for this user
                User::where('id', $user->id)->lockForUpdate()->first();

                // Deduplicate rapid double-clicks / duplicate requests for the same skill within 10 seconds
                $recentDuplicate = SkillDownload::where('user_id', $user->id)
                    ->where('skill_id', $skill->id)
                    ->where('downloaded_at', '>=', now()->subSeconds(10))
                    ->exists();

                if ($recentDuplicate) {
                    return 'duplicate_allowed';
                }

                if ($limit > 0) {
                    $todayCount = SkillDownload::where('user_id', $user->id)
                        ->where('downloaded_at', '>=', $startOfDay)
                        ->where('downloaded_at', '<', $endOfDay)
                        ->count();

                    if ($todayCount >= $limit) {
                        return 'limit_reached';
                    }
                }
            }

            SkillDownload::create([
                'user_id' => $user->id,
                'skill_id' => $skill->id,
                'subscription_id' => $subscription?->id,
                'skill_version' => $skill->version,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'downloaded_at' => now(),
            ]);

            $skill->increment('downloads_count');

            return 'recorded';
        });

        if ($outcome === 'limit_reached') {
            return $this->dailyLimitExceededResponse($request, $skill);
        }

        // 6. Log analytics event (non-blocking)
        if ($outcome === 'recorded') {
            try {
                if (class_exists(\App\Services\AnalyticsService::class)) {
                    \App\Services\AnalyticsService::logEvent('skill_download', $request->fullUrl(), null, [
                        'skill_id' => $skill->id,
                        'skill_title' => $skill->title,
                        'version' => $skill->version,
                        'category' => $skill->category,
                        'user_id' => $user->id,
                    ]);
                }
            } catch (Exception $e) {
                \Log::error('Error logging skill download analytics: ' . $e->getMessage());
            }
        }

        // 7. Stream Secure Private ZIP File
        return $this->vaultService->downloadResponse($skill);
    }

    /**
     * Return a consistent response when the user has reached their daily skill download limit.
     */
    protected function dailyLimitExceededResponse(Request $request, Skill $skill)
    {
        $title = \Lang::has('misc.daily_limit_reached')
            ? __('misc.daily_limit_reached')
            : 'Daily Limit Reached';

        $message = \Lang::has('misc.daily_limit_skills_reached')
            ? __('misc.daily_limit_skills_reached')
            : "You've reached today's skill download limit. Your download allowance will reset tomorrow.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'code' => 'daily_skill_limit_reached',
                'limit_reached' => true,
                'title' => $title,
                'message' => $message,
            ], 429);
        }

        $referer = $request->headers->get('referer');
        $target = ($referer && str_starts_with($referer, url('/')))
            ? $referer
            : route('skills.show', $skill->slug);

        return redirect($target)->with('skill_daily_limit_reached', [
            'title' => $title,
            'message' => $message,
        ]);
    }
}
