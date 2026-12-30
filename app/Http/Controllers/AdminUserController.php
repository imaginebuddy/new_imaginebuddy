<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests;
use App\Models\User;
use App\Models\Collections;
use App\Models\UsersReported;
use App\Models\Stock;
use App\Models\Images;
use App\Models\ImagesReported;
use App\Models\Notifications;
use App\Models\Followers;
use App\Models\Downloads;
use App\Models\Like;
use App\Models\Replies;
use App\Models\Comments;
use App\Models\CollectionsImages;
use App\Models\Pages;
use App\Models\AdminSettings;
use App\Models\RolesAndPermissions;
use App\Models\Subscriptions;
use App\Models\Plans;
use App\Models\Countries;
use App\Services\MemberDownloadAnalyticsService;
use App\Services\UserProfileService;
use App\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller {

	use Traits\UserTrait;

	 protected function validator(array $data, $id = null) {

    	Validator::extend('ascii_only', function($attribute, $value, $parameters){
    		return !preg_match('/[^x00-x7F\-]/i', $value);
		});

			return Validator::make($data, [
	        	'email'     => 'required|email|max:255|unique:users,id,'.$id,
	        ]);

    }

	 /**
   * Display a listing of the resource.
   *
   * @return Response
   */
	 public function index(Request $request)
	 {
		$jobRoles = UserProfileService::getJobRoles();
		$industries = UserProfileService::getIndustries();
		$primaryPurposes = UserProfileService::getPrimaryPurposes();
		$downloadPeriods = MemberDownloadAnalyticsService::getPeriods();
		$periodKeys = array_keys($downloadPeriods);

		$validator = Validator::make($request->all(), [
			'q' => ['nullable', 'string', 'max:100'],
			'job_role' => ['nullable', 'string', Rule::in($jobRoles)],
			'industry' => ['nullable', 'string', Rule::in($industries)],
			'primary_purpose' => ['nullable', 'string', Rule::in($primaryPurposes)],
			'country' => ['nullable', 'integer', 'min:1'],
			'status' => ['nullable', Rule::in(['active', 'pending', 'suspended'])],
			'marketing' => ['nullable', Rule::in(['opted_in', 'not_opted_in'])],
			'profile_status' => ['nullable', Rule::in(['completed', 'incomplete'])],
			'date_from' => ['nullable', 'date_format:Y-m-d'],
			'date_to' => ['nullable', 'date_format:Y-m-d'],
			'per_page' => ['nullable', 'integer', Rule::in([20, 50, 100])],
			'prompt_period' => ['nullable', 'string', Rule::in($periodKeys)],
			'prompt_from' => ['nullable', 'required_if:prompt_period,custom', 'date_format:Y-m-d'],
			'prompt_to' => ['nullable', 'required_if:prompt_period,custom', 'date_format:Y-m-d', 'after_or_equal:prompt_from'],
			'skill_period' => ['nullable', 'string', Rule::in($periodKeys)],
			'skill_from' => ['nullable', 'required_if:skill_period,custom', 'date_format:Y-m-d'],
			'skill_to' => ['nullable', 'required_if:skill_period,custom', 'date_format:Y-m-d', 'after_or_equal:skill_from'],
		], [
			'prompt_from.required_if' => 'Please select a start date for Prompt Downloads custom range.',
			'prompt_to.required_if' => 'Please select an end date for Prompt Downloads custom range.',
			'prompt_to.after_or_equal' => 'Prompt Downloads end date must be on or after the start date.',
			'skill_from.required_if' => 'Please select a start date for Skill Downloads custom range.',
			'skill_to.required_if' => 'Please select an end date for Skill Downloads custom range.',
			'skill_to.after_or_equal' => 'Skill Downloads end date must be on or after the start date.',
		]);

		$analyticsErrors = $validator->fails() ? $validator->errors() : null;
		$validated = $validator->fails() ? [] : $validator->validated();

		$filters = [
			'q' => trim((string) ($validated['q'] ?? '')),
			'job_role' => $validated['job_role'] ?? '',
			'industry' => $validated['industry'] ?? '',
			'primary_purpose' => $validated['primary_purpose'] ?? '',
			'country' => !empty($validated['country']) ? (int) $validated['country'] : null,
			'status' => $validated['status'] ?? '',
			'marketing' => $validated['marketing'] ?? '',
			'profile_status' => $validated['profile_status'] ?? '',
			'date_from' => $validated['date_from'] ?? '',
			'date_to' => $validated['date_to'] ?? '',
			'per_page' => (int) ($validated['per_page'] ?? 20),
			'prompt_period' => $validated['prompt_period'] ?? MemberDownloadAnalyticsService::PERIOD_THIS_MONTH,
			'prompt_from' => $validated['prompt_from'] ?? '',
			'prompt_to' => $validated['prompt_to'] ?? '',
			'skill_period' => $validated['skill_period'] ?? MemberDownloadAnalyticsService::PERIOD_THIS_MONTH,
			'skill_from' => $validated['skill_from'] ?? '',
			'skill_to' => $validated['skill_to'] ?? '',
		];

		$membersQuery = User::with(['countryRelation', 'profile']);

		if ($filters['q'] !== '') {
			$escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['q']);
			$like = '%' . $escaped . '%';

			$membersQuery->where(function ($sub) use ($like) {
				$sub->where('name', 'LIKE', $like)
					->orWhere('username', 'LIKE', $like)
					->orWhere('email', 'LIKE', $like)
					->orWhere('company', 'LIKE', $like)
					->orWhereHas('profile', function ($p) use ($like) {
						$p->where('phone', 'LIKE', $like);
					});
			});
		}

		if ($filters['job_role'] !== '' || $filters['industry'] !== '' || $filters['primary_purpose'] !== '') {
			$membersQuery->whereHas('profile', function ($p) use ($filters) {
				if ($filters['job_role'] !== '') {
					$p->where('job_role', $filters['job_role']);
				}
				if ($filters['industry'] !== '') {
					$p->where('industry', $filters['industry']);
				}
				if ($filters['primary_purpose'] !== '') {
					$p->where('primary_purpose', $filters['primary_purpose']);
				}
			});
		}

		if ($filters['profile_status'] === 'completed') {
			$membersQuery->whereHas('profile', function ($p) {
				$p->whereNotNull('profile_completed_at');
			});
		} elseif ($filters['profile_status'] === 'incomplete') {
			$membersQuery->where(function ($sub) {
				$sub->whereDoesntHave('profile')
					->orWhereHas('profile', function ($p) {
						$p->whereNull('profile_completed_at');
					});
			});
		}

		if ($filters['country'] !== null) {
			$membersQuery->where('countries_id', $filters['country']);
		}

		if ($filters['status'] !== '') {
			$membersQuery->where('status', $filters['status']);
		}

		if ($filters['marketing'] === 'opted_in') {
			$membersQuery->where('marketing_opt_in', 1)->whereNull('marketing_unsubscribed_at');
		} elseif ($filters['marketing'] === 'not_opted_in') {
			$membersQuery->where(function ($sub) {
				$sub->where('marketing_opt_in', 0)->orWhereNotNull('marketing_unsubscribed_at');
			});
		}

		if ($filters['date_from'] !== '') {
			$membersQuery->whereDate('date', '>=', $filters['date_from']);
		}

		if ($filters['date_to'] !== '') {
			$membersQuery->whereDate('date', '<=', $filters['date_to']);
		}

		$data = $membersQuery->orderBy('id', 'desc')
			->paginate($filters['per_page'])
			->withQueryString();

		if ($request->integer('page') > $data->lastPage() && $data->lastPage() > 0) {
			return redirect()->to(url('panel/admin/members') . '?' . http_build_query(
				array_merge($request->except('page'), ['page' => $data->lastPage()])
			));
		}

		$analyticsService = app(MemberDownloadAnalyticsService::class);
		$promptRange = $analyticsService->resolveDateRange(
			$filters['prompt_period'],
			$filters['prompt_from'],
			$filters['prompt_to']
		);
		$skillRange = $analyticsService->resolveDateRange(
			$filters['skill_period'],
			$filters['skill_from'],
			$filters['skill_to']
		);

		$pageUserIds = $data->pluck('id')->all();
		$promptDownloadCounts = $analyticsService->getPromptDownloadCounts($pageUserIds, $promptRange['start'], $promptRange['end']);
		$skillDownloadCounts = $analyticsService->getSkillDownloadCounts($pageUserIds, $skillRange['start'], $skillRange['end']);

		$hasActiveFilters = $filters['q'] !== ''
			|| $filters['job_role'] !== ''
			|| $filters['industry'] !== ''
			|| $filters['primary_purpose'] !== ''
			|| $filters['country'] !== null
			|| $filters['status'] !== ''
			|| $filters['marketing'] !== ''
			|| $filters['profile_status'] !== ''
			|| $filters['date_from'] !== ''
			|| $filters['date_to'] !== ''
			|| $filters['prompt_period'] !== MemberDownloadAnalyticsService::PERIOD_THIS_MONTH
			|| $filters['skill_period'] !== MemberDownloadAnalyticsService::PERIOD_THIS_MONTH;

		return view('admin.members', [
			'data' => $data,
			'query' => $filters['q'],
			'filters' => $filters,
			'hasActiveFilters' => $hasActiveFilters,
			'roles' => RolesAndPermissions::all()->keyBy('id'),
			'countries' => Countries::orderBy('country_name')->get(['id', 'country_name']),
			'jobRoles' => $jobRoles,
			'industries' => $industries,
			'primaryPurposes' => $primaryPurposes,
			'downloadPeriods' => $downloadPeriods,
			'promptRange' => $promptRange,
			'skillRange' => $skillRange,
			'promptDownloadCounts' => $promptDownloadCounts,
			'skillDownloadCounts' => $skillDownloadCounts,
			'analyticsErrors' => $analyticsErrors,
		]);
	 }

	/**
	 * Show the form for creating a new user.
	 *
	 * @return Response
	 */
	public function create() {
		$roles = RolesAndPermissions::all();
		$proPlan = Plans::where('downloadable_content', 'images')->where('status', '1')->first();
		if (! $proPlan) {
			$proPlan = Plans::where('status', '1')->first();
		}
		return view('admin.add-member', compact('roles', 'proPlan'));
	}

	/**
	 * Store a newly created user in storage.
	 *
	 * @param  Request  $request
	 * @return Response
	 */
	public function store(Request $request) {
		Validator::extend('ascii_only', function($attribute, $value, $parameters){
			return !preg_match('/[^x00-x7F\-]/i', $value);
		});

		$messages = [
			'username.ascii_only' => 'The username must contain only ASCII characters without spaces or special accents.',
			'username.alpha_dash' => 'The username can only contain letters, numbers, dashes, and underscores.',
		];

		$validator = Validator::make($request->all(), [
			'name' => 'nullable|string|max:100',
			'username' => 'required|min:3|max:25|ascii_only|alpha_dash|unique:users,username|unique:pages,slug',
			'email' => 'required|email|max:255|unique:users,email',
			'password' => 'required|min:8',
			'status' => 'required|in:active,pending,suspended',
			'role' => 'required',
			'test_pro_duration' => 'nullable|integer|min:1|max:365',
		], $messages);

		// Additional case-insensitive duplicate check for username & email
		$validator->after(function ($validator) use ($request) {
			$cleanUsername = strtolower(trim($request->username ?? ''));
			$cleanEmail = strtolower(trim($request->email ?? ''));

			if ($cleanUsername !== '' && User::whereRaw('LOWER(username) = ?', [$cleanUsername])->exists()) {
				$validator->errors()->add('username', trans('validation.unique', ['attribute' => 'username']));
			}
			if ($cleanEmail !== '' && User::whereRaw('LOWER(email) = ?', [$cleanEmail])->exists()) {
				$validator->errors()->add('email', trans('validation.unique', ['attribute' => 'email']));
			}

			// Prevent non-super-admin from creating super admins (role id 1)
			if (Auth::user()->id != 1 && $request->role == '1') {
				$validator->errors()->add('role', trans('admin.unauthorized_action'));
			}
		});

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		$settings = AdminSettings::first();
		$country = Countries::whereCountryCode(Helper::userCountry())->first();

		$user = new User();
		$user->name = trim($request->name ?? '');
		$user->username = trim($request->username);
		$user->email = strtolower(trim($request->email));
		$user->password = bcrypt($request->password);
		$user->status = $request->status ?: 'active';
		$user->role = $request->role !== null ? $request->role : '0';
		$user->avatar = $settings->avatar ?? 'default.jpg';
		$user->cover = $settings->cover ?? 'cover.jpg';
		$user->type_account = '1';
		$user->bio = '';
		$user->website = '';
		$user->twitter = '';
		$user->paypal_account = '';
		$user->activation_code = '';
		$user->oauth_uid = '';
		$user->oauth_provider = '';
		$user->token = str_random(75);
		$user->authorized_to_upload = ($settings->who_can_upload ?? 'all') == 'all' ? 'yes' : 'no';
		$user->countries_id = $country->id ?? '';
		$user->save();

		// Optional Pro Test Access
		if ($request->filled('grant_test_pro') && in_array($request->grant_test_pro, ['yes', '1', 1, true], true)) {
			$duration = (int) ($request->test_pro_duration ?: 30);
			$notes = $request->filled('test_notes') ? trim($request->test_notes) : ('Granted upon creation by admin #' . Auth::id() . ' (' . Auth::user()->username . ')');
			$this->applyTestProAccess($user, $duration, $notes);
		}

		\Session::flash('success_message', 'User ' . $user->username . ' has been successfully created.');

		return redirect('panel/admin/members');
	}

	/**
	 * Display the specified user detail modal.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function detail($id) {
		$user = User::with(['countryRelation', 'profile', 'images', 'collections'])->findOrFail($id);
		$activeTestSub = $user->activeTestSubscription();
		$activePaidSub = $user->activePaidSubscription();
		$roles = RolesAndPermissions::all();

		if (request()->ajax() || request()->wantsJson()) {
			return view('admin.member-detail-modal', compact('user', 'activeTestSub', 'activePaidSub', 'roles'))->render();
		}

		return view('admin.member-detail-modal', compact('user', 'activeTestSub', 'activePaidSub', 'roles'));
	}

	/**
	 * Grant Pro Photography Plan test access to an existing user.
	 *
	 * @param  int  $id
	 * @param  Request  $request
	 * @return Response
	 */
	public function grantTestPro($id, Request $request) {
		$user = User::findOrFail($id);

		// Safeguard: Check if user already has an active PAID subscription
		$activePaidSub = Subscriptions::where('user_id', $user->id)
			->where('is_test', false)
			->where('ends_at', '>=', now())
			->where('cancelled', 'no')
			->where(function($q) {
				$q->whereNull('stripe_status')->orWhere('stripe_status', 'active');
			})
			->first();

		if ($activePaidSub) {
			\Session::flash('info_message', 'This member already has an active paid subscription (' . ($activePaidSub->payment_gateway ?: 'Paid') . '). Test access cannot overwrite paid subscriber accounts.');
			return redirect()->back();
		}

		$duration = (int) ($request->duration ?: 30);
		$duration = max(1, min(365, $duration));
		$notes = $request->filled('notes') ? trim($request->notes) : ('Granted by admin #' . Auth::id() . ' (' . Auth::user()->username . ')');

		$this->applyTestProAccess($user, $duration, $notes);

		\Session::flash('success_message', 'Pro Photography Plan test access (' . $duration . ' days) has been granted to ' . ($user->name ?: $user->username) . '.');

		return redirect()->back();
	}

	/**
	 * Revoke Pro Plan test access from a user.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function revokeTestPro($id) {
		$user = User::findOrFail($id);

		Subscriptions::where('user_id', $user->id)
			->where('is_test', true)
			->delete();

		// Check if user has any other active paid subscription
		$hasOtherActive = Subscriptions::where('user_id', $user->id)
			->where('is_test', false)
			->where('ends_at', '>=', now())
			->where('cancelled', 'no')
			->exists();

		if (! $hasOtherActive) {
			$user->update(['downloads' => 0]);
		}

		\Session::flash('success_message', 'Pro Plan test access has been revoked for ' . ($user->name ?: $user->username) . '.');

		return redirect()->back();
	}

	/**
	 * Helper to apply Pro Photography test subscription to a user.
	 *
	 * @param  User  $user
	 * @param  int  $durationDays
	 * @param  string|null  $notes
	 * @return void
	 */
	protected function applyTestProAccess($user, $durationDays = 30, $notes = null) {
		$proPlan = Plans::where('downloadable_content', 'images')->where('status', '1')->first();
		if (! $proPlan) {
			$proPlan = Plans::where('status', '1')->first();
		}

		$days = max(1, min(365, (int) $durationDays));
		$endsAt = now()->addDays($days);

		// Check if user already has an active test grant
		$existingTestSub = Subscriptions::where('user_id', $user->id)
			->where('is_test', true)
			->where('ends_at', '>=', now())
			->where('cancelled', 'no')
			->first();

		if ($existingTestSub) {
			$existingTestSub->update([
				'ends_at' => $endsAt,
				'stripe_status' => 'active',
				'test_notes' => $notes ?: $existingTestSub->test_notes,
				'last_refilled_at' => now(),
			]);
		} else {
			$subscription = new Subscriptions();
			$subscription->user_id = $user->id;
			$subscription->stripe_price = $proPlan ? $proPlan->plan_id : 'images';
			$subscription->stripe_status = 'active';
			$subscription->ends_at = $endsAt;
			$subscription->cancelled = 'no';
			$subscription->rebill_wallet = 'off';
			$subscription->interval = 'month';
			$subscription->taxes = '';
			$subscription->payment_gateway = 'Admin';
			$subscription->payment_method = 'test_grant';
			$subscription->amount = 0.00;
			$subscription->currency = Helper::isIndia() ? 'INR' : 'USD';
			$subscription->country_code = Helper::resolveUserCountry();
			$subscription->last_refilled_at = now();
			$subscription->is_test = true;
			$subscription->test_notes = $notes ?: ('Granted by admin #' . Auth::id() . ' (' . Auth::user()->username . ')');
			$subscription->save();
		}

		// Allocate downloads allowance from plan
		$monthlyDownloads = ($proPlan && $proPlan->downloads_per_month) ? $proPlan->downloads_per_month : 3000;
		$user->update(['downloads' => $monthlyDownloads]);
	}

	/**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
	public function edit($id) {

		$data = User::findOrFail($id);

		if( $data->id == 1 || $data->id == Auth::user()->id ) {
			\Session::flash('info_message', trans('admin.user_no_edit'));
			return redirect('panel/admin/members');
		}
    	return view('admin.edit-member')->withData($data);

	}//<--- End Method

	/**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
	public function update($id, Request $request) {

    $user = User::findOrFail($id);

	  $input = $request->all();

		if (! $request->authorized_to_upload) {
			$input['authorized_to_upload'] = 'no';
		}

	  $validator = $this->validator($input, $id);

		 if ($validator->fails()) {
	      return redirect()->back()
						 ->withErrors($validator)
						 ->withInput();
					 }

				 if ($request->status == 'suspended') {
					 $this->userSuspended($id);
				 }

    $user->fill($input)->save();

    \Session::flash('success_message', trans('admin.success_update'));

    return redirect('panel/admin/members');

	}//<--- End Method


	/**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */

	public function destroy($id) {

	 $user = User::findOrFail($id);

	 if( $user->id == 1 || $user->id == Auth::user()->id ) {
	 	return redirect('panel/admin/members');
		exit;
	 }

	 $this->deleteUser($id);

      return redirect('panel/admin/members');

	}//<--- End Method

	public function userSuspended($id) {

		// Collections
	$collections = Collections::where('user_id', '=', $id)->get();

	if( isset( $collections ) ){
		foreach($collections as $collection){

			// Collections
		$collectionsImages = CollectionsImages::where('images_id', '=', $collection->id)->get();
		 if( isset( $collectionsImages ) ){
				foreach($collectionsImages as $collectionsImage) {
					$collectionsImage->delete();
				}
			}
   $collection->delete();
		}
	}

	// Comments Delete
	$comments = Comments::where('user_id', '=', $id)->get();

	if( isset( $comments ) ){
		foreach($comments as $comment){
			$comment->delete();
		}
	}

	// Replies
	$replies = Replies::where('user_id', '=', $id)->get();

	if( isset( $replies ) ){
		foreach($replies as $replie){
			$replies->delete();
		}
	}

	// Likes
	$likes = Like::where('user_id', '=', $id)->get();
	if( isset( $likes ) ){
		foreach($likes as $like){
			$like->delete();
		}
	}

	// Downloads
	$downloads = Downloads::where('user_id', '=', $id)->get();
	if( isset( $downloads ) ){
		foreach($downloads as $download){
			$download->delete();
		}
	}

	// Followers
	$followers = Followers::where( 'follower', $id )->orwhere('following',$id)->get();
	if( isset( $followers ) ){
		foreach($followers as $follower){
			$follower->delete();
		}
	}

	// Delete Notification
	$notifications = Notifications::where('author',$id)
	->orWhere('destination', $id)
	->get();

	if(isset( $notifications ) ){
		foreach($notifications as $notification){
			$notification->delete();
		}
	}

	// Images Reported
	$images_reporteds = ImagesReported::where('user_id', '=', $id)->get();

	if(isset( $images_reporteds ) ){
		foreach ($images_reporteds as $images_reported ) {
				$images_reported->delete();
			}// End
	}

	// Images
    $images = Images::where('user_id', '=', $id)->get();

	if(isset( $images )) {
		foreach($images as $image) {

			// Collections Images
		$collectionsImagesUsers = CollectionsImages::where('images_id', '=', $image->id)->get();
		 if(isset( $collectionsImagesUsers ) ) {
				foreach($collectionsImagesUsers as $collectionsImagesUser){
					$collectionsImagesUser->delete();
				}
			}

			//<---- ALL RESOLUTIONS IMAGES
			$stocks = Stock::where('images_id', '=', $image->id)->get();

			foreach($stocks as $stock) {

				// Delete Stock
  			Storage::delete(config('path.uploads').$stock->type.'/'.$stock->name);

  			// Delete Stock Vector
  			Storage::delete(config('path.files').$stock->name);

				$stock->delete();
			}

			// Delete preview
  		Storage::delete(config('path.preview').$image->preview);

  		// Delete thumbnail
  		Storage::delete(config('path.thumbnail').$image->thumbnail);

			$image->delete();
		}
	}// End

	// User Reported
	$users_reporteds = UsersReported::where('user_id', '=', $id)->orWhere('id_reported', '=', $id)->get();

	if (isset($users_reporteds)) {
		foreach ($users_reporteds as $users_reported ) {
				$users_reported->delete();
			}// End
	}

	}


}
