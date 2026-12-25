<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\SocialAccountService;
use App\Helper;
use Socialite; // socialite namespace

class SocialAuthController extends Controller
{
    /**
     * Validate that a return URL is a safe same-origin or relative path.
     */
    protected function isSafeReturnUrl(?string $url): bool
    {
        if (empty($url) || !is_string($url)) {
            return false;
        }

        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return true;
        }

        return url()->isValidUrl($url) && Helper::checkSourceURL($url);
    }

    // redirect function
    public function redirect(Request $request, $provider){
      $return = $request->input('return');
      if ($this->isSafeReturnUrl($return)) {
        session(['url.intended' => $return]);
      }
      return Socialite::driver($provider)->redirect();
    }
    // callback function
    public function callback(SocialAccountService $service, Request $request, $provider){

      if ($request->has('error')) {
        \Log::warning("OAuth provider error ($provider): " . ($request->get('error_description') ?: $request->get('error')));
        return redirect('login')->with(['login_required' => trans('misc.error')]);
      }

      try {
          // Try standard stateful OAuth first, fallback to stateless if session state is missing/mismatched
          try {
            $providerUser = Socialite::driver($provider)->user();
          } catch (\Exception $e) {
            $providerUser = Socialite::driver($provider)->stateless()->user();
          }

          $user = $service->createOrGetUser($providerUser, $provider);

          // If service returned a RedirectResponse (e.g., missing email error)
          if ($user instanceof \Illuminate\Http\RedirectResponse) {
            return $user;
          }

          if (! isset($user->id)) {
            return redirect('login')->with(['login_required' => trans('misc.error')]);
          }

          if ($user->status == 'suspended') {
            return redirect('login')->with(['login_required' => trans('validation.user_suspended')]);
          }

          auth()->login($user);
          $request->session()->regenerate();

          if (class_exists('\App\Services\AnalyticsService')) {
            \App\Services\AnalyticsService::stitchUser($user->id);
            \App\Services\AnalyticsService::logEvent('user_login_social', request()->fullUrl(), null, ['provider' => $provider]);
          }

      } catch (\Exception $e) {
           \Log::error("OAuth login error ($provider): " . $e->getMessage());
           return redirect('login')->with(['login_required' => trans('misc.error')]);
      }

      $returnUrl = session()->pull('url.intended', '/');
      if ($this->isSafeReturnUrl($returnUrl)) {
        return redirect()->to($returnUrl);
      }

      return redirect()->to('/');
    }// End callback

    /**
     * Handle Google One Tap asynchronous sign-in
     */
    public function oneTap(SocialAccountService $service, Request $request)
    {
        $credential = $request->input('credential');
        if (empty($credential)) {
            return response()->json(['success' => false, 'message' => 'Missing Google credential token.'], 400);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(8)->get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => $credential
            ]);

            if (!$response->successful()) {
                return response()->json(['success' => false, 'message' => 'Invalid Google ID token.'], 401);
            }

            $payload = $response->json();
            $clientId = config('services.google.client_id');

            if (!empty($clientId) && isset($payload['aud']) && $payload['aud'] !== $clientId) {
                return response()->json(['success' => false, 'message' => 'Client ID mismatch.'], 401);
            }

            if (empty($payload['email']) || empty($payload['sub']) || empty($payload['email_verified']) || ($payload['email_verified'] !== true && $payload['email_verified'] !== 'true')) {
                return response()->json(['success' => false, 'message' => 'Incomplete or unverified Google profile data.'], 400);
            }

            $providerUser = new \Laravel\Socialite\Two\User();
            $providerUser->map([
                'id' => $payload['sub'],
                'nickname' => null,
                'name' => $payload['name'] ?? explode('@', $payload['email'])[0],
                'email' => $payload['email'],
                'avatar' => $payload['picture'] ?? null,
            ]);

            $user = $service->createOrGetUser($providerUser, 'google');

            if ($user instanceof \Illuminate\Http\RedirectResponse) {
                return response()->json(['success' => false, 'message' => 'Could not complete registration.'], 400);
            }

            if (!$user || !isset($user->id)) {
                return response()->json(['success' => false, 'message' => 'Account creation failed.'], 400);
            }

            if ($user->status == 'suspended') {
                return response()->json(['success' => false, 'message' => trans('validation.user_suspended')], 403);
            }

            auth()->login($user, true);
            $request->session()->regenerate();

            if (class_exists('\App\Services\AnalyticsService')) {
                \App\Services\AnalyticsService::stitchUser($user->id);
                \App\Services\AnalyticsService::logEvent('user_login_social', request()->fullUrl(), null, ['provider' => 'google_onetap']);
            }

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                ],
            ]);

        } catch (\Throwable $e) {
            \Log::error("Google One Tap error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error during Google authentication.'], 500);
        }
    }

}//<-- End Class
