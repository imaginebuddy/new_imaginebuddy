<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Query extends Model
{
	public $timestamps = false;

	public static function users()
	{
		$sort      =  request()->get('sort');
		$location  =  request()->get('location');

		if ($sort == 'latest') {
			$sortQuery = 'users.id';
		} else if ($sort == 'photos') {
			$sortQuery = 'COUNT(images.id)';
		} else {
			$sortQuery = 'COUNT(followers.id)';
		}

		$data = User::where('users.status', 'active');

		// lOCATION
		if (isset($location) && $location != '') {
			$data->where('users.countries_id', $location);
		}

		// PHOTOS
		if ($sort == 'photos') {
			$data->leftjoin('images', 'users.id', '=', \DB::raw('images.user_id AND images.status = "active"'));
		}

		// POPULAR
		if ($sort == 'popular' || !$sort) {
			$data->leftjoin('followers', 'users.id', '=', \DB::raw('followers.following AND followers.status = "1"'));
		}

		$query = 	$data->where('users.status', '=', 'active')
			->groupBy('users.id')
			->orderBy(\DB::raw($sortQuery), 'DESC')
			->orderBy('users.id', 'ASC')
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
			->paginate(config('settings.result_request'))->onEachSide(1);

		return $query;
	}

	//Search
	public static function searchImages()
	{
		$q        = request()->get('q');
		$page     = request()->get('page');
		$sort     = request()->get('sort');
		$tier     = request()->get('tier');
		$aiModel  = request()->get('ai_model');
		$category = request()->get('category');

		// 1. Proactive Security Check: If malicious query detected, fail-safe immediately
		if (\App\Services\SearchSecurityGuard::isMalicious($q)) {
			\Illuminate\Support\Facades\Log::warning('Malicious search query blocked', [
				'ip' => request()->ip(),
				'user_agent' => request()->userAgent(),
				'query' => $q
			]);

			request()->merge(['q' => '']);

			$emptyImages = new \Illuminate\Pagination\LengthAwarePaginator(
				collect([]),
				0,
				(int) config('settings.result_request', 12),
				$page ?: 1,
				['path' => url('search')]
			);

			$title = __('misc.result_of') . ' - ';

			return ['images' => $emptyImages, 'page' => $page, 'title' => $title, 'total' => 0, 'q' => '', 'category' => $category];
		}

		$applyFilters = function ($builder) use ($tier, $aiModel, $sort, $category) {
			$builder->with(['author:id,avatar,name,username', 'category:id,name,slug', 'stock:id,images_id,name,type,resolution'])
				->where('images.status', 'active');

			if ($tier == 'free') {
				$builder->where('images.item_for_sale', 'free');
			} else if ($tier == 'premium' || $tier == 'sale') {
				$builder->where('images.item_for_sale', 'sale');
			}

			if (!empty($aiModel)) {
				$builder->where('images.ai_model', $aiModel);
			}

			if (!empty($category)) {
				if (is_numeric($category)) {
					$builder->where('images.categories_id', (int) $category);
				} else {
					$catObj = \App\Models\Categories::where('slug', $category)->orWhere('name', $category)->first();
					if ($catObj) {
						$builder->where('images.categories_id', $catObj->id);
					} else {
						$builder->where('images.categories_id', 0);
					}
				}
			}

			if ($sort == 'oldest') {
				$builder->reorder()->orderBy('images.id', 'asc');
			} else if ($sort == 'latest') {
				$builder->reorder()->orderBy('images.id', 'desc');
			}

			return $builder;
		};

		try {
			// Tier 1: Strict Boolean FULLTEXT Search across unified (title, tags, prompt)
			$query = $applyFilters(Images::search($q));
			$images = $query->paginate(config('settings.result_request', 12))->onEachSide(1);

			// Tier 2: Relaxed Boolean FULLTEXT Fallback (if strict search returns 0)
			if ($images->total() == 0) {
				$relaxedQuery = $applyFilters(Images::searchRelaxed($q));
				$relaxedImages = $relaxedQuery->paginate(config('settings.result_request', 12))->onEachSide(1);
				if ($relaxedImages->total() > 0) {
					$images = $relaxedImages;
				}
			}
		} catch (\Exception $e) {
			// Tier 3: SQL LIKE Fallback
			$query = $applyFilters(Images::searchLike($q)->selectFieldsRelation());
			$images = $query->paginate(config('settings.result_request', 12))->onEachSide(1);
		}

		$title = __('misc.result_of') . ' ' . $q . ' - ';
		$total = $images->total();

		if (empty($page) || $page == 1) {
			\App\Services\AnalyticsService::logSearch($q, (int)$total, $tier, $aiModel);
			\App\Services\AnalyticsService::logEvent('search', request()->fullUrl(), null, [
				'query' => $q,
				'results_count' => (int)$total,
				'tier' => $tier,
				'ai_model' => $aiModel,
				'category' => $category,
			]);
		}

		return ['images' => $images, 'page' => $page, 'title' => $title, 'total' => $total, 'q' => $q, 'category' => $category];
	}

	public static function latestImagesHome()
	{
		$poolLimit = max(30, (int) config('settings.result_request', 12) * 2);

		$data = Images::selectFieldsRelation()
			->where('images.status', 'active')
			->orderBy('images.id', 'DESC')
			->take($poolLimit)
			->get();

		return $data->shuffle()->take((int) config('settings.result_request', 12));
	}

	protected static function applyCategoryFilter($query)
	{
		if (request('category')) {
			$category = request('category');
			if (is_numeric($category)) {
				$query->where('images.categories_id', (int) $category);
			} else {
				$catObj = Categories::where('slug', $category)->orWhere('name', $category)->first();
				$query->where('images.categories_id', $catObj ? $catObj->id : 0);
			}
		}
		return $query;
	}

	public static function latestImages()
	{
		$query = Images::selectFieldsRelation()
			->where('images.status', 'active');

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (request('ai_model')) {
			$query->where('images.ai_model', request('ai_model'));
		}

		static::applyCategoryFilter($query);

		$data = $query->orderBy('images.id', 'DESC')
			->paginate(config('settings.result_request'))
			->appends(request()->query())
			->onEachSide(1);

		return $data;
	}

	public static function featuredImages()
	{
		$query = Images::selectFieldsRelation()
			->where('featured', 'yes')
			->where('status', 'active');

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (request('ai_model')) {
			$query->where('images.ai_model', request('ai_model'));
		}

		static::applyCategoryFilter($query);

		//=== Timeframe
		$query->when(request('timeframe') == 'today', function ($q) {
			$q->where('featured_date', '>=', Carbon::today());
		});

		$query->when(request('timeframe') == 'week', function ($q) {
			$q->whereBetween('featured_date', [
				Carbon::parse()->startOfWeek(),
				Carbon::parse()->endOfWeek(),
			]);
		});

		$query->when(request('timeframe') == 'month', function ($q) {
			$q->whereBetween('featured_date', [
				Carbon::parse()->startOfMonth(),
				Carbon::parse()->endOfMonth(),
			]);
		});

		$query->when(request('timeframe') == 'year', function ($q) {
			$q->whereYear('featured_date', date('Y'));
		});

		$data = $query->orderBy('featured_date', 'DESC')
			->paginate(config('settings.result_request'))
			->appends(request()->query())
			->onEachSide(1);

		return $data;
	}

	public static function popularImages()
	{
		$query = Images::join('likes', function ($join) {
			$join->on('likes.images_id', '=', 'images.id')
				->where('images.status', 'active');
		});

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (request('ai_model')) {
			$query->where('images.ai_model', request('ai_model'));
		}

		static::applyCategoryFilter($query);

		//=== Timeframe
		$query->when(request('timeframe') == 'today', function ($q) {
			$q->where('likes.date', '>=', Carbon::today()->toDateString());
		});

		$query->when(request('timeframe') == 'week', function ($q) {
			$q->whereBetween('likes.date', [
				Carbon::parse()->startOfWeek(),
				Carbon::parse()->endOfWeek(),
			]);
		});

		$query->when(request('timeframe') == 'month', function ($q) {
			$q->whereBetween('likes.date', [
				Carbon::parse()->startOfMonth(),
				Carbon::parse()->endOfMonth(),
			]);
		});

		$query->when(request('timeframe') == 'year', function ($q) {
			$q->whereYear('likes.date', date('Y'));
		});

		$data = $query->groupBy('likes.images_id')
			->orderByRaw('COUNT(likes.images_id) desc')
			->selectFieldsRelation()
			->paginate(config('settings.result_request'))
			->appends(request()->query())
			->onEachSide(1);

		return $data;
	}

	public static function commentedImages()
	{
		$query = Images::join('comments', 'images.id', '=', 'comments.images_id')
			->where('images.status', 'active');

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (request('ai_model')) {
			$query->where('images.ai_model', request('ai_model'));
		}

		static::applyCategoryFilter($query);

		//=== Timeframe
		$query->when(request('timeframe') == 'today', function ($q) {
			$q->where('comments.date', '>=', Carbon::today()->toDateString());
		});

		$query->when(request('timeframe') == 'week', function ($q) {
			$q->whereBetween('comments.date', [
				Carbon::parse()->startOfWeek(),
				Carbon::parse()->endOfWeek(),
			]);
		});

		$query->when(request('timeframe') == 'month', function ($q) {
			$q->whereBetween('comments.date', [
				Carbon::parse()->startOfMonth(),
				Carbon::parse()->endOfMonth(),
			]);
		});

		$query->when(request('timeframe') == 'year', function ($q) {
			$q->whereYear('comments.date', date('Y'));
		});

		$data = $query->groupBy('comments.images_id')
			->orderByRaw('COUNT(comments.images_id) desc')
			->selectFieldsRelation()
			->paginate(config('settings.result_request'))
			->appends(request()->query())
			->onEachSide(1);

		return $data;
	}

	public static function viewedImages()
	{
		$query = Images::join('visits', 'images.id', '=', 'visits.images_id')
			->where('images.status', 'active');

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (request('ai_model')) {
			$query->where('images.ai_model', request('ai_model'));
		}

		static::applyCategoryFilter($query);

		//=== Timeframe
		$query->when(request('timeframe') == 'today', function ($q) {
			$q->where('visits.date', '>=', Carbon::today()->toDateString());
		});

		$query->when(request('timeframe') == 'week', function ($q) {
			$q->whereBetween('visits.date', [
				Carbon::parse()->startOfWeek(),
				Carbon::parse()->endOfWeek(),
			]);
		});

		$query->when(request('timeframe') == 'month', function ($q) {
			$q->whereBetween('visits.date', [
				Carbon::parse()->startOfMonth(),
				Carbon::parse()->endOfMonth(),
			]);
		});

		$query->when(request('timeframe') == 'year', function ($q) {
			$q->whereYear('visits.date', date('Y'));
		});

		$data = $query->groupBy('visits.images_id')
			->orderByRaw('COUNT(visits.images_id) desc')
			->selectFieldsRelation()
			->paginate(config('settings.result_request'))
			->appends(request()->query())
			->onEachSide(1);

		return $data;
	}

	public static function downloadsImages()
	{
		$query = Images::join('downloads', 'images.id', '=', 'downloads.images_id')
			->where('images.status', 'active');

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (request('ai_model')) {
			$query->where('images.ai_model', request('ai_model'));
		}

		static::applyCategoryFilter($query);

		//=== Timeframe
		$query->when(request('timeframe') == 'today', function ($q) {
			$q->where('downloads.date', '>=', Carbon::today()->toDateString());
		});

		$query->when(request('timeframe') == 'week', function ($q) {
			$q->whereBetween('downloads.date', [
				Carbon::parse()->startOfWeek(),
				Carbon::parse()->endOfWeek(),
			]);
		});

		$query->when(request('timeframe') == 'month', function ($q) {
			$q->whereBetween('downloads.date', [
				Carbon::parse()->startOfMonth(),
				Carbon::parse()->endOfMonth(),
			]);
		});

		$query->when(request('timeframe') == 'year', function ($q) {
			$q->whereYear('downloads.date', date('Y'));
		});

		$data = $query->groupBy('downloads.images_id')
			->orderByRaw('COUNT(downloads.images_id) desc')
			->selectFieldsRelation()
			->paginate(config('settings.result_request'))
			->appends(request()->query())
			->onEachSide(1);

		return $data;
	}

	public static function copiedImages()
	{
		$query = Images::selectFieldsRelation()
			->where('images.status', 'active')
			->where('images.copies_count', '>', 0);

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (request('ai_model')) {
			$query->where('images.ai_model', request('ai_model'));
		}

		static::applyCategoryFilter($query);

		$data = $query->orderBy('images.copies_count', 'DESC')
			->orderBy('images.id', 'DESC')
			->paginate(config('settings.result_request'))
			->appends(request()->query())
			->onEachSide(1);

		return $data;
	}

	public static function categoryImages($slug)
	{
		$isLegacySuffix = false;
		$category = Categories::with(['subcategories' => function ($q) {
			$q->where('mode', 'on')->select(['id', 'category_id', 'name', 'slug']);
		}])->where('slug', '=', $slug)->where('mode', 'on')->first();

		if (!$category && str_ends_with($slug, '-prompts')) {
			$baseSlug = preg_replace('/-prompts$/', '', $slug);
			$category = Categories::with(['subcategories' => function ($q) {
				$q->where('mode', 'on')->select(['id', 'category_id', 'name', 'slug']);
			}])->where('slug', '=', $baseSlug)->where('mode', 'on')->first();
			if ($category) {
				$isLegacySuffix = true;
			}
		}
		if (!$category) {
			abort(404);
		}

		$images   = Images::selectFieldsRelation()
			->where('status', 'active')
			->where('categories_id', $category->id)
			->orderBy('id', 'DESC')
			->paginate(config('settings.result_request'))
			->onEachSide(1);

		return ['images' => $images, 'category' => $category, 'redirectCanonicalSlug' => $isLegacySuffix ? $category->slug : null];
	}

	public static function subCategoryImages($slug, $subcategory)
	{
		$isLegacySuffix = str_ends_with($slug, '-prompts') || str_ends_with($subcategory, '-prompts');
		$catSlug = str_ends_with($slug, '-prompts') ? preg_replace('/-prompts$/', '', $slug) : $slug;
		$subSlug = str_ends_with($subcategory, '-prompts') ? preg_replace('/-prompts$/', '', $subcategory) : $subcategory;

		$category = Categories::where('slug', '=', $catSlug)->where('mode', 'on')->firstOrFail();
		$subcategoryObj = Subcategories::with(['category:id,name,slug'])
			->where('slug', '=', $subSlug)
			->where('category_id', $category->id)
			->where('mode', 'on')
			->firstOrFail();

		$images   = Images::selectFieldsRelation()
			->where('status', 'active')
			->where('subcategories_id', $subcategoryObj->id)
			->orderBy('id', 'DESC')
			->paginate(config('settings.result_request'))
			->onEachSide(1);

		return [
			'images' => $images,
			'subcategory' => $subcategoryObj,
			'redirectCanonicalPath' => $isLegacySuffix ? ('category/' . $category->slug . '/' . $subcategoryObj->slug) : null,
		];
	}

	public static function aiModelImages($modelName)
	{
		$query = Images::selectFieldsRelation()
			->where('images.status', 'active')
			->whereRaw('LOWER(images.ai_model) = ?', [strtolower($modelName)]);

		if (request('tier') == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if (request('tier') == 'premium' || request('tier') == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		$images = $query->orderBy('images.id', 'DESC')
			->paginate(config('settings.result_request'))
			->onEachSide(1);

		return [
			'images' => $images,
			'modelName' => $modelName,
			'slug' => \Illuminate\Support\Str::slug($modelName),
		];
	}

	public static function tagsImages($tags)
	{
		$tags = trim($tags);
		$sort = request()->get('sort');
		$tier = request()->get('tier');
		$aiModel = request()->get('ai_model');
		$category = request()->get('category');

		$escaped = preg_replace('/([.\\\\+*?\[\^\]$(){}=!<>|:\-])/', '\\\\$1', $tags);
		$pattern = '(^|,)[[:space:]]*' . $escaped . '[[:space:]]*(,|$)';

		$query = Images::selectFieldsRelation()
			->whereRaw("tags REGEXP ?", [$pattern])
			->where('status', 'active');

		if ($tier == 'free') {
			$query->where('images.item_for_sale', 'free');
		} else if ($tier == 'premium' || $tier == 'sale') {
			$query->where('images.item_for_sale', 'sale');
		}

		if (!empty($aiModel)) {
			$query->where('images.ai_model', $aiModel);
		}

		if (!empty($category)) {
			if (is_numeric($category)) {
				$query->where('images.categories_id', (int) $category);
			} else {
				$catObj = \App\Models\Categories::where('slug', $category)->orWhere('name', $category)->first();
				if ($catObj) {
					$query->where('images.categories_id', $catObj->id);
				} else {
					$query->where('images.categories_id', 0);
				}
			}
		}

		if ($sort == 'oldest') {
			$query->orderBy('images.id', 'asc');
		} else {
			$query->orderBy('images.id', 'desc');
		}

		$images = $query->groupBy('id')
			->paginate(config('settings.result_request'))
			->onEachSide(1);

		$title = __('misc.tags') . ' - ' . $tags;

		$total = $images->total();

		return ['images' => $images, 'title' => $title, 'total' => $total, 'tags' => $tags];
	}

	public static function camerasImages($camera)
	{
		$images = Images::selectFieldsRelation()
			->where('camera', 'LIKE', '%' . $camera . '%')
			->where('status', 'active')
			->groupBy('id')
			->orderBy('id', 'desc')
			->paginate(config('settings.result_request'))->onEachSide(1);

		$title = __('misc.photos_taken_with') . ' ' . ucfirst($camera);

		$total = $images->total();

		return ['images' => $images, 'title' => $title, 'total' => $total, 'camera' => $camera];
	}

	public static function colorsImages($colors)
	{
		$images = Images::selectFieldsRelation()
			->where('colors', 'LIKE', '%' . $colors . '%')
			->where('status', 'active')
			->groupBy('id')
			->orderBy('id', 'desc')
			->paginate(config('settings.result_request'))->onEachSide(1);

		$title = __('misc.colors') . ' #' . $colors;

		$total = $images->total();

		return ['images' => $images, 'title' => $title, 'total' => $total, 'colors' => $colors];
	}

	public static function userImages($id)
	{
		$images = Images::selectFieldsRelation()
			->where('user_id', $id)
			->where('status', 'active')
			->groupBy('id')
			->orderBy('id', 'desc')
			->paginate(config('settings.result_request'))
			->onEachSide(1);

		return $images;
	}

	public static function freeImages()
	{
		$sort = request()->get('sort');
		$aiModel = request()->get('ai_model');
		$category = request()->get('category');

		$query = Images::selectFieldsRelation()
			->where('item_for_sale', 'free')
			->where('status', 'active');

		if (!empty($aiModel)) {
			$query->where('images.ai_model', $aiModel);
		}

		if (!empty($category)) {
			if (is_numeric($category)) {
				$query->where('images.categories_id', (int) $category);
			} else {
				$catObj = \App\Models\Categories::where('slug', $category)->orWhere('name', $category)->first();
				if ($catObj) {
					$query->where('images.categories_id', $catObj->id);
				} else {
					$query->where('images.categories_id', 0);
				}
			}
		}

		if ($sort == 'oldest') {
			$query->orderBy('images.id', 'ASC');
		} else {
			$query->orderBy('images.id', 'DESC');
		}

		$data = $query->paginate(config('settings.result_request'))
			->onEachSide(1);

		return $data;
	}

	public static function premiumImages()
	{
		$sort = request()->get('sort');
		$aiModel = request()->get('ai_model');
		$category = request()->get('category');

		$query = Images::selectFieldsRelation()
			->where('item_for_sale', 'sale')
			->where('status', 'active');

		if (!empty($aiModel)) {
			$query->where('images.ai_model', $aiModel);
		}

		if (!empty($category)) {
			if (is_numeric($category)) {
				$query->where('images.categories_id', (int) $category);
			} else {
				$catObj = \App\Models\Categories::where('slug', $category)->orWhere('name', $category)->first();
				if ($catObj) {
					$query->where('images.categories_id', $catObj->id);
				} else {
					$query->where('images.categories_id', 0);
				}
			}
		}

		if ($sort == 'oldest') {
			$query->orderBy('images.id', 'ASC');
		} else {
			$query->orderBy('images.id', 'DESC');
		}

		$data = $query->paginate(config('settings.result_request'))
			->onEachSide(1);

		return $data;
	}

	public static function vectors()
	{
		$data = Images::selectFieldsRelation()
			->where('status', 'active')
			->where('vector', 'yes')
			->orderBy('images.id', 'DESC')
			->paginate(config('settings.result_request'))
			->onEachSide(1);

		return $data;
	}
}
