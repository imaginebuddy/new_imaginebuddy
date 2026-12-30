<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserProfileRequest;
use App\Models\AdminSettings;
use App\Models\Countries;
use App\Models\Plans;
use App\Services\UserProfileService;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function __construct(protected UserProfileService $profileService)
    {
        $this->middleware('auth');
    }

    /**
     * Show the dedicated profile completion page.
     */
    public function show()
    {
        $user = auth()->user();
        $profile = $user->profile;
        $countries = Countries::orderBy('country_name')->get(['id', 'country_name', 'country_code']);

        return view('users.complete-profile', [
            'settings' => AdminSettings::first(),
            'plansActive' => Plans::whereStatus('1')->count(),
            'user' => $user,
            'profile' => $profile,
            'countries' => $countries,
            'jobRoles' => UserProfileService::getJobRoles(),
            'industries' => UserProfileService::getIndustries(),
            'primaryPurposes' => UserProfileService::getPrimaryPurposes(),
            'teamSizes' => UserProfileService::getTeamSizes(),
            'completionPercentage' => $this->profileService->calculateCompletionPercentage($user, $profile),
        ]);
    }

    /**
     * Save or update the authenticated user's profile details.
     */
    public function store(UpdateUserProfileRequest $request)
    {
        $user = auth()->user();
        $clientIp = $request->header('CF-Connecting-IP') ?: $request->ip();

        $profile = $this->profileService->updateProfile($user, $request->validated(), $clientIp);

        if ($profile->profile_completed_at !== null) {
            session()->put('profile_prompt_resolved_' . $user->id, true);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your profile has been saved.',
                'completion_percentage' => $profile->completion_percentage,
                'completed' => $profile->profile_completed_at !== null,
            ]);
        }

        return redirect('account')->with('notification', 'Your profile details have been updated.');
    }

    /**
     * Dismiss the post-auth profile completion modal without blocking the user.
     */
    public function dismiss(Request $request)
    {
        $user = auth()->user();
        $this->profileService->dismissPrompt($user);

        session()->put('profile_prompt_resolved_' . $user->id, true);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back();
    }
}
