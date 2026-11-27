<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillDownload;
use App\Services\EntitlementService;
use App\Services\SkillZipVaultService;
use Illuminate\Http\Request;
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
        $skill = Skill::published()->where('slug', $slug)->firstOrFail();

        // 1. Check Authentication
        if (!auth()->check()) {
            if ($request->ajax()) {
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
            if ($request->ajax()) {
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

        // 3. Log Download Audit
        try {
            $subscription = $user->getSubscription();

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

            // Log analytics event if service exists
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
            \Log::error('Error logging skill download: ' . $e->getMessage());
        }

        // 4. Stream Secure Private ZIP File
        return $this->vaultService->downloadResponse($skill);
    }
}
