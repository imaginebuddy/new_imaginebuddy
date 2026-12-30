<?php

namespace App\Http\Controllers;

use DB;
use Image;
use App\Models\User;
use App\Models\Query;
use App\Models\Images;
use App\Models\Invoices;
use App\Models\TaxRates;
use App\Models\Followers;
use App\Models\Collections;
use Illuminate\Http\Request;
use App\Models\AdminSettings;
use App\Models\Notifications;
use App\Models\UsersReported;
use App\Models\CollectionsImages;
use App\Models\ReferralTransactions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

	use Traits\UserTrait;

	public function __construct(AdminSettings $settings)
	{
		$this->settings = $settings::first();
	}

	protected function validator(array $data, $id = null)
	{

		Validator::extend('ascii_only', function ($attribute, $value, $parameters) {
			return !preg_match('/[^x00-x7F\-]/i', $value);
		});

		// Validate if have one letter
		Validator::extend('letters', function ($attribute, $value, $parameters) {
			return preg_match('/[a-zA-Z0-9]/', $value);
		});

		return Validator::make($data, [
			'full_name' => 'required|min:3|max:25',
			'username'  => 'required|min:3|max:15|ascii_only|alpha_dash|letters|unique:pages,slug|unique:reserved,name|unique:users,username,' . $id,
			'email'     => 'required|email|unique:users,email,' . $id,
			'countries_id' => 'required',
			'company' => 'nullable|string|max:150',
			'address' => 'nullable|string|max:255',
			'city' => 'nullable|string|max:100',
			'zip' => 'nullable|string|max:30',
			'state' => 'nullable|string|max:100',
			'customer_gstin' => ['nullable', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
			'phone' => ['nullable', 'string', 'max:30', 'regex:/^[+\d\s().-]{6,25}$/'],
			'job_role' => ['nullable', 'string', \Illuminate\Validation\Rule::in(\App\Services\UserProfileService::getJobRoles())],
			'industry' => ['nullable', 'string', \Illuminate\Validation\Rule::in(\App\Services\UserProfileService::getIndustries())],
			'primary_purpose' => ['nullable', 'string', \Illuminate\Validation\Rule::in(\App\Services\UserProfileService::getPrimaryPurposes())],
			'team_size' => ['nullable', 'string', \Illuminate\Validation\Rule::in(\App\Services\UserProfileService::getTeamSizes())],
			'marketing_opt_in' => ['nullable', 'boolean'],
			'paypal_account' => 'nullable|email',
			'website'   => 'nullable|url',
			'facebook'   => 'nullable|url',
			'twitter'   => 'nullable|url',
			'instagram'   => 'nullable|url',
			'description' => 'nullable|max:200',
		]);
	} //<--- End Method

	public function profile($slug, Request $request)
	{
		$user  = User::where('username', '=', $slug)
			->whereStatus('active')
			->firstOrFail();

		$isOwner = auth()->check() && auth()->id() == $user->id;
		$isSuperAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('collections'));

		$user->loadCount([
			'images',
			'followers',
			'following',
			'collections' => function ($q) use ($isOwner, $isSuperAdmin) {
				if (!$isOwner && !$isSuperAdmin) {
					$q->where('type', 'public');
				}
			}
		]);
		$title = $user->name ?: $user->username;

		$images = Query::userImages($user->id);

		if ($request->input('page') > $images->lastPage()) {
			abort('404');
		}

		//<<<-- * Redirect the user real name * -->>>
		$uri = request()->path();
		$uriCanonical = $user->username;

		if ($uri != $uriCanonical) {
			return redirect($uriCanonical, 301);
		}

		if (auth()->check()) {
			// Follow Active
			$followActive = Followers::whereFollower(auth()->id())
				->where('following', $user->id)
				->where('status', '1')
				->first();

			if ($followActive) {
				$textFollow   = __('users.following');
				$icoFollow    = '-person-check';
				$activeFollow = 'btnFollowActive';
			} else {
				$textFollow   = __('users.follow');
				$icoFollow    = '-person-plus';
				$activeFollow = '';
			}
		}

		if (request()->ajax()) {
			if (request()->wantsJson()) {
				return response()->json([
					'html' => view('includes.images', ['images' => $images])->render(),
					'hasMore' => $images->hasMorePages(),
					'nextPage' => $images->hasMorePages() ? ($images->currentPage() + 1) : null,
					'total' => $images->total(),
					'count' => $images->count(),
				]);
			}

			return view('includes.images', ['images' => $images])->render() . view('includes.pagination-links', ['images' => $images])->render();
		}

		return view('users.profile', [
			'title' => $title,
			'user' => $user,
			'images' => $images,
			'textFollow' => $textFollow ?? null,
			'icoFollow' => $icoFollow ?? null,
			'activeFollow' => $activeFollow ?? null,
		]);
	} //<--- End Method

	public function followers($slug, Request $request)
	{

		$user  = User::where('username', '=', $slug)->where('status', 'active')->firstOrFail();

		$isOwner = auth()->check() && auth()->id() == $user->id;
		$isSuperAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('collections'));

		$user->loadCount([
			'images',
			'followers',
			'following',
			'collections' => function ($q) use ($isOwner, $isSuperAdmin) {
				if (!$isOwner && !$isSuperAdmin) {
					$q->where('type', 'public');
				}
			}
		]);
		$_title = $user->name ?: $user->username;
		$title  = $_title . ' - ' . __('users.followers');

		if ($user->status == 'suspended') {
			return view('errors.user_suspended');
		}

		$followers = User::where('users.status', 'active')
			->leftjoin('followers', 'users.id', '=', \DB::raw('followers.follower AND followers.status = "1"'))
			->leftjoin('images', 'users.id', '=', \DB::raw('images.user_id AND images.status = "active"'))
			->where('users.status', '=', 'active')
			->where('followers.following', $user->id)
			->groupBy('users.id')
			->orderBy('followers.id', 'DESC')
			->select(
				'users.id',
				'users.username',
				'users.name',
				'users.avatar',
				'users.cover',
				'users.status'
			)
			->with(['images' => function ($query) {
				$query->select('id', 'user_id', 'thumbnail')->orderByDesc('id');
			}])
			->withCount(['images', 'followers'])
			->paginate(10);

		if ($request->input('page') > $followers->lastPage()) {
			abort('404');
		}

		if (request()->ajax()) {
			$html = view('includes.users', ['users' => $followers])->render();
			if (request()->wantsJson() || str_contains((string) request()->header('Accept'), 'application/json')) {
				return response()->json([
					'html' => $html,
					'hasMore' => $followers->hasMorePages(),
					'nextPage' => $followers->hasMorePages() ? ($followers->currentPage() + 1) : null,
					'currentPage' => $followers->currentPage(),
					'total' => $followers->total(),
				]);
			}
			return $html;
		}

		//<<<-- * Redirect the user real name * -->>>
		$uri = request()->path();
		$uriCanonical = $user->username . '/followers';

		if ($uri != $uriCanonical) {
			return redirect($uriCanonical, 301);
		}

		if (auth()->check()) {
			// Follow Active
			$followActive = Followers::whereFollower(auth()->id())
				->where('following', $user->id)
				->where('status', '1')
				->first();

			if ($followActive) {
				$textFollow   = __('users.following');
				$icoFollow    = '-person-check';
				$activeFollow = 'btnFollowActive';
			} else {
				$textFollow   = __('users.follow');
				$icoFollow    = '-person-plus';
				$activeFollow = '';
			}
		}

		return view('users.profile', [
			'title' => $title,
			'followers' => $followers,
			'user' => $user,
			'textFollow' => $textFollow ?? null,
			'icoFollow' => $icoFollow ?? null,
			'activeFollow' => $activeFollow ?? null,

		]);
	} //<--- End Method

	public function following($slug, Request $request)
	{

		$user  = User::where('username', '=', $slug)->where('status', 'active')->firstOrFail();

		$isOwner = auth()->check() && auth()->id() == $user->id;
		$isSuperAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('collections'));

		$user->loadCount([
			'images',
			'followers',
			'following',
			'collections' => function ($q) use ($isOwner, $isSuperAdmin) {
				if (!$isOwner && !$isSuperAdmin) {
					$q->where('type', 'public');
				}
			}
		]);
		$_title = $user->name ?: $user->username;
		$title  = $_title . ' - ' . __('users.following');

		if ($user->status == 'suspended') {
			return view('errors.user_suspended');
		}

		$following = User::where('users.status', 'active')
			->leftjoin('followers', 'users.id', '=', \DB::raw('followers.following AND followers.status = "1"'))
			->leftjoin('images', 'users.id', '=', \DB::raw('images.user_id AND images.status = "active"'))
			->where('users.status', '=', 'active')
			->where('followers.follower', $user->id)
			->groupBy('users.id')
			->orderBy('followers.id', 'DESC')
			->select(
				'users.id',
				'users.username',
				'users.name',
				'users.avatar',
				'users.cover',
				'users.status'
			)
			->with(['images' => function ($query) {
				$query->select('id', 'user_id', 'thumbnail')->orderByDesc('id');
			}])
			->withCount(['images', 'followers'])
			->paginate(10);

		if ($request->input('page') > $following->lastPage()) {
			abort('404');
		}

		if (request()->ajax()) {
			$html = view('includes.users', ['users' => $following])->render();
			if (request()->wantsJson() || str_contains((string) request()->header('Accept'), 'application/json')) {
				return response()->json([
					'html' => $html,
					'hasMore' => $following->hasMorePages(),
					'nextPage' => $following->hasMorePages() ? ($following->currentPage() + 1) : null,
					'currentPage' => $following->currentPage(),
					'total' => $following->total(),
				]);
			}
			return $html;
		}

		//<<<-- * Redirect the user real name * -->>>
		$uri = request()->path();
		$uriCanonical = $user->username . '/following';

		if ($uri != $uriCanonical) {
			return redirect($uriCanonical, 301);
		}

		if (auth()->check()) {
			// Follow Active
			$followActive = Followers::whereFollower(auth()->id())
				->where('following', $user->id)
				->where('status', '1')
				->first();

			if ($followActive) {
				$textFollow   = __('users.following');
				$icoFollow    = '-person-check';
				$activeFollow = 'btnFollowActive';
			} else {
				$textFollow   = __('users.follow');
				$icoFollow    = '-person-plus';
				$activeFollow = '';
			}
		}

		return view('users.profile', [
			'title' => $title,
			'following' => $following,
			'user' => $user,
			'textFollow' => $textFollow ?? null,
			'icoFollow' => $icoFollow ?? null,
			'activeFollow' => $activeFollow ?? null,
		]);
	} //<--- End Method

	public function account()
	{
		$user = auth()->user();
		$profile = $user->profile;
		$completionPercentage = app(\App\Services\UserProfileService::class)->calculateCompletionPercentage($user, $profile);

		return view('users.account', [
			'userProfile' => $profile,
			'completionPercentage' => $completionPercentage,
		]);
	} //<--- End Method

	public function update_account(Request $request)
	{

		$input = $request->all();
		$id    = auth()->user()->id;

		$validator = $this->validator($input, $id);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		$user = User::find($id);
		$user->name        = $input['full_name'];
		$user->email        = trim($input['email']);
		$user->username = $input['username'];
		$user->countries_id    = $input['countries_id'];
		$user->state           = $input['state'] ?? null;
		$user->customer_gstin  = !empty($input['customer_gstin']) ? strtoupper(trim($input['customer_gstin'])) : null;
		if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'company')) {
			$user->company = !empty($input['company']) ? trim($input['company']) : null;
			$user->address = !empty($input['address']) ? trim($input['address']) : null;
			$user->city    = !empty($input['city']) ? trim($input['city']) : null;
			$user->zip     = !empty($input['zip']) ? trim($input['zip']) : null;
		}
		$user->author_exclusive = $input['author_exclusive'] ?? auth()->user()->author_exclusive;
		$user->paypal_account = trim($input['paypal_account']);
		$user->website     = trim(strtolower($input['website']));
		$user->facebook  = trim(strtolower($input['facebook']));
		$user->twitter       = trim(strtolower($input['twitter']));
		$user->instagram  = trim(strtolower($input['instagram']));
		$user->bio = $input['description'];
		$user->two_factor_auth = $input['two_factor_auth'] ?? 'no';
		$user->save();

		if (\Illuminate\Support\Facades\Schema::hasTable('user_profiles')) {
			$clientIp = $request->header('CF-Connecting-IP') ?: $request->ip();
			app(\App\Services\UserProfileService::class)->updateProfile($user, [
				'phone' => $input['phone'] ?? null,
				'job_role' => $input['job_role'] ?? null,
				'industry' => $input['industry'] ?? null,
				'primary_purpose' => $input['primary_purpose'] ?? null,
				'team_size' => $input['team_size'] ?? null,
				'marketing_opt_in' => $request->has('marketing_opt_in') ? (bool) $request->input('marketing_opt_in') : (bool) $user->marketing_opt_in,
			], $clientIp);
		}

		if ($user->country() && !empty($user->country()->country_code)) {
			session()->put('user_country', strtoupper($user->country()->country_code));
		}

		\Session::flash('notification', __('auth.success_update'));

		return redirect('account');
	} //<--- End Method

	public function password()
	{
		return view('users.password');
	} //<--- End Method

	public function update_password(Request $request)
	{

		$input = $request->all();
		$id = auth()->user()->id;

		$validator = Validator::make($input, [
			'old_password' => 'required|min:6',
			'password'     => 'required|min:8',
		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		if (!\Hash::check($input['old_password'], auth()->user()->password)) {
			return redirect('account/password')->with(array('incorrect_pass' => __('misc.password_incorrect')));
		}

		$user = User::find($id);
		$user->password  = \Hash::make($input["password"]);
		$user->save();

		\Session::flash('notification', __('auth.success_update_password'));

		return redirect('account/password');
	} //<--- End Method

	public function delete()
	{
		if (auth()->user()->id == 1) {
			return redirect('account');
		}
		return view('users.delete');
	} //<--- End Method

	public function delete_account()
	{

		$id = auth()->user()->id;
		$user = User::findOrFail($id);

		if ($user->id == 1) {
			return redirect('account');
			exit;
		}

		$this->deleteUser($id);

		return redirect('account');
	} //<--- End Method

	public function notifications()
	{

		$sql = DB::table('notifications')
			->select(DB::raw('
			notifications.id id_noty,
			notifications.type,
			notifications.created_at,
			users.id userId,
			users.username,
			users.name,
			users.avatar,
			images.id,
			images.title
			'))
			->leftjoin('users', 'users.id', '=', DB::raw('notifications.author'))
			->leftjoin('images', 'images.id', '=', DB::raw('notifications.target AND images.status = "active"'))
			->leftjoin('comments', 'comments.images_id', '=', DB::raw('notifications.target
			AND comments.user_id = users.id
			AND comments.images_id = images.id
			AND comments.status = "1"
			'))
			->where('notifications.destination', '=',  auth()->user()->id)
			->where('notifications.trash', '=',  '0')
			->where('users.status', '=',  'active')
			->groupBy('notifications.id')
			->orderBy('notifications.id', 'DESC')
			->paginate(10);

		// Mark seen Notification
		Notifications::where('destination', auth()->user()->id)
			->update(array('status' => '1'));

		return view('users.notifications')->withSql($sql);
	} //<--- End Method

	public function notificationsDelete()
	{

		$notifications = Notifications::where('destination', auth()->user()->id)->get();

		if (isset($notifications)) {
			foreach ($notifications as $notification) {
				$notification->delete();
			}
		}

		return redirect('notifications');
	} //<--- End Method

	public function upload_avatar(Request $request)
	{
		$id = auth()->user()->id;

		$validator = Validator::make($request->all(), [
			'photo' => 'required|mimes:jpg,gif,png,jpe,jpeg|dimensions:min_width=180,min_height=180|max:' . $this->settings->file_size_allowed . '',
		]);

		if ($validator->fails()) {
			return response()->json([
				'success' => false,
				'errors' => $validator->getMessageBag()->toArray(),
			]);
		}

		// PATHS
		$path = config('path.avatar');

		//<--- HASFILE PHOTO
		if ($request->hasFile('photo')) {

			$photo     = $request->file('photo');
			$extension = $request->file('photo')->getClientOriginalExtension();
			$avatar    = strtolower(auth()->user()->username . '-' . auth()->user()->id . time() . str_random(10) . '.' . $extension);

			$imgAvatar  = Image::make($photo)->orientate()->fit(180, 180, function ($constraint) {
				$constraint->aspectRatio();
				$constraint->upsize();
			})->encode($extension);

			// Copy folder
			Storage::put($path . $avatar, $imgAvatar, 'public');

			//<<<-- Delete old image -->>>/
			if (auth()->user()->avatar != $this->settings->avatar) {
				Storage::delete(config('path.avatar') . auth()->user()->avatar);
			}

			// Update Database
			User::where('id', auth()->user()->id)->update(['avatar' => $avatar]);

			return response()->json([
				'success' => true,
				'avatar' => Storage::url($path . $avatar),
			]);
		} //<--- HASFILE PHOTO
	} //<--- End Method Avatar

	public function upload_cover(Request $request)
	{
		$settings  = AdminSettings::first();
		$id = auth()->user()->id;

		$validator = Validator::make($request->all(), [
			'photo' => 'required|mimes:jpg,gif,png,jpe,jpeg|dimensions:min_width=800,min_height=600|max:' . $settings->file_size_allowed . '',
		]);

		if ($validator->fails()) {
			return response()->json([
				'success' => false,
				'errors' => $validator->getMessageBag()->toArray(),
			]);
		}

		// PATHS
		$path = config('path.cover');

		//<--- HASFILE PHOTO
		if ($request->hasFile('photo')) {

			$photo       = $request->file('photo');
			$widthHeight = getimagesize($photo);
			$extension   = $photo->getClientOriginalExtension();
			$cover       = strtolower(auth()->user()->username . '-' . auth()->user()->id . time() . str_random(10) . '.' . $extension);

			//=============== Image Large =================//
			$width     = $widthHeight[0];
			$height    = $widthHeight[1];
			$max_width = '1500';

			if ($width < $height) {
				$max_width = '800';
			}

			if ($width > $max_width) {
				$coverScale = $max_width / $width;
			} else {
				$coverScale = 1;
			}

			$scale    = $coverScale;
			$widthCover = ceil($width * $scale);

			$imgCover = Image::make($photo)->orientate()->resize($widthCover, null, function ($constraint) {
				$constraint->aspectRatio();
				$constraint->upsize();
			})->encode($extension);

			// Copy folder
			Storage::put($path . $cover, $imgCover, 'public');

			//<<<-- Delete old image -->>>/
			if (auth()->user()->cover != $this->settings->cover) {
				Storage::delete(config('path.cover') . auth()->user()->cover);
			} //<--- IF FILE EXISTS #1

			// Update Database
			User::where('id', auth()->user()->id)->update(['cover' => $cover]);

			return response()->json([
				'success' => true,
				'cover' => Storage::url($path . $cover),
			]);
		} //<--- HASFILE PHOTO
	} //<--- End Method Cover

	public function userLikes(Request $request)
	{

		$title = __('users.likes') . ' - ';

		$images = Images::where('images.status', 'active')
			->leftjoin('likes', 'images.id', '=', \DB::raw('likes.images_id AND likes.status = "1"'))
			->where('likes.user_id', auth()->user()->id)
			->groupBy('images.id')
			->orderBy('likes.id', 'DESC')
			->selectFieldsRelation()
			->paginate($this->settings->result_request);

		if ($request->input('page') > $images->lastPage()) {
			abort('404');
		}

		if (request()->ajax()) {
			$html = view('includes.images', ['images' => $images])->render();
			if (request()->wantsJson() || str_contains((string) request()->header('Accept'), 'application/json')) {
				return response()->json([
					'html' => $html,
					'hasMore' => $images->hasMorePages(),
					'nextPage' => $images->hasMorePages() ? ($images->currentPage() + 1) : null,
					'currentPage' => $images->currentPage(),
					'total' => $images->total(),
				]);
			}
			return $html;
		}

		return view('users.likes', ['title' => $title, 'images' => $images]);
	} //<--- End Method

	public function followingFeed(Request $request)
	{

		$title = __('misc.feed') . ' - ';

		$images = Images::leftjoin('followers', 'images.user_id', '=', \DB::raw('followers.following AND followers.status = "1"'))
			->where('images.status', 'active')
			->where('followers.follower', '=', auth()->user()->id)
			->groupBy('images.id')
			->orderBy('images.id', 'desc')
			->selectFieldsRelation()
			->paginate($this->settings->result_request);

		if ($request->input('page') > $images->lastPage()) {
			abort('404');
		}

		if (request()->ajax()) {
			$html = view('includes.images', ['images' => $images])->render();
			if (request()->wantsJson() || str_contains((string) request()->header('Accept'), 'application/json')) {
				return response()->json([
					'html' => $html,
					'hasMore' => $images->hasMorePages(),
					'nextPage' => $images->hasMorePages() ? ($images->currentPage() + 1) : null,
					'currentPage' => $images->currentPage(),
					'total' => $images->total(),
				]);
			}
			return $html;
		}

		return view('users.feed', ['title' => $title, 'images' => $images]);
	} //<--- End Method

	public function collections($slug, Request $request)
	{
		$user  = User::where('username', '=', $slug)->where('status', 'active')->firstOrFail();

		$isOwner = auth()->check() && auth()->id() == $user->id;
		$isSuperAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('collections'));

		$user->loadCount([
			'images',
			'followers',
			'following',
			'collections' => function ($q) use ($isOwner, $isSuperAdmin) {
				if (!$isOwner && !$isSuperAdmin) {
					$q->where('type', 'public');
				}
			}
		]);
		$_title = $user->name ?: $user->username;
		$title  = $_title . ' - ' . __('misc.collections');

		if ($user->status == 'suspended') {
			return view('errors.user_suspended');
		}

		$isOwner = auth()->check() && auth()->id() == $user->id;
		$isSuperAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('collections'));

		$collections = Collections::where('user_id', $user->id)
			->when(!$isOwner && !$isSuperAdmin, function ($query) {
				$query->where('type', 'public');
			})
			->orderBy('id', 'desc')
			->with(['collectionImages' => fn($q) =>
				$q->with(['stockCollection', 'images'])
			   , 'creator'])
			->paginate(config('settings.result_request'));

		if ($request->input('page') > $collections->lastPage()) {
			abort('404');
		}

		if (request()->ajax()) {
			$html = view('includes.collections-grid', ['data' => $collections])->render();
			if (request()->wantsJson() || str_contains((string) request()->header('Accept'), 'application/json')) {
				return response()->json([
					'html' => $html,
					'hasMore' => $collections->hasMorePages(),
					'nextPage' => $collections->hasMorePages() ? ($collections->currentPage() + 1) : null,
					'currentPage' => $collections->currentPage(),
					'total' => $collections->total(),
				]);
			}
			return $html;
		}

		//<<<-- * Redirect the user real name * -->>>
		$uri = request()->path();
		$uriCanonical = $user->username . '/collections';

		if ($uri != $uriCanonical) {
			return redirect($uriCanonical, 301);
		}

		if (auth()->check()) {
			// Follow Active
			$followActive = Followers::whereFollower(auth()->id())
				->where('following', $user->id)
				->where('status', '1')
				->first();

			if ($followActive) {
				$textFollow   = __('users.following');
				$icoFollow    = '-person-check';
				$activeFollow = 'btnFollowActive';
			} else {
				$textFollow   = __('users.follow');
				$icoFollow    = '-person-plus';
				$activeFollow = '';
			}
		}

		return view('users.profile', [
			'title' => $title,
			'collections' => $collections,
			'user' => $user,
			'textFollow' => $textFollow ?? null,
			'icoFollow' => $icoFollow ?? null,
			'activeFollow' => $activeFollow ?? null,
		]);
	} //<--- End Method

	public function collectionDetail(Request $request)
	{

		$collectionData = Collections::where('id', $request->id)->firstOrFail();

		$user = User::find($collectionData->user_id);

		$isSuperAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('collections'));

		$images = Images::whereIn('id', function ($q) use ($request) {
			$q->select('images_id')->from('collections_images')->where('collections_id', $request->id);
		})
			->when(!$isSuperAdmin, function ($query) {
				$query->where('status', 'active');
			})
			->orderBy('id', 'desc')
			->with(['author', 'category', 'stock'])
			->paginate(config('settings.result_request'));

		$title = __('misc.collection') . ' - ' . $collectionData->title . ' -';

		if ($request->input('page') > $images->lastPage()) {
			abort('404');
		}

		if (request()->ajax()) {
			$html = view('includes.images', ['images' => $images])->render();
			if (request()->wantsJson() || str_contains((string) request()->header('Accept'), 'application/json')) {
				return response()->json([
					'html' => $html,
					'hasMore' => $images->hasMorePages(),
					'nextPage' => $images->hasMorePages() ? ($images->currentPage() + 1) : null,
					'currentPage' => $images->currentPage(),
					'total' => $images->total(),
				]);
			}
			return $html;
		}

		if (
			$collectionData->type == 'private' && !$isSuperAdmin && (
				(auth()->check() && auth()->user()->id != $collectionData->user_id)
				|| auth()->guest()
			)
		) {
			abort('404');
		}

		$slugUrl = str_slug($collectionData->title);

		if ($slugUrl  == '') {
			$slugUrl  = '';
		} else {
			$slugUrl  = '/' . $slugUrl;
		}

		//<<<-- * Redirect the user real name * -->>>
		$uri = request()->path();
		$username = $user ? $user->username : 'user';
		$uriCanonical = $username . '/collection/' . $collectionData->id . $slugUrl;

		if ($uri != $uriCanonical) {
			return redirect($uriCanonical, 301);
		}

		return view('users.collection-detail', [
			'title' => $title,
			'images' => $images,
			'collectionData' => $collectionData,
			'user' => $user
		]);
	} //<--- End Method

	public function report(Request $request)
	{

		$data = UsersReported::firstOrNew(['user_id' => auth()->user()->id, 'id_reported' => $request->id]);

		if ($data->exists) {
			\Session::flash('noty_error', 'error');
			return redirect()->back();
		} else {

			$data->reason = $request->reason;
			$data->save();
			\Session::flash('noty_success', 'success');
			return redirect()->back();
		}
	} //<--- End Method

	public function photosPending(Request $request)
	{

		$images = Images::where('user_id', auth()->user()->id)->where('status', 'pending')->paginate($this->settings->result_request);

		if ($request->input('page') > $images->lastPage()) {
			abort('404');
		}

		return view('users.photos-pending', ['images' => $images]);
	} //<--- End Method

	public function invoice($id)
	{
		$data = Invoices::whereId($id)
			->whereStatus('paid')
			->firstOrFail();

		if ($data->user_id != auth()->id() && ! auth()->user()->isSuperAdmin()) {
			abort(404);
		}

		// Backward compatibility & dynamic fallback
		if (empty($data->tax_type)) {
			// If legacy invoice has specific old Stripe tax rates, preserve them
			if (!empty($data->taxes)) {
				$taxes = TaxRates::whereIn('id', collect(explode('_', $data->taxes)))->get();
				$totalTaxes = ($data->amount * $taxes->sum('percentage') / 100);
				$totalAmount = ($data->amount + $data->transaction_fee + $totalTaxes);
				$isGstInvoice = false;
			} else {
				$settings = AdminSettings::first();
				if (!empty($settings->gstin)) {
					$gst = \App\Services\TaxService::calculateGst((float)$data->amount, $data->user(), $data->currency, true);
					$data->taxable_amount = $gst['taxable_amount'];
					$data->gst_rate = $gst['gst_rate'];
					$data->cgst_rate = $gst['cgst_rate'];
					$data->cgst_amount = $gst['cgst_amount'];
					$data->sgst_rate = $gst['sgst_rate'];
					$data->sgst_amount = $gst['sgst_amount'];
					$data->igst_rate = $gst['igst_rate'];
					$data->igst_amount = $gst['igst_amount'];
					$data->total_tax_amount = $gst['total_tax_amount'];
					$data->total_amount = $gst['total_amount'];
					$data->tax_type = $gst['tax_type'];
					$data->tax_details = $gst['tax_details'];

					$taxes = collect();
					$totalTaxes = $gst['total_tax_amount'];
					$totalAmount = $gst['total_amount'] + ($data->transaction_fee ?? 0);
					$isGstInvoice = true;
				} else {
					$taxes = collect();
					$totalTaxes = 0;
					$totalAmount = ($data->amount + ($data->transaction_fee ?? 0));
					$isGstInvoice = false;
				}
			}
		} else {
			$taxes = collect();
			$totalTaxes = $data->total_tax_amount;
			$totalAmount = $data->total_amount ?: ($data->taxable_amount + $data->total_tax_amount + $data->transaction_fee);
			$isGstInvoice = true;
		}

		return view('users.invoice', [
			'data' => $data,
			'amount' => $data->taxable_amount !== null ? $data->taxable_amount : $data->amount,
			'subtotal' => $data->taxable_amount !== null ? $data->taxable_amount : $data->amount,
			'percentageApplied' => $data->percentage_applied,
			'transactionFee' => $data->transaction_fee,
			'totalAmount' => $totalAmount,
			'totalTaxes' => $totalTaxes,
			'taxes' => $taxes,
			'isGstInvoice' => $isGstInvoice,
		]);
	}

	public function myReferrals()
	{
		$transactions = ReferralTransactions::whereReferredBy(auth()->id())
			->orderBy('id', 'desc')
			->paginate(20);

		return view('users.referrals', ['transactions' => $transactions]);
	} //<--- End Method

	public function subscription()
	{
		$subscription  = auth()->user()->getSubscription() ?: auth()->user()->mySubscription()->where('is_test', false)->latest()->first();
		$subscriptions = auth()->user()->mySubscription()->where('is_test', false)->latest()->paginate(10);

		return view('users.subscription')->with([
			'subscription' => $subscription,
			'subscriptions' => $subscriptions
		]);
	}
}
