<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Plans;
use App\Models\Images;
use App\Models\Deposits;
use App\Models\TaxRates;
use App\Models\Downloads;
use App\Models\Languages;
use App\Models\Categories;
use App\Models\Withdrawals;
use App\Models\AdminSettings;
use App\Models\Skill;
use App\Models\UsersReported;
use App\Models\ImagesReported;
use App\Models\SeoLandingPage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
	/**
	 * Bootstrap any application services.
	 *
	 * @return void
	 */
	public function boot()
	{
		if (app()->runningInConsole() || request()->is('analytics/*')) {
			return;
		}

		try {
			$settings = AdminSettings::getCached();

			$publicShared = Cache::remember('view_shared_public_data', 300, function () {
				return [
					'categoriesCount' => Categories::count(),
					'categoriesMain' => Categories::where('mode', 'on')->orderBy('name')->take(5)->get(),
					'languages' => Languages::orderBy('name')->get(),
					'taxRatesCount' => TaxRates::whereStatus('1')->count(),
					'userCount' => User::whereStatus('active')->count(),
					'downloadsCount' => Downloads::count(),
					'imagesCount' => Images::whereStatus('active')->count(),
					'skillsCount' => Schema::hasTable('skills') ? Skill::published()->count() : 0,
					'plansActive' => Plans::whereStatus('1')->count(),
				];
			});

			view()->share(array_merge(['settings' => $settings], $publicShared));
		} catch (\Exception $e) {
		}

		view()->composer('admin.layout', function ($view) {
			try {
				$adminCounts = Cache::remember('view_shared_admin_counts', 60, function () {
					return [
						'depositsPendingCount' => Deposits::selectRaw('COUNT(id) as total')->whereStatus('pending')->pluck('total')->first(),
						'withdrawalsPendingCount' => Withdrawals::selectRaw('COUNT(id) as total')->whereStatus('pending')->pluck('total')->first(),
						'imagesPendingCount' => Images::selectRaw('COUNT(id) as total')->whereStatus('pending')->pluck('total')->first(),
						'usersReported' => UsersReported::selectRaw('COUNT(id) as total')->pluck('total')->first(),
						'imagesReported' => ImagesReported::selectRaw('COUNT(id) as total')->pluck('total')->first(),
						'hireNewInquiriesCount' => Schema::hasTable('hire_inquiries') ? \App\Models\HireInquiry::where('status', 'new')->count() : 0,
					];
				});
				$view->with($adminCounts);
			} catch (\Throwable $e) {
			}
		});

		view()->composer('includes.navbar', function ($view) {
			try {
				$exploreVerticals = SeoLandingPage::getAvailableVerticals();
			} catch (\Throwable $e) {
				$exploreVerticals = [];
			}
			$view->with('exploreVerticals', $exploreVerticals);
		});
	}

	/**
	 * Register any application services.
	 *
	 * This service provider is a great spot to register your various container
	 * bindings with the application. As you can see, we are registering our
	 * "Registrar" implementation here. You can add your own bindings too!
	 *
	 * @return void
	 */
	public function register()
	{
	}
}
