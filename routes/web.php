<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PlansController;
use App\Http\Controllers\ImagesController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\UpgradeController;
use App\Http\Controllers\AddFundsController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\TaxRatesController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BulkUploadController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\InstallScriptController;
use App\Http\Controllers\StripeConnectController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StripeWebHookController;
use App\Http\Controllers\SubscriptionsController;
use App\Http\Controllers\TwoFactorAuthController;
use App\Http\Controllers\CountriesStatesController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\RolesAndPermissionsController;
use App\Http\Controllers\TestimonialsController;
use App\Http\Controllers\ClientLogosController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\RedirectsController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\AdminFaqController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\HireController;
use App\Http\Controllers\AdminHireController;
use App\Http\Controllers\NewsletterController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
 |-----------------------------------
 | Index
 |--------- -------------------------
 */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('home', function() {
	return redirect('/', 301);
});

/*
 |-----------------------------------
 | Images Sections
 |--------- -------------------------
 */
Route::get('latest', [HomeController::class, 'latest']);
Route::get('featured', [HomeController::class, 'featured']);
Route::get('popular', [HomeController::class, 'popular']);
Route::get('most/commented', [HomeController::class, 'commented']);
Route::get('most/viewed', [HomeController::class, 'viewed']);
Route::get('most/downloads', [HomeController::class, 'downloads']);
Route::get('most/copied', [HomeController::class, 'copied']);
Route::get('prompts/free', [HomeController::class, 'free'])->name('prompts_free');
Route::get('prompts/premium', [HomeController::class, 'premium'])->name('prompts_premium');
Route::get('photos/premium', function (\Illuminate\Http\Request $request) {
	$queryString = $request->getQueryString();
	$target = 'prompts/premium' . ($queryString ? '?' . $queryString : '');
	return redirect($target, 301);
});
Route::get('explore/vectors', [HomeController::class, 'vectors']);
Route::post('prompt/copy/{id}', [ImagesController::class, 'copyPrompt']);
Route::post('analytics/ping', [AnalyticsController::class, 'ping']);
Route::post('analytics/event', [AnalyticsController::class, 'clientEvent']);

/*
 |-----------------------------------
 | Custom AI Photoshoots "Hire Us" Service
 |-----------------------------------
 */
Route::get('hire', [HireController::class, 'index'])->name('hire');
Route::post('hire/inquiry', [HireController::class, 'storeInquiry'])->name('hire.inquiry');

/*
 |-----------------------------------
 | Authentication
 |--------- -------------------------
 */
 // Authentication Routes.
 Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
 Route::post('login', [LoginController::class, 'login']);
 Route::get('logout', [LoginController::class, 'logout']);

 // Registration Routes.
 Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
 Route::post('register', [RegisterController::class, 'register']);
 Route::get('register/verify', [RegisterController::class, 'showVerificationNotice'])->name('register.verify');
 Route::post('register/verify/resend', [RegisterController::class, 'resendVerification'])->name('register.verify.resend');

 // Password Reset Routes.
 Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
 Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
 Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
 Route::post('password/reset', [ResetPasswordController::class, 'reset']);

/*
 |-----------------------------------
 | Social Login
 |--------- -------------------------
 */
Route::group(['middleware' => 'guest'], function() {
	Route::get('oauth/{provider}', [SocialAuthController::class, 'redirect'])->where('provider', '(facebook|google|twitter)$');
	Route::get('oauth/{provider}/callback', [SocialAuthController::class, 'callback'])->where('provider', '(facebook|google|twitter)$');
	Route::post('oauth/google/one-tap', [SocialAuthController::class, 'oneTap']);
});//<--- End Group guest

/*
 |
 |-----------------------------------
 | Default Sections
 |--------- -------------------------
 */

// Members
Route::get('members',[HomeController::class, 'members']);

 // Directory / Resource Index
 Route::get('directory', [DirectoryController::class, 'index'])->name('directory');

 // Categories
 Route::get('categories',[HomeController::class, 'categories']);

 // Photoshoots
 Route::get('photoshoots', [HomeController::class, 'photoshoots'])->name('photoshoots.index');
 Route::get('photoshoots/{slug}', [HomeController::class, 'photoshootDetail'])->name('photoshoots.detail');

 // Prompts Directory & Collection Showcase (Programmatic SEO)
 Route::get('prompts', [\App\Http\Controllers\PromptsDirectoryController::class, 'index'])->name('prompts.index');
 Route::get('prompts/{slug}', [\App\Http\Controllers\PromptsDirectoryController::class, 'show'])->where('slug', '^(?!free$|premium$).*$')->name('prompts.show');

 // AI Skills Library
 Route::get('skills', [\App\Http\Controllers\SkillsController::class, 'index'])->name('skills.index');
 Route::post('skills/feedback', [\App\Http\Controllers\SkillsController::class, 'feedback'])->name('skills.feedback');
 Route::get('skills/ajax/quick-view/{id}', [\App\Http\Controllers\SkillsController::class, 'quickView'])
    ->middleware('throttle:ajax')
    ->name('skills.quick_view');
 Route::get('skills/{slug}/download', [\App\Http\Controllers\SkillsDownloadController::class, 'download'])->name('skills.download');
 Route::get('skills/{slug}', [\App\Http\Controllers\SkillsController::class, 'show'])->name('skills.show');

 // Pricing
 Route::get('pricing',[HomeController::class, 'pricing']);

//<---- Categories List
Route::get('category/{slug}',[HomeController::class, 'category']);
Route::get('category/{slug}/{subcategory}', [HomeController::class, 'subcategory']);

//<---- AI Models List & Detail
Route::get('ai-models', [HomeController::class, 'aiModels'])->name('ai-models');
Route::get('ai-model/{slug}', [HomeController::class, 'aiModelDetail'])->name('ai-model.detail');

//<---- Tags
Route::get('tags',[HomeController::class, 'tags']);
Route::get('tags/{tags}',[HomeController::class, 'tagsShow']);

// Collections
Route::get('collections',[HomeController::class, 'collections']);

// Collections Detail
Route::get('{user}/collection/{id}/{slug?}',[UserController::class, 'collectionDetail']);

// Cameras
Route::get('cameras/{cameras}',[HomeController::class, 'cameras']);

// Colors
Route::get('colors/{colors}',[HomeController::class, 'colors']);

// Search
Route::get('search', [HomeController::class, 'getSearch'])->middleware('throttle:search');

// Prompt Details & Legacy /photo/ Migration Handling
Route::get('prompt/{slug}',[ImagesController::class, 'show'])->name('prompt.show');
Route::get('prompt/{id}/{slug?}',[ImagesController::class, 'showLegacyRedirect'])->where('id', '[0-9]+');
Route::get('photo/{id}/{slug?}',[ImagesController::class, 'showLegacyRedirect'])->where('id', '[0-9]+');
Route::get('photo/{slug?}',[ImagesController::class, 'showLegacySlugRedirect'])->where('slug', '.*');

// Logout
Route::get('/logout',[LoginController::class, 'logout']);
Route::get('contact',[HomeController::class, 'contact']);
Route::post('contact',[HomeController::class, 'contactStore']);

// FAQ
Route::get('frequently-asked-questions', [FaqController::class, 'index'])->name('faq');
Route::get('faq', [FaqController::class, 'faqRedirect']);

// Blog System
Route::get('blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('blog/category/{slug}', [\App\Http\Controllers\BlogController::class, 'category'])->name('blog.category');
Route::get('blog/tag/{slug}', [\App\Http\Controllers\BlogController::class, 'tag'])->name('blog.tag');
Route::get('blog/preview/{token}', [\App\Http\Controllers\BlogController::class, 'preview'])->name('blog.preview');
Route::get('blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// SEO Landing Pages & Prompt Guides System
Route::get('guides/preview/{token}', [\App\Http\Controllers\SeoLandingPageController::class, 'preview'])->name('guides.preview');
Route::get('guides/{slug}', [\App\Http\Controllers\SeoLandingPageController::class, 'show'])->name('guides.show');

// Centralized CMS Verticals (Use Cases, Industries, Products, Garments, Marketplaces, Platform Ads)
Route::get('{prefix}/preview/{token}', [\App\Http\Controllers\CmsPageController::class, 'preview'])
    ->where('prefix', 'use-case|industry|product|garment|marketplace|platform-ai-ads')
    ->name('cms.preview');

Route::get('{prefix}/{slug}', [\App\Http\Controllers\CmsPageController::class, 'showDetail'])
    ->where('prefix', 'use-case|industry|product|garment|marketplace|platform-ai-ads')
    ->name('cms.detail');

Route::get('{prefix}', [\App\Http\Controllers\CmsPageController::class, 'showHub'])
    ->where('prefix', 'use-case|industry|product|garment|marketplace|platform-ai-ads')
    ->name('cms.hub');

/*
 |--------------------------------------------------------------------------
 | Newsletter & Double Opt-in Routes
 |--------------------------------------------------------------------------
 */
Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('newsletter/confirm/{token}', [NewsletterController::class, 'confirm'])->name('newsletter.confirm');
Route::match(['get', 'post'], 'newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

/*
 |--------------------------------------------------------------------------
 | Public Email Tracking Routes (Open pixel & Click redirect)
 |--------------------------------------------------------------------------
 */
Route::get('email/track/open/{token}', [\App\Http\Controllers\EmailTrackingController::class, 'trackOpen'])->name('email.track.open');
Route::get('email/track/click/{token}', [\App\Http\Controllers\EmailTrackingController::class, 'trackClick'])->name('email.track.click');

/*
 |
 |-----------------------------------
 | Verify Account
 |--------- -------------------------
 */
Route::get('verify/account/{confirmation_code}', [HomeController::class, 'getVerifyAccount'])->where('confirmation_code','[A-Za-z0-9]+');

/*
 |
 |------------------------
 | Pages Static Custom
 |--------- --------------
 */
 Route::get('page/{page}',[PagesController::class, 'show'])->where('page','[^/]*' );

 /*
 |
/*
 |--------------------------------------------------------------------------
 | Sitemaps (Segmented Master Index + Child Sitemaps)
 |--------------------------------------------------------------------------
 */
// Stateless sitemap routes (sitemap_index.xml, sitemap-*.xml) are registered in RouteServiceProvider.

// Legacy Sitemap Endpoint Consolidation (301 Permanent Redirect)
Route::get('sitemaps.xml', fn() => redirect('sitemap_index.xml', 301));
Route::get('sitemap.xml', fn() => redirect('sitemap_index.xml', 301));
Route::get('sitemaps-main.xml', fn() => redirect('sitemap_index.xml', 301));
Route::get('sitemaps-media.xml', fn() => redirect('sitemap_index.xml', 301));
Route::get('sitemaps-prompts-{page}.xml', fn() => redirect('sitemap_index.xml', 301))->where('page', '[0-9]+');

/*
 |
 |-----------------------------------
 | Ajax Request
 |--------- -------------------------
 */
Route::middleware('throttle:ajax')->group(function () {
	Route::post('ajax/like', [AjaxController::class, 'like']);
	Route::post('ajax/follow', [AjaxController::class, 'follow']);
	Route::get('ajax/notifications', [AjaxController::class, 'notifications']);
	Route::get('ajax/users', [AjaxController::class, 'users']);
	Route::get('ajax/search', [AjaxController::class, 'search']);
	Route::get('ajax/latest', [AjaxController::class, 'latest']);
	Route::get('ajax/featured', [AjaxController::class, 'featured']);
	Route::get('ajax/popular', [AjaxController::class, 'popular']);
	Route::get('ajax/commented', [AjaxController::class, 'commented']);
	Route::get('ajax/viewed', [AjaxController::class, 'viewed']);
	Route::get('ajax/downloads', [AjaxController::class, 'downloads']);
	Route::get('ajax/copied', [AjaxController::class, 'copied']);
	Route::get('ajax/category', [AjaxController::class, 'category']);
	Route::get('ajax/tags', [AjaxController::class, 'tags']);
	Route::get('ajax/cameras', [AjaxController::class, 'camera']);
	Route::get('ajax/colors', [AjaxController::class, 'colors']);
	Route::get('ajax/user/images', [AjaxController::class, 'userImages']);
	Route::get('ajax/comments', [AjaxController::class, 'comments']);
	Route::get('ajax/premium', [AjaxController::class, 'premium']);
});

/*
 |
 |-----------------------------------
 | User Views LOGGED
 |--------- -------------------------
 */
Route::group(['middleware' => 'auth'], function() {

	//<---- Upload
	 Route::get('upload',[ImagesController::class, 'showUpload']);
	 Route::post('upload',[ImagesController::class, 'create']);

	//<---- Bulk Upload
	Route::get('bulk-upload', [BulkUploadController::class, 'bulkUpload'])->name('bulk_upload');
	Route::post('bulk-upload', [BulkUploadController::class, 'bulkUploadStore']);
	Route::get('bulk-upload/template', [BulkUploadController::class, 'downloadTemplate']);
	Route::post('bulk-upload/failed-rows', [BulkUploadController::class, 'downloadFailedRows']);
	Route::get('ajax/photoshoots/search', [BulkUploadController::class, 'searchPhotoshoots']);

	// Edit Photo
	Route::get('edit/photo/{id}',[ImagesController::class, 'edit']);
	Route::post('update/photo',[ImagesController::class, 'update']);

	// Delete Photo 6
	Route::post('delete/photo/{id}',[ImagesController::class, 'destroy']);

	// Get Subcategories
	Route::post('get/subcategories', [ImagesController::class, 'getSubcategories']);

	// Account Settings
	Route::get('account',[UserController::class, 'account']);
	Route::post('account',[UserController::class, 'update_account']);

	// Profile Completion & Lead Nurturing Details
	Route::get('account/complete-profile', [UserProfileController::class, 'show'])->name('profile.complete.show');
	Route::post('account/complete-profile', [UserProfileController::class, 'store'])->name('profile.complete.store');
	Route::post('account/complete-profile/dismiss', [UserProfileController::class, 'dismiss'])->name('profile.complete.dismiss');

	// Password
	Route::get('account/password',[UserController::class, 'password']);
	Route::post('account/password',[UserController::class, 'update_password']);

	// Delete Account
	Route::get('account/delete',[UserController::class, 'delete']);
	Route::post('account/delete',[UserController::class, 'delete_account']);

	// Upload Avatar
	Route::post('upload/avatar',[UserController::class, 'upload_avatar']);

	// Upload Cover
	Route::post('upload/cover',[UserController::class, 'upload_cover']);

	// Likes
	Route::get('likes',[UserController::class, 'userLikes']);

	// Feed
	Route::get('feed',[UserController::class, 'followingFeed']);

	// Photos Pending
	Route::get('photos/pending',[UserController::class, 'photosPending']);

	// Notifications
	Route::get('notifications',[UserController::class, 'notifications']);
	Route::get('notifications/delete',[UserController::class, 'notificationsDelete']);



	// Report Photo
	Route::post('report/photo',[ImagesController::class, 'report']);

	// Report User
	Route::post('report/user',[UserController::class, 'report']);

	// Collections
	Route::post('collection/store',[CollectionController::class, 'store']);

	// Collection Edit
	Route::post('collection/edit',[CollectionController::class, 'edit']);

	// Collectin Delete
	Route::get('collection/delete/{id}',[CollectionController::class, 'destroy']);

	// Add Image to Collection
	Route::get('collection/{id}/i/{image}', [CollectionController::class, 'addImageCollection'])->where(array( 'id' => '[0-9]+','image' => '[0-9]+'));

	// Comments
	Route::post('comment/store',[CommentsController::class, 'store']);

	// Comments Delete
	Route::post('comment/delete',[CommentsController::class, 'destroy']);

	// Comment Like
	Route::post('comment/like',[CommentsController::class, 'like']);

	//======= DASHBOARD ================//
	// Dashboard
	Route::get('user/dashboard',[DashboardController::class, 'dashboard']);

	// Photos
	Route::get('user/dashboard/photos',[DashboardController::class, 'photos']);

	// Sales
	Route::get('user/dashboard/sales',[DashboardController::class, 'sales']);

	// Purchases
	Route::get('user/dashboard/purchases',[DashboardController::class, 'purchases']);

	// Deposits
	Route::get('user/dashboard/deposits',[DashboardController::class, 'deposits']);

	// Add Funds
	Route::get('user/dashboard/add/funds',[DashboardController::class, 'addFunds']);
	Route::post('user/dashboard/add/funds',[AddFundsController::class, 'send']);

	// Withdrawals
	Route::get('user/dashboard/withdrawals',[DashboardController::class, 'showWithdrawal']);

	// Request withdrawal
	Route::post('request/withdrawal',[DashboardController::class, 'withdrawal']);

	Route::get('user/dashboard/withdrawals/configure',[DashboardController::class, 'withdrawalsConfigureView']);

	Route::post('user/withdrawals/configure/{type}',[DashboardController::class, 'withdrawalConfigure']);

	Route::post('delete/withdrawal/{id}',[DashboardController::class, 'withdrawalDelete']);

	// Download Photo by creator
	Route::post('purchase/stock/{token_id}',[ImagesController::class, 'purchase']);

	// Download Photo by Subscription
	Route::match(['get', 'post'], 'subscription/stock/{token_id}', [ImagesController::class, 'subscriptionDownload']);

	// Purchase Photo
	Route::post('buy/stock/{token}',[CheckoutController::class, 'send']);

	// Stripe Connect
	Route::get('stripe/connect', [StripeConnectController::class, 'redirectToStripe'])->name('redirect.stripe');
	Route::get('connect/{token}', [StripeConnectController::class, 'saveStripeAccount'])->name('save.stripe');

	// Subscription
	Route::post('buy/subscription',[SubscriptionsController::class, 'buy']);

	// Razorpay Routes
	Route::get('payment/razorpay/subscription', [\App\Http\Controllers\RazorpayController::class, 'showSubscription'])->name('razorpay.subscription');
	Route::post('razorpay/subscription/process', [\App\Http\Controllers\RazorpayController::class, 'processSubscription']);

	// Account Subscription
	Route::get('account/subscription',[UserController::class, 'subscription']);
	Route::get('buy/subscription/success',[SubscriptionsController::class, 'success'])->name('success.subscription');
	Route::post('account/subscription/cancel',[SubscriptionsController::class, 'cancel']);

});//<------ End User Views LOGGED

// See all Comments Likes
	Route::post('comments/likes',[CommentsController::class, 'getLikes']);

/*
 |
 |-----------------------------------
 | User Views
 |--------- -------------------------
 */

//<----------- USERS VIEWS ---------->>>

// Downloads Images
Route::group(['middleware' => 'downloads'], function() {
	Route::match(['get', 'post'], 'download/stock/{token_id}', [ImagesController::class, 'download']);
});


/*
 |
 |-----------------------------------
 | Profile User
 |-----------------------------------
 */

Route::get('{slug}', [UserController::class, 'profile'])->where('slug','[A-Za-z0-9\_-]+')->name('profile');
Route::get('{slug}/followers', [UserController::class, 'followers'])->where('slug','[A-Za-z0-9\_-]+')->name('profile.followers');
Route::get('{slug}/following', [UserController::class, 'following'])->where('slug','[A-Za-z0-9\_-]+')->name('profile.following');
Route::get('{slug}/collections', [UserController::class, 'collections'])->where('slug','[A-Za-z0-9\_-]+')->name('profile.collections');

/*
 |
 |-----------------------------------
 | Admin Panel
 |--------- -------------------------
 */
Route::group(['middleware' => 'role'], function() {

	// Upgrades
	Route::get('update/{version}',[UpgradeController::class, 'update']);

	// Dashboard
	Route::get('panel/admin',[AdminController::class, 'dashboard'])->name('dashboard');

	// Analytics
	Route::get('panel/admin/analytics', [AnalyticsController::class, 'overview'])->name('analytics');
	Route::get('panel/admin/analytics/live', [AnalyticsController::class, 'live'])->name('analytics');
	Route::get('panel/admin/analytics/live-data', [AnalyticsController::class, 'liveData'])->name('analytics');
	Route::get('panel/admin/analytics/traffic', [AnalyticsController::class, 'traffic'])->name('analytics');
	Route::get('panel/admin/analytics/searches', [AnalyticsController::class, 'searches'])->name('analytics');
	Route::get('panel/admin/analytics/prompts', [AnalyticsController::class, 'prompts'])->name('analytics');
	Route::get('panel/admin/analytics/funnel', [AnalyticsController::class, 'funnel'])->name('analytics');
	Route::get('panel/admin/analytics/users', [AnalyticsController::class, 'users'])->name('analytics');
	Route::get('panel/admin/analytics/database', [AnalyticsController::class, 'database'])->name('analytics');
	Route::get('panel/admin/analytics/export/{table}', [AnalyticsController::class, 'exportCsv'])->name('analytics.export');
	Route::post('panel/admin/analytics/truncate/{table}', [AnalyticsController::class, 'truncateTable'])->name('analytics.truncate');

	// Categories
	Route::get('panel/admin/categories',[AdminController::class, 'categories'])->name('categories');
	Route::get('panel/admin/categories/listing-settings',[AdminController::class, 'categoriesListingSettings'])->name('categories.listing_settings');
	Route::post('panel/admin/categories/listing-settings',[AdminController::class, 'saveCategoriesListingSettings']);
	Route::get('panel/admin/categories/add',[AdminController::class, 'addCategories'])->name('categories');
	Route::post('panel/admin/categories/add',[AdminController::class, 'storeCategories']);
	Route::get('panel/admin/categories/edit/{id}',[AdminController::class, 'editCategories'])->name('categories');
	Route::post('panel/admin/categories/update',[AdminController::class, 'updateCategories']);
	Route::post('panel/admin/categories/delete/{id}',[AdminController::class, 'deleteCategories']);

	// Subcategories
	Route::get('panel/admin/subcategories',[AdminController::class, 'subcategories'])->name('categories');
	Route::get('panel/admin/subcategories/add',[AdminController::class, 'addSubcategories'])->name('categories');
	Route::post('panel/admin/subcategories/add',[AdminController::class, 'storeSubcategories']);
	Route::get('panel/admin/subcategories/edit/{id}',[AdminController::class, 'editSubcategories'])->name('categories');
	Route::post('panel/admin/subcategories/update',[AdminController::class, 'updateSubcategories']);
	Route::post('panel/admin/subcategories/delete/{id}',[AdminController::class, 'deleteSubcategories']);

	// Settings
	Route::get('panel/admin/settings',[AdminController::class, 'settings'])->name('general_settings');
	Route::post('panel/admin/settings',[AdminController::class, 'saveSettings']);
	

	// Limits
	Route::get('panel/admin/settings/limits',[AdminController::class, 'settingsLimits'])->name('general_settings');
	Route::post('panel/admin/settings/limits',[AdminController::class, 'saveSettingsLimits']);

	// SEO Settings
	Route::get('panel/admin/settings/seo', [AdminController::class, 'seoSettings'])->name('general_settings');
	Route::get('panel/admin/settings/seo/edit/{id}', [AdminController::class, 'editSeoPage'])->name('general_settings');
	Route::post('panel/admin/settings/seo/update/{id}', [AdminController::class, 'updateSeoPage']);
	Route::post('panel/admin/settings/seo/patterns', [AdminController::class, 'updateSeoPatterns']);

	Route::view('panel/admin/announcements','admin.announcements')->name('announcements');
	Route::post('panel/admin/announcements', [AdminController::class, 'storeAnnouncements']);

	// Photoshoots
	Route::get('panel/admin/photoshoots', [AdminController::class, 'photoshoots'])->name('photoshoots');
	Route::get('panel/admin/photoshoots/add', [AdminController::class, 'createPhotoshoot'])->name('photoshoots');
	Route::post('panel/admin/photoshoots/add', [AdminController::class, 'storePhotoshoot']);
	Route::get('panel/admin/photoshoots/edit/{id}', [AdminController::class, 'editPhotoshoot'])->name('photoshoots');
	Route::post('panel/admin/photoshoots/update', [AdminController::class, 'updatePhotoshoot']);
	Route::post('panel/admin/photoshoots/delete/{id}', [AdminController::class, 'deletePhotoshoot']);
	Route::get('panel/admin/photoshoots/search-prompts', [AdminController::class, 'searchPromptsForPhotoshoot']);
	Route::post('panel/admin/photoshoots/add-prompt', [AdminController::class, 'addPromptToPhotoshoot']);
	Route::post('panel/admin/photoshoots/remove-prompt', [AdminController::class, 'removePromptFromPhotoshoot']);
	Route::post('panel/admin/photoshoots/reorder-prompts', [AdminController::class, 'reorderPhotoshootPrompts']);

	// Prompt Collections & Directory Hub
	Route::get('panel/admin/prompts', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'index'])->name('admin.prompts.index');
	Route::get('panel/admin/prompts/settings', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'settings'])->name('admin.prompts.settings');
	Route::post('panel/admin/prompts/settings', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'updateSettings'])->name('admin.prompts.settings.update');
	Route::get('panel/admin/prompts/create', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'create'])->name('admin.prompts.create');
	Route::post('panel/admin/prompts/store', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'store'])->name('admin.prompts.store');
	Route::get('panel/admin/prompts/edit/{id}', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'edit'])->name('admin.prompts.edit');
	Route::post('panel/admin/prompts/update/{id}', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'update'])->name('admin.prompts.update');
	Route::post('panel/admin/prompts/delete/{id}', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'destroy'])->name('admin.prompts.destroy');
	Route::get('panel/admin/prompts/search-prompts', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'searchPrompts'])->name('admin.prompts.search');
	Route::post('panel/admin/prompts/attach-prompt', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'attachPrompt'])->name('admin.prompts.attach');
	Route::post('panel/admin/prompts/remove-prompt', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'removePrompt'])->name('admin.prompts.remove');
	Route::post('panel/admin/prompts/reorder-prompts', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'reorderPrompts'])->name('admin.prompts.reorder');
	Route::post('panel/admin/prompts/shot-type', [\App\Http\Controllers\AdminPromptCollectionsController::class, 'updateItemShotType'])->name('admin.prompts.shot_type');

	// AI Skills Library Management
	Route::get('panel/admin/skills', [\App\Http\Controllers\AdminSkillsController::class, 'index'])->name('admin.skills.index');
	Route::get('panel/admin/skills/hero-showcase', [\App\Http\Controllers\AdminSkillsHeroController::class, 'index'])->name('admin.skills.hero.index');
	Route::post('panel/admin/skills/hero-showcase/update', [\App\Http\Controllers\AdminSkillsHeroController::class, 'update'])->name('admin.skills.hero.update');
	Route::post('panel/admin/skills/hero-showcase/delete/{id}', [\App\Http\Controllers\AdminSkillsHeroController::class, 'destroy'])->name('admin.skills.hero.destroy');
	Route::post('panel/admin/skills/hero-showcase/seed-defaults', [\App\Http\Controllers\AdminSkillsHeroController::class, 'seedDefaults'])->name('admin.skills.hero.seed_defaults');
	Route::get('panel/admin/skills/create', [\App\Http\Controllers\AdminSkillsController::class, 'create'])->name('admin.skills.create');
	Route::post('panel/admin/skills/store', [\App\Http\Controllers\AdminSkillsController::class, 'store'])->name('admin.skills.store');
	Route::get('panel/admin/skills/import', [\App\Http\Controllers\AdminSkillsController::class, 'importForm'])->name('admin.skills.import');
	Route::post('panel/admin/skills/import/preview', [\App\Http\Controllers\AdminSkillsController::class, 'importPreview'])->name('admin.skills.import.preview');
	Route::post('panel/admin/skills/import/store', [\App\Http\Controllers\AdminSkillsController::class, 'importStore'])->name('admin.skills.import.store');
	Route::get('panel/admin/skills/edit/{id}', [\App\Http\Controllers\AdminSkillsController::class, 'edit'])->name('admin.skills.edit');
	Route::post('panel/admin/skills/update/{id}', [\App\Http\Controllers\AdminSkillsController::class, 'update'])->name('admin.skills.update');
	Route::get('panel/admin/skills/edit/{id}/json', [\App\Http\Controllers\AdminSkillsController::class, 'editJsonForm'])->name('admin.skills.edit.json');
	Route::post('panel/admin/skills/edit/{id}/json/preview', [\App\Http\Controllers\AdminSkillsController::class, 'editJsonPreview'])->name('admin.skills.edit.json.preview');
	Route::post('panel/admin/skills/edit/{id}/json/update', [\App\Http\Controllers\AdminSkillsController::class, 'editJsonUpdate'])->name('admin.skills.edit.json.update');
	Route::post('panel/admin/skills/delete/{id}', [\App\Http\Controllers\AdminSkillsController::class, 'destroy'])->name('admin.skills.destroy');
	Route::post('panel/admin/skills/{skillId}/media/delete/{mediaId}', [\App\Http\Controllers\AdminSkillsController::class, 'deleteMedia'])->name('admin.skills.media.delete');
	Route::post('panel/admin/skills/toggle-status/{id}', [\App\Http\Controllers\AdminSkillsController::class, 'toggleStatus'])->name('admin.skills.toggle_status');
	Route::post('panel/admin/skills/toggle-featured/{id}', [\App\Http\Controllers\AdminSkillsController::class, 'toggleFeatured'])->name('admin.skills.toggle_featured');
	Route::get('panel/admin/skills/analytics', [\App\Http\Controllers\AdminSkillsController::class, 'analytics'])->name('admin.skills.analytics');

	// Skill Categories
	Route::get('panel/admin/skills/categories', [\App\Http\Controllers\AdminSkillsCategoriesController::class, 'index'])->name('admin.skills.categories.index');
	Route::post('panel/admin/skills/categories/store', [\App\Http\Controllers\AdminSkillsCategoriesController::class, 'store'])->name('admin.skills.categories.store');
	Route::post('panel/admin/skills/categories/update/{id}', [\App\Http\Controllers\AdminSkillsCategoriesController::class, 'update'])->name('admin.skills.categories.update');
	Route::post('panel/admin/skills/categories/delete/{id}', [\App\Http\Controllers\AdminSkillsCategoriesController::class, 'destroy'])->name('admin.skills.categories.destroy');

	// Images
	Route::get('panel/admin/images',[AdminController::class, 'images'])->name('images');
	Route::post('panel/admin/images/delete',[AdminController::class, 'delete_image']);
	Route::post('panel/admin/images/toggle-featured', [AdminController::class, 'toggleFeatured'])->name('images');
	Route::post('panel/admin/images/toggle-sale', [AdminController::class, 'toggleSale'])->name('images');
	Route::get('panel/admin/images/{id}/examples', [AdminController::class, 'getExamples'])->name('images');
	Route::post('panel/admin/images/{id}/examples/upload', [AdminController::class, 'uploadExamples'])->name('images');
	Route::post('panel/admin/images/examples/{exampleId}/delete', [AdminController::class, 'deleteExample'])->name('images');

	Route::get('panel/admin/images/{id}',[AdminController::class, 'edit_image'])->name('images');
	Route::post('panel/admin/images/update',[AdminController::class, 'update_image']);

	// Members
	Route::get('panel/admin/members',[AdminUserController::class, 'index'])->name('members');
	Route::get('panel/admin/members/create',[AdminUserController::class, 'create'])->name('members');
	Route::post('panel/admin/members/create',[AdminUserController::class, 'store'])->name('members.store');
	Route::get('panel/admin/members/{id}/detail',[AdminUserController::class, 'detail'])->name('members');
	Route::post('panel/admin/members/{id}/grant-test-pro',[AdminUserController::class, 'grantTestPro'])->name('members.grant_test_pro');
	Route::post('panel/admin/members/{id}/revoke-test-pro',[AdminUserController::class, 'revokeTestPro'])->name('members.revoke_test_pro');
	Route::get('panel/admin/members/edit/{id}',[AdminUserController::class, 'edit'])->name('members');
	Route::post('panel/admin/members/edit/{id}', [AdminUserController::class, 'update']);
	Route::post('panel/admin/members/{id}', [AdminUserController::class, 'destroy'])->name('user.destroy');

	// Members Reported
	Route::get('panel/admin/members-reported',[AdminController::class, 'members_reported'])->name('members_reported');
	Route::post('panel/admin/members-reported',[AdminController::class, 'delete_members_reported']);

	// Images Reported
	Route::get('panel/admin/images-reported',[AdminController::class, 'images_reported'])->name('images_reported');
	Route::post('panel/admin/images-reported',[AdminController::class, 'delete_images_reported']);

	// Pages
	Route::get('panel/admin/pages',[PagesController::class, 'index'])->name('pages');
	Route::get('panel/admin/pages/create',[PagesController::class, 'create'])->name('pages');
	Route::post('panel/admin/pages/create',[PagesController::class, 'store']);
	Route::get('panel/admin/pages/edit/{id}',[PagesController::class, 'edit'])->name('pages');
	Route::post('panel/admin/pages/edit/{id}', [PagesController::class, 'update']);
	Route::post('panel/admin/pages/{id}', [PagesController::class, 'destroy'])->name('pages.destroy');

	// URL Redirects
	Route::get('panel/admin/redirects', [RedirectsController::class, 'index'])->name('redirects');
	Route::get('panel/admin/redirects/add', [RedirectsController::class, 'create'])->name('redirects');
	Route::post('panel/admin/redirects/add', [RedirectsController::class, 'store'])->name('redirects');
	Route::get('panel/admin/redirects/edit/{id}', [RedirectsController::class, 'edit'])->name('redirects');
	Route::post('panel/admin/redirects/update/{id}', [RedirectsController::class, 'update'])->name('redirects');
	Route::post('panel/admin/redirects/delete/{id}', [RedirectsController::class, 'destroy'])->name('redirects');
	Route::post('panel/admin/redirects/toggle/{id}', [RedirectsController::class, 'toggleStatus'])->name('redirects');

	// Profiles Social
	Route::get('panel/admin/profiles-social',[AdminController::class, 'profiles_social'])->name('profiles_social');
	Route::post('panel/admin/profiles-social',[AdminController::class, 'update_profiles_social']);

	// Google
	Route::get('panel/admin/google',[AdminController::class, 'google'])->name('google');
	Route::post('panel/admin/google',[AdminController::class, 'update_google']);

	// Meta Ads
	Route::get('panel/admin/meta-ads', [AdminController::class, 'meta_ads'])->name('meta_ads');
	Route::post('panel/admin/meta-ads', [AdminController::class, 'update_meta_ads']);
	Route::get('panel/admin/meta', fn() => redirect('panel/admin/meta-ads'));

	//***** Languages
	Route::get('panel/admin/languages',[LangController::class, 'index'])->name('languages');

	// ADD NEW LANG
	Route::get('panel/admin/languages/create',[LangController::class, 'create'])->name('languages');
	Route::post('panel/admin/languages/create',[LangController::class, 'store']);
	Route::get('panel/admin/languages/edit/{id}',[LangController::class, 'edit'])->name('languages');
	Route::post('panel/admin/languages/edit/{id}', [LangController::class, 'update']);
	Route::post('panel/admin/languages/{id}', [LangController::class, 'destroy'])->name('languages.destroy');

	// BULK UPLOAD
	Route::get('panel/admin/bulk-upload',[BulkUploadController::class, 'bulkUpload'])->name('bulk_upload');
	Route::post('panel/admin/bulk-upload',[BulkUploadController::class, 'bulkUploadStore']);
	Route::post('panel/admin/bulk/delete/media',[BulkUploadController::class, 'destroy']);

	// THEME
	Route::get('panel/admin/theme',[AdminController::class, 'theme'])->name('theme');
	Route::post('panel/admin/theme',[AdminController::class, 'themeStore']);

	// Custom CSS/JS
	Route::view('panel/admin/custom-css-js','admin.css-js')->name('custom_css_js');
	Route::post('panel/admin/custom-css-js',[AdminController::class, 'customCssJs']);

	// Payments
	Route::get('panel/admin/payments',[AdminController::class, 'payments'])->name('payment_settings');
	Route::post('panel/admin/payments',[AdminController::class, 'savePayments']);

	Route::get('panel/admin/payments/{id}',[AdminController::class, 'paymentsGateways'])->name('payment_settings');
	Route::post('panel/admin/payments/{id}',[AdminController::class, 'savePaymentsGateways']);

	// Purchases
	Route::get('panel/admin/purchases',[AdminController::class, 'purchases'])->name('purchases');

	// Deposits
	Route::get('panel/admin/deposits',[AdminController::class, 'deposits'])->name('deposits');
	Route::get('panel/admin/deposits/{id}',[AdminController::class, 'depositsView'])->name('deposits');
  	Route::post('approve/deposits',[AdminController::class, 'approveDeposits']);
  	Route::post('delete/deposits',[AdminController::class, 'deleteDeposits']);

	//Withdrawals
	Route::get('panel/admin/withdrawals',[AdminController::class, 'withdrawals'])->name('withdrawals');
	Route::get('panel/admin/withdrawal/{id}',[AdminController::class, 'withdrawalsView'])->name('withdrawals');
	Route::post('panel/admin/withdrawals/paid/{id}',[AdminController::class, 'withdrawalsPaid']);

	// Maintenance mode
	Route::view('panel/admin/maintenance', 'admin.maintenance')->name('maintenance_mode');
	Route::post('panel/admin/maintenance',[AdminController::class, 'maintenance']);

	// Clear Cache
	Route::get('panel/admin/clear-cache', [AdminController::class, 'clearCache'])->name('maintenance_mode');

	// BILLING
	Route::view('panel/admin/billing','admin.billing')->name('billing');
	Route::post('panel/admin/billing',[AdminController::class, 'billingStore']);

	// Tax Rates
	Route::get('panel/admin/tax-rates',[TaxRatesController::class, 'show'])->name('tax_rates');
	Route::view('panel/admin/tax-rates/add', 'admin.add-tax')->name('tax_rates');
	Route::post('panel/admin/tax-rates/add', [TaxRatesController::class, 'store']);
	Route::get('panel/admin/tax-rates/edit/{id}', [TaxRatesController::class, 'edit'])->name('tax_rates');
	Route::post('panel/admin/tax-rates/update', [TaxRatesController::class, 'update']);
	Route::post('panel/admin/ajax/states', [TaxRatesController::class, 'getStates']);

	// Plans
	Route::get('panel/admin/plans',[PlansController::class, 'show'])->name('plans');
	Route::view('panel/admin/plans/add', 'admin.add-plan')->name('plans');
	Route::post('panel/admin/plans/add', [PlansController::class, 'store']);
	Route::get('panel/admin/plans/edit/{id}', [PlansController::class, 'edit'])->name('plans');
	Route::post('panel/admin/plans/update', [PlansController::class, 'update']);

	// Subscriptions
	Route::get('panel/admin/subscriptions',[AdminController::class, 'subscriptions'])->name('subscriptions');
	Route::get('panel/admin/subscriptions/{id}',[AdminController::class, 'subscriptionDetail'])->name('subscriptions.detail');
	Route::post('panel/admin/subscriptions/{id}/cancel',[AdminController::class, 'adminCancelSubscription'])->name('subscriptions.cancel');

	// Countries
	Route::get('panel/admin/countries', [CountriesStatesController::class, 'countries'])->name('countries');
	Route::view('panel/admin/countries/add', 'admin.add-country')->name('countries');
	Route::post('panel/admin/countries/add', [CountriesStatesController::class, 'addCountry']);
	Route::get('panel/admin/countries/edit/{id}', [CountriesStatesController::class, 'editCountry'])->name('countries');
	Route::post('panel/admin/countries/update', [CountriesStatesController::class, 'updateCountry']);
	Route::post('panel/admin/countries/delete/{id}', [CountriesStatesController::class, 'deleteCountry']);

	// States
	Route::get('panel/admin/states', [CountriesStatesController::class, 'states'])->name('states');
	Route::view('panel/admin/states/add', 'admin.add-state')->name('states');
	Route::post('panel/admin/states/add', [CountriesStatesController::class, 'addState']);
	Route::get('panel/admin/states/edit/{id}', [CountriesStatesController::class, 'editState'])->name('states');
	Route::post('panel/admin/states/update', [CountriesStatesController::class, 'updateState']);
	Route::post('panel/admin/states/delete/{id}', [CountriesStatesController::class, 'deleteState']);

	// EMAIL SETTINGS
	Route::view('panel/admin/settings/email','admin.email-settings')->name('email_settings');
	Route::post('panel/admin/settings/email',[AdminController::class, 'emailSettings']);

	// EMAIL TEMPLATES & CONFIGURATION (auth.imaginebuddy.com)
	Route::get('panel/admin/email-templates', [\App\Http\Controllers\AdminEmailTemplatesController::class, 'index'])->name('admin.email_templates');
	Route::get('panel/admin/email-templates/{id}/edit', [\App\Http\Controllers\AdminEmailTemplatesController::class, 'edit'])->name('admin.email_templates.edit');
	Route::post('panel/admin/email-templates/branding', [\App\Http\Controllers\AdminEmailTemplatesController::class, 'updateBranding'])->name('admin.email_templates.branding');
	Route::post('panel/admin/email-templates/{id}', [\App\Http\Controllers\AdminEmailTemplatesController::class, 'update'])->name('admin.email_templates.update');
	Route::get('panel/admin/email-templates/{id}/preview', [\App\Http\Controllers\AdminEmailTemplatesController::class, 'preview'])->name('admin.email_templates.preview');
	Route::post('panel/admin/email-templates/{id}/test-send', [\App\Http\Controllers\AdminEmailTemplatesController::class, 'sendTest'])->name('admin.email_templates.test_send');

	// EMAIL DELIVERABILITY & AUDIENCE
	Route::get('panel/admin/email-deliverability', [\App\Http\Controllers\AdminEmailDeliverabilityController::class, 'index'])->name('email_deliverability');
	Route::post('panel/admin/email-deliverability/suppressions', [\App\Http\Controllers\AdminEmailDeliverabilityController::class, 'addSuppression']);
	Route::post('panel/admin/email-deliverability/suppressions/{id}/delete', [\App\Http\Controllers\AdminEmailDeliverabilityController::class, 'removeSuppression']);
	Route::post('panel/admin/email-deliverability/test-send', [\App\Http\Controllers\AdminEmailDeliverabilityController::class, 'sendTestWeeklyDrop']);
	Route::post('panel/admin/email-deliverability/test-send-skills', [\App\Http\Controllers\AdminEmailDeliverabilityController::class, 'sendTestWeeklySkillsDrop'])->name('email_deliverability.test_send_skills');
	Route::post('panel/admin/email-deliverability/sync', [\App\Http\Controllers\AdminEmailDeliverabilityController::class, 'sync'])->name('email_deliverability.sync');

	// EMAIL MARKETING & BROADCAST CAMPAIGNS
	Route::get('panel/admin/email-marketing/campaigns', [\App\Http\Controllers\AdminEmailMarketingController::class, 'index'])->name('email_campaigns');
	Route::get('panel/admin/email-marketing/campaigns/create', [\App\Http\Controllers\AdminEmailMarketingController::class, 'create'])->name('email_campaigns.create');
	Route::get('panel/admin/email-marketing/campaigns/{id}/edit', [\App\Http\Controllers\AdminEmailMarketingController::class, 'edit'])->name('email_campaigns.edit');
	Route::post('panel/admin/email-marketing/campaigns', [\App\Http\Controllers\AdminEmailMarketingController::class, 'store']);
	Route::post('panel/admin/email-marketing/campaigns/{id}/update', [\App\Http\Controllers\AdminEmailMarketingController::class, 'update'])->name('email_campaigns.update');
	Route::post('panel/admin/email-marketing/campaigns/{id}/send', [\App\Http\Controllers\AdminEmailMarketingController::class, 'sendNow'])->name('email_campaigns.send');
	Route::post('panel/admin/email-marketing/campaigns/{id}/delete', [\App\Http\Controllers\AdminEmailMarketingController::class, 'destroy']);
	Route::get('panel/admin/email-marketing/segment-preview', [\App\Http\Controllers\AdminEmailMarketingController::class, 'segmentPreview']);
	Route::post('panel/admin/email-marketing/test-preview', [\App\Http\Controllers\AdminEmailMarketingController::class, 'sendTest']);
	Route::post('panel/admin/email-marketing/kill-switch', [\App\Http\Controllers\AdminEmailMarketingController::class, 'toggleKillSwitch']);
	Route::get('panel/admin/email-marketing/campaigns/{id}/progress', [\App\Http\Controllers\AdminEmailMarketingController::class, 'progress'])->name('email_campaigns.progress');
	Route::get('panel/admin/email-marketing/campaigns/{id}/analytics/{status?}', [\App\Http\Controllers\AdminEmailMarketingController::class, 'analytics'])->name('email_campaigns.analytics');
	Route::post('panel/admin/email-marketing/campaigns/{id}/retry-failed', [\App\Http\Controllers\AdminEmailMarketingController::class, 'retryFailed'])->name('email_campaigns.retry_failed');
	Route::post('panel/admin/email-marketing/campaigns/{id}/pause', [\App\Http\Controllers\AdminEmailMarketingController::class, 'pauseCampaign'])->name('email_campaigns.pause');
	Route::post('panel/admin/email-marketing/campaigns/{id}/resume', [\App\Http\Controllers\AdminEmailMarketingController::class, 'resumeCampaign'])->name('email_campaigns.resume');
	Route::post('panel/admin/email-marketing/campaigns/{id}/mark-completed', [\App\Http\Controllers\AdminEmailMarketingController::class, 'markCompleted'])->name('email_campaigns.mark_completed');
	Route::post('panel/admin/email-marketing/campaigns/{id}/clone', [\App\Http\Controllers\AdminEmailMarketingController::class, 'cloneCampaign'])->name('email_campaigns.clone');
	Route::get('panel/admin/email-marketing/campaigns/{id}/export', [\App\Http\Controllers\AdminEmailMarketingController::class, 'exportAnalytics'])->name('email_campaigns.export');
	Route::get('panel/admin/email-marketing/trending-prompts', [\App\Http\Controllers\AdminEmailMarketingController::class, 'trendingPrompts'])->name('email_campaigns.trending_prompts');
	Route::get('panel/admin/email-marketing/weekly-drops', [\App\Http\Controllers\AdminEmailMarketingController::class, 'weeklyDropsHistory'])->name('email_campaigns.weekly_drops');
	Route::post('panel/admin/email-marketing/weekly-drops/run-now', [\App\Http\Controllers\AdminEmailMarketingController::class, 'runWeeklyDropNow'])->name('email_campaigns.weekly_drops.run_now');
	Route::post('panel/admin/email-marketing/weekly-drops/delete-all', [\App\Http\Controllers\AdminEmailMarketingController::class, 'deleteAllWeeklyDropsHistory'])->name('email_campaigns.weekly_drops.delete_all');
	Route::post('panel/admin/email-marketing/weekly-drops/{id}/delete', [\App\Http\Controllers\AdminEmailMarketingController::class, 'deleteWeeklyDropHistory'])->name('email_campaigns.weekly_drops.delete_single');
	Route::post('panel/admin/email-marketing/weekly-skills-drops/run-now', [\App\Http\Controllers\AdminEmailMarketingController::class, 'runWeeklySkillsDropNow'])->name('email_campaigns.weekly_skills_drops.run_now');
	Route::post('panel/admin/email-marketing/weekly-skills-drops/delete-all', [\App\Http\Controllers\AdminEmailMarketingController::class, 'deleteAllWeeklySkillsDropsHistory'])->name('email_campaigns.weekly_skills_drops.delete_all');
	Route::post('panel/admin/email-marketing/weekly-skills-drops/{id}/delete', [\App\Http\Controllers\AdminEmailMarketingController::class, 'deleteWeeklySkillsDropHistory'])->name('email_campaigns.weekly_skills_drops.delete_single');

	// STORAGE
	Route::view('panel/admin/storage','admin.storage')->name('storage');
	Route::post('panel/admin/storage',[AdminController::class, 'storage']);

	// Social Login
	Route::view('panel/admin/social-login','admin.social-login')->name('social_login');
	Route::post('panel/admin/social-login',[AdminController::class, 'updateSocialLogin']);

	// PWA
	Route::view('panel/admin/pwa','admin.pwa')->name('pwa');
	Route::post('panel/admin/pwa',[AdminController::class, 'pwa']);

	// Role and permissions
	Route::get('panel/admin/roles-and-permissions', [RolesAndPermissionsController::class, 'index'])->name('role_and_permissions');
	Route::view('panel/admin/roles-and-permissions/create', 'admin.add-role')->name('role_and_permissions');
	Route::post('panel/admin/roles-and-permissions/create', [RolesAndPermissionsController::class, 'store']);
	Route::get('panel/admin/roles-and-permissions/edit/{id}', [RolesAndPermissionsController::class, 'edit'])->name('role_and_permissions');
	Route::post('panel/admin/roles-and-permissions/update', [RolesAndPermissionsController::class, 'update']);
	Route::post('panel/admin/roles-and-permissions/delete/{id}', [RolesAndPermissionsController::class, 'destroy']);

	// Push notification
	Route::view('panel/admin/push-notifications', 'admin.push_notifications')->name('push_notifications');
	Route::post('panel/admin/push-notifications', [AdminController::class, 'savePushNotifications']);

	// Testimonials
	Route::get('panel/admin/testimonials', [TestimonialsController::class, 'index'])->name('testimonials');
	Route::get('panel/admin/testimonials/add', [TestimonialsController::class, 'create'])->name('testimonials');
	Route::post('panel/admin/testimonials/add', [TestimonialsController::class, 'store']);
	Route::get('panel/admin/testimonials/edit/{id}', [TestimonialsController::class, 'edit'])->name('testimonials');
	Route::post('panel/admin/testimonials/update/{id}', [TestimonialsController::class, 'update']);
	Route::post('panel/admin/testimonials/delete/{id}', [TestimonialsController::class, 'destroy']);
	Route::post('panel/admin/testimonials/toggle-status/{id}', [TestimonialsController::class, 'toggleStatus']);

	// Client Logos
	Route::get('panel/admin/client-logos', [ClientLogosController::class, 'index'])->name('client_logos');
	Route::get('panel/admin/client-logos/add', [ClientLogosController::class, 'create'])->name('client_logos');
	Route::post('panel/admin/client-logos/add', [ClientLogosController::class, 'store']);
	Route::get('panel/admin/client-logos/edit/{id}', [ClientLogosController::class, 'edit'])->name('client_logos');
	Route::post('panel/admin/client-logos/update/{id}', [ClientLogosController::class, 'update']);
	Route::post('panel/admin/client-logos/delete/{id}', [ClientLogosController::class, 'destroy']);
	Route::post('panel/admin/client-logos/toggle-status/{id}', [ClientLogosController::class, 'toggleStatus']);

	// FAQs
	Route::get('panel/admin/faqs', [AdminFaqController::class, 'index'])->name('faqs');
	Route::get('panel/admin/faqs/add', [AdminFaqController::class, 'create'])->name('faqs');
	Route::post('panel/admin/faqs/add', [AdminFaqController::class, 'store']);
	Route::get('panel/admin/faqs/edit/{id}', [AdminFaqController::class, 'edit'])->name('faqs');
	Route::post('panel/admin/faqs/update/{id}', [AdminFaqController::class, 'update']);
	Route::post('panel/admin/faqs/delete/{id}', [AdminFaqController::class, 'destroy']);
	Route::post('panel/admin/faqs/toggle-status/{id}', [AdminFaqController::class, 'toggleStatus']);

	// Blog Posts & Categories
	Route::get('panel/admin/blog', [\App\Http\Controllers\AdminBlogController::class, 'index'])->name('blog.admin');
	Route::get('panel/admin/blog/create', [\App\Http\Controllers\AdminBlogController::class, 'create'])->name('blog.create');
	Route::post('panel/admin/blog/create', [\App\Http\Controllers\AdminBlogController::class, 'store']);
	Route::get('panel/admin/blog/edit/{id}', [\App\Http\Controllers\AdminBlogController::class, 'edit'])->name('blog.edit');
	Route::post('panel/admin/blog/update/{id}', [\App\Http\Controllers\AdminBlogController::class, 'update']);
	Route::post('panel/admin/blog/delete/{id}', [\App\Http\Controllers\AdminBlogController::class, 'destroy']);
	Route::post('panel/admin/blog/toggle-status/{id}', [\App\Http\Controllers\AdminBlogController::class, 'toggleStatus']);

	Route::get('panel/admin/blog/categories', [\App\Http\Controllers\AdminBlogCategoryController::class, 'index'])->name('blog.categories');
	Route::get('panel/admin/blog/categories/create', [\App\Http\Controllers\AdminBlogCategoryController::class, 'create'])->name('blog.categories.create');
	Route::post('panel/admin/blog/categories/create', [\App\Http\Controllers\AdminBlogCategoryController::class, 'store']);
	Route::get('panel/admin/blog/categories/edit/{id}', [\App\Http\Controllers\AdminBlogCategoryController::class, 'edit'])->name('blog.categories.edit');
	Route::post('panel/admin/blog/categories/update/{id}', [\App\Http\Controllers\AdminBlogCategoryController::class, 'update']);
	Route::post('panel/admin/blog/categories/delete/{id}', [\App\Http\Controllers\AdminBlogCategoryController::class, 'destroy']);

	// SEO Landing Pages & Guide Builder
	Route::get('panel/admin/seo-pages', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'index'])->name('seo.pages');
	Route::get('panel/admin/seo-pages/create', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'create'])->name('seo.pages.create');
	Route::post('panel/admin/seo-pages/create', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'store']);
	Route::post('panel/admin/seo-pages/import-json', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'importJson'])->name('seo.pages.import');
	Route::get('panel/admin/seo-pages/edit/{id}', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'edit'])->name('seo.pages.edit');
	Route::post('panel/admin/seo-pages/update/{id}', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'update']);
	Route::post('panel/admin/seo-pages/delete/{id}', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'destroy']);
	Route::post('panel/admin/seo-pages/{id}/section/save', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'saveSection']);
	Route::post('panel/admin/seo-pages/{pageId}/section/delete/{sectionId}', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'deleteSection']);
	Route::post('panel/admin/seo-pages/{id}/sections/reorder', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'reorderSections']);
	Route::get('panel/admin/seo-pages/search/prompts', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'searchPrompts']);
	Route::get('panel/admin/seo-pages/search/photoshoots', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'searchPhotoshoots']);
	Route::post('panel/admin/seo-pages/{id}/items/attach', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'attachItem']);
	Route::post('panel/admin/seo-pages/{pageId}/items/detach/{itemId}', [\App\Http\Controllers\AdminSeoLandingPageController::class, 'detachItem']);

	// Centralized Page Manager (Listing Hubs, Solutions & CMS Silos)
	Route::get('panel/admin/page-manager', [\App\Http\Controllers\AdminPageManagerController::class, 'index'])->name('admin.page_manager');
	Route::get('panel/admin/page-manager/create', [\App\Http\Controllers\AdminPageManagerController::class, 'create'])->name('admin.page_manager.create');
	Route::post('panel/admin/page-manager/create', [\App\Http\Controllers\AdminPageManagerController::class, 'store']);
	Route::get('panel/admin/page-manager/preset-context', [\App\Http\Controllers\AdminPageManagerController::class, 'getPresetContext'])->name('admin.page_manager.preset_context');
	Route::post('panel/admin/page-manager/generate-gemini-prompt', [\App\Http\Controllers\AdminPageManagerController::class, 'generateGeminiPrompt'])->name('admin.page_manager.generate_gemini_prompt');
	Route::get('panel/admin/page-manager/edit/{id}', [\App\Http\Controllers\AdminPageManagerController::class, 'edit'])->name('admin.page_manager.edit');
	Route::post('panel/admin/page-manager/update/{id}', [\App\Http\Controllers\AdminPageManagerController::class, 'update']);
	Route::post('panel/admin/page-manager/delete/{id}', [\App\Http\Controllers\AdminPageManagerController::class, 'destroy']);
	Route::post('panel/admin/page-manager/{id}/section/save', [\App\Http\Controllers\AdminPageManagerController::class, 'saveSection']);
	Route::post('panel/admin/page-manager/{pageId}/section/delete/{sectionId}', [\App\Http\Controllers\AdminPageManagerController::class, 'deleteSection']);
	Route::post('panel/admin/page-manager/{id}/sections/reorder', [\App\Http\Controllers\AdminPageManagerController::class, 'reorderSections']);
	Route::post('panel/admin/page-manager/{id}/items/attach', [\App\Http\Controllers\AdminPageManagerController::class, 'attachItem']);
	Route::post('panel/admin/page-manager/{pageId}/items/detach/{itemId}', [\App\Http\Controllers\AdminPageManagerController::class, 'detachItem']);
	Route::get('panel/admin/page-manager/search/prompts', [\App\Http\Controllers\AdminPageManagerController::class, 'searchPrompts']);
	Route::get('panel/admin/page-manager/export-json/{id}', [\App\Http\Controllers\AdminPageManagerController::class, 'exportJson'])->name('admin.page_manager.export_json');
	Route::post('panel/admin/page-manager/{id}/apply-preset', [\App\Http\Controllers\AdminPageManagerController::class, 'applyPreset'])->name('admin.page_manager.apply_preset');

	// Vertical Section Presets Manager
	Route::get('panel/admin/page-manager/presets', [\App\Http\Controllers\AdminVerticalPresetController::class, 'index'])->name('admin.page_manager.presets');
	Route::get('panel/admin/page-manager/presets/create', [\App\Http\Controllers\AdminVerticalPresetController::class, 'create'])->name('admin.page_manager.presets.create');
	Route::post('panel/admin/page-manager/presets/create', [\App\Http\Controllers\AdminVerticalPresetController::class, 'store']);
	Route::get('panel/admin/page-manager/presets/edit/{id}', [\App\Http\Controllers\AdminVerticalPresetController::class, 'edit'])->name('admin.page_manager.presets.edit');
	Route::post('panel/admin/page-manager/presets/update/{id}', [\App\Http\Controllers\AdminVerticalPresetController::class, 'update']);
	Route::post('panel/admin/page-manager/presets/duplicate/{id}', [\App\Http\Controllers\AdminVerticalPresetController::class, 'duplicate']);
	Route::post('panel/admin/page-manager/presets/toggle/{id}', [\App\Http\Controllers\AdminVerticalPresetController::class, 'toggleStatus']);
	Route::post('panel/admin/page-manager/presets/restore/{id}', [\App\Http\Controllers\AdminVerticalPresetController::class, 'restorePrevious']);
	Route::post('panel/admin/page-manager/presets/delete/{id}', [\App\Http\Controllers\AdminVerticalPresetController::class, 'destroy']);
	Route::get('panel/admin/page-manager/presets/export-json/{id}', [\App\Http\Controllers\AdminVerticalPresetController::class, 'exportJson']);
	Route::post('panel/admin/page-manager/presets/import-json', [\App\Http\Controllers\AdminVerticalPresetController::class, 'importJson']);
	Route::post('panel/admin/page-manager/presets/live-preview', [\App\Http\Controllers\AdminVerticalPresetController::class, 'livePreview'])->name('admin.page_manager.presets.live_preview');

	// Homepage Content Settings
	Route::get('panel/admin/homepage-content', [\App\Http\Controllers\AdminHomepageContentController::class, 'edit'])->name('admin.homepage_content');
	Route::post('panel/admin/homepage-content', [\App\Http\Controllers\AdminHomepageContentController::class, 'update']);

	// Website Pages Static Content Management
	Route::get('panel/admin/website-pages-content', [\App\Http\Controllers\AdminWebsitePageContentController::class, 'index'])->name('admin.website_pages_content');
	Route::post('panel/admin/website-pages-content/update/{key}', [\App\Http\Controllers\AdminWebsitePageContentController::class, 'updatePage']);
	Route::get('panel/admin/website-pages-content/ai-model/{slug}', [\App\Http\Controllers\AdminWebsitePageContentController::class, 'editAiModel'])->name('admin.website_pages_content.ai_model');
	Route::post('panel/admin/website-pages-content/ai-model/{slug}', [\App\Http\Controllers\AdminWebsitePageContentController::class, 'updateAiModel']);

	// Hire Service Settings & Inquiries CRM
	Route::get('panel/admin/hire/settings', [AdminHireController::class, 'settings'])->name('hire.settings');
	Route::post('panel/admin/hire/settings', [AdminHireController::class, 'updateSettings']);
	Route::get('panel/admin/hire/inquiries', [AdminHireController::class, 'inquiries'])->name('hire.inquiries');
	Route::get('panel/admin/hire/inquiries/export', [AdminHireController::class, 'exportCsv'])->name('hire.inquiries.export');
	Route::get('panel/admin/hire/inquiries/{id}', [AdminHireController::class, 'showInquiry'])->name('hire.inquiries.show');
	Route::post('panel/admin/hire/inquiries/{id}/status', [AdminHireController::class, 'updateInquiryStatus']);
	Route::post('panel/admin/hire/inquiries/{id}/delete', [AdminHireController::class, 'deleteInquiry']);

});//<--- End Group Role

Route::get('change/lang/{id}',[LangController::class, 'language'])->where(['id' => '[a-z]+']);

// Version 3.2
Route::get('install/{addon}',[InstallController::class, 'install']);

// PayPal Add funds
Route::get('payment/paypal',[PayPalController::class, 'show'])->name('paypal');
Route::get('paypal/success',[PayPalController::class, 'success'])->name('paypal.success');

// PayPal Buy
Route::get('paypal/buy',[PayPalController::class, 'buy'])->name('paypal.buy');
Route::get('paypal/buy/success', [PayPalController::class, 'successBuy'])->name('buy.success');

// Verify Transactions PayPal
Route::get('paypal/verify', [PayPalController::class, 'verifyTransaction'])->name('paypal.verify');

// PayPal Subscription
Route::get('payment/paypal/subscription', [PayPalController::class, 'subscription'])->name('paypal.subscription');

// PayPal Webhook
Route::post('webhook/paypal', [PayPalController::class, 'webhook'])->name('paypal.webhook');

// PayPal Cancel
Route::get('paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');

// Stripe Add funds
Route::get('payment/stripe', [StripeController::class, 'show'])->name('stripe');
Route::post('payment/stripe/charge', [StripeController::class, 'charge']);

// Stripe Buy
Route::get('payment/stripe/buy', [StripeController::class, 'buy'])->name('stripe.buy');

// Stripe Subscription
Route::get('payment/stripe/subscription', [StripeController::class, 'subscription'])->name('stripe.subscription');

// Stripe Webhook
Route::post('stripe/webhook', [StripeWebHookController::class, 'handleWebhook']);

Route::get('user/dashboard/downloads',[DashboardController::class, 'downloads'])->middleware('auth');
// Stateless preview routes (files/preview/* and assets/preview/*) are registered in RouteServiceProvider.

Route::get('invoice/{id}',[UserController::class, 'invoice'])->middleware('auth');
Route::get('my/referrals',[UserController::class, 'myReferrals'])->middleware('auth');
Route::post('verify/2fa', [TwoFactorAuthController::class, 'verify']);
Route::post('2fa/resend', [TwoFactorAuthController::class, 'resend']);

Route::get('installer/script',[InstallScriptController::class, 'wizard']);
Route::post('installer/script/database',[InstallScriptController::class, 'database']);
Route::post('installer/script/user',[InstallScriptController::class, 'user']);

Route::get('panel/admin/collections',[AdminController::class, 'collections'])->name('collections')->middleware('role');
Route::post('panel/admin/collections',[AdminController::class, 'deleteCollection'])->middleware('role');
