@php 
  $isHomePage = request()->is('/') || request()->is('home'); 
  $isPromptCollection = request()->is('prompts/*') && !request()->is('prompts/free*') && !request()->is('prompts/premium*');
  $isTransparentHeader = $isHomePage || request()->is('prompts') || $isPromptCollection;
@endphp
<header class="py-3 fixed-top {{ $isTransparentHeader ? 'header-home-transparent' : 'shadow-sm bg-white' }}" id="header">
        <div class="container-fluid d-grid gap-3 px-4 align-items-center" style="grid-template-columns: 0fr 2fr;">

            <a href="{{ url('/') }}" class="d-flex align-items-center col-lg-4 link-dark text-decoration-none fw-bold display-6">
              <img src="{{ url('public/img', $settings->logo) }}" class="logoMain" width="110" alt="{{ $settings->title }} - AI Product Photoshoot Prompts" />
              <img src="{{ url('public/img', $settings->logo_light) }}" class="logoLight" width="110" alt="{{ $settings->title }} - AI Product Photoshoot Prompts" />
              <img src="{{ url('public/img', $settings->favicon) }}" class="logo" height="32" alt="{{ $settings->title }} Icon" />
            </a>

          <div class="d-flex align-items-center">
            <form action="{{ url('search') }}" method="get" class="w-100 me-3 position-relative navbar-search-form {{ $isTransparentHeader ? 'home-search-hidden' : '' }}">
              <i class="bi bi-search btn-search bar-search"></i>
              <input type="text" class="form-control rounded-pill ps-5 input-search search-navbar" name="q" value="{{ \App\Services\SearchSecurityGuard::sanitize(request('q')) }}" autocomplete="off" placeholder="{{__('misc.search')}}" required minlength="3">
            </form>

            <!-- Start Nav -->
            <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0 navbar-session">

              <li class="dropdown">
                <a href="javascript:void(0);" class="nav-link px-2 link-dark dropdown-toggle @if (request()->is('prompts*', 'photoshoots*', 'latest*')) fw-bold @endif" id="dropdownPrompts" data-bs-toggle="dropdown" aria-expanded="false">
                  Prompts
                </a>
                <ul class="dropdown-menu dropdown-menu-macos dropdown-menu-lg-end arrow-dm" aria-labelledby="dropdownPrompts">
                  <li>
                    <a class="dropdown-item @if (request()->is('prompts/free*')) active fw-bold @endif" href="{{ url('prompts/free') }}">
                      <i class="bi bi-gift me-2 text-success"></i> Free Prompts
                    </a>
                  </li>
                  @if ($settings->sell_option == 'on')
                  <li>
                    <a class="dropdown-item @if (request()->is('prompts/premium*')) active fw-bold @endif" href="{{ url('prompts/premium') }}">
                      <i class="fa fa-crown me-2 text-warning"></i> Premium Prompts
                    </a>
                  </li>
                  @endif
                  <li>
                    <a class="dropdown-item @if (request()->is('prompts*') && !request()->is('prompts/free*') && !request()->is('prompts/premium*')) active fw-bold @endif" href="{{ url('prompts') }}">
                      <i class="bi bi-layers me-2"></i> All Prompts
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item @if (request()->is('photoshoots*')) active fw-bold @endif" href="{{ url('photoshoots') }}">
                      <i class="bi bi-collection-play me-2"></i> Photoshoots
                    </a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <a class="dropdown-item arrow @if (request()->is('latest*')) active fw-bold @endif" href="{{ url('latest') }}">
                      <strong>{{ __('misc.view_all') }}</strong>
                    </a>
                  </li>
                </ul>
              </li>

              <li>
                <a href="{{url('skills')}}" class="nav-link px-2 link-dark @if (request()->is('skills*')) fw-bold text-color-default @endif">
                  <span class="position-relative d-inline-block">
                    Skills
                    <span class="badge-nav-bubble">NEW</span>
                  </span>
                </a>
              </li>

              @if ($plansActive != 0 && $settings->sell_option == 'on')
                <li><a href="{{url('pricing')}}" class="nav-link px-2 link-dark @if (request()->is('pricing*')) fw-bold @endif">{{__('misc.pricing')}}</a></li>
              @endif

              @if ((\App\Models\HireSetting::getSettings()->status ?? 'on') == 'on')
                <li>
                  <a href="{{url('hire')}}" class="nav-link px-2 link-dark @if (request()->is('hire*')) fw-bold text-color-default @endif d-inline-flex align-items-center">
                    HIRE US
                    <span class="badge ms-1" style="font-size: 0.62rem; font-weight: 700; background: rgba(16, 185, 129, 0.15); color: #059669; border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 9999px; padding: 2px 6px; letter-spacing: 0.03em;">Studio</span>
                  </a>
                </li>
              @endif


              {{-- HIDDEN_NAV: Feed (/feed) --}}
              @if(false)
              @auth
                <li><a href="{{url('feed')}}" class="nav-link px-2 link-dark @if (request()->is('feed*')) fw-bold @endif">{{__('misc.feed')}}</a></li>
              @endauth
              @endif

              <li class="dropdown">
                <a href="javascript:void(0);" class="nav-link px-2 link-dark dropdown-toggle @if (request()->is('blog*', 'ai-models*', 'tags*', 'featured*', 'popular*', 'latest*', 'most/*', 'industry*', 'use-case*', 'marketplace*', 'product*', 'garment*', 'platform-ai-ads*')) fw-bold @endif" id="dropdownExplore" data-bs-toggle="dropdown" aria-expanded="false">
                {{__('misc.explore')}}
              </a>
              <ul class="dropdown-menu dropdown-menu-macos dropdown-menu-lg-end arrow-dm" aria-labelledby="dropdownExplore">
                <li><a class="dropdown-item @if (request()->is('ai-models*')) active fw-bold @endif" href="{{ url('ai-models') }}"><i class="bi bi-cpu me-2"></i> {{ __('misc.ai_models') }}</a></li>
                <li><a class="dropdown-item @if (request()->is('tags*')) active fw-bold @endif" href="{{ url('tags') }}" rel="nofollow"><i class="bi-tags me-2"></i> {{ __('misc.tags') }}</a></li>
                <li><a class="dropdown-item @if (request()->is('blog*')) active fw-bold @endif" href="{{ url('blog') }}"><i class="bi bi-journal-text me-2"></i> Blog</a></li>

                @if (!empty($exploreVerticals))
                <li><hr class="dropdown-divider"></li>
                @foreach ($exploreVerticals as $vertical)
                <li><a class="dropdown-item @if (request()->is($vertical['prefix'] . '*')) active fw-bold @endif" href="{{ url($vertical['prefix']) }}"><i class="bi {{ $vertical['icon'] }} me-2"></i> {{ $vertical['label'] }}</a></li>
                @endforeach
                @endif

                <li><hr class="dropdown-divider"></li>

                <li><a class="dropdown-item @if (request()->is('featured*')) active fw-bold @endif" href="{{ url('featured') }}">{{ __('misc.featured') }}</a></li>
                <li><a class="dropdown-item @if (request()->is('popular*')) active fw-bold @endif" href="{{ url('popular') }}">{{ __('misc.popular') }}</a></li>
                <li><a class="dropdown-item @if (request()->is('latest*')) active fw-bold @endif" href="{{ url('latest') }}">{{ __('misc.latest') }}</a></li>
                @if ($settings->comments)
                <li><a class="dropdown-item @if (request()->is('most/commented*')) active fw-bold @endif" href="{{ url('most/commented') }}">{{__('misc.most_commented')}}</a></li>
              @endif
                <li><a class="dropdown-item @if (request()->is('most/viewed*')) active fw-bold @endif" href="{{ url('most/viewed') }}">{{__('misc.most_viewed')}}</a></li>
                <li><a class="dropdown-item @if (request()->is('most/downloads*')) active fw-bold @endif" href="{{ url('most/downloads') }}">{{__('misc.most_downloads')}}</a></li>
                <li><a class="dropdown-item @if (request()->is('most/copied*')) active fw-bold @endif" href="{{ url('most/copied') }}">{{__('misc.most_copied_prompts')}}</a></li>
              </ul>
              </li>

              <li class="dropdown">
                <a href="javascript:void(0);" class="nav-link px-2 link-dark dropdown-toggle @if (request()->is('category*', 'categories*')) fw-bold @endif" id="dropdownCategories" data-bs-toggle="dropdown" aria-expanded="false">
                  {{__('misc.categories')}}
                </a>
                <ul class="dropdown-menu dropdown-menu-macos dropdown-menu-lg-end arrow-dm" aria-labelledby="dropdownCategories">

                @foreach ($categoriesMain as $category)
                  <li>
                  <a class="dropdown-item @if (request()->is('category/' . $category->slug . '*')) active fw-bold @endif" href="{{ url('category', $category->slug) }}">
                  {{ Lang::has('categories.' . $category->slug) ? __('categories.' . $category->slug) : $category->name }}
                    </a>
                  </li>
                  @endforeach

                  @if ($categoriesCount > 5)
                  <li>
                    <a class="dropdown-item arrow @if (request()->is('categories*')) active fw-bold @endif" href="{{ url('categories') }}">
                      <strong>{{ __('misc.view_all') }}</strong>
                      </a>
                    </li>
                    @endif
                </ul>
              </li>

              @auth
              <li class="position-relative">
              <span class="noti_notifications notify @if (auth()->user()->unseenNotifications()) d-block @else display-none @endif">
              {{ auth()->user()->unseenNotifications() }}
              </span>

              <a href="{{ url('notifications') }}" class="nav-link px-2 link-dark"><i class="bi bi-bell me-2"></i></a>
              </li>

              @if (auth()->user()->authorized_to_upload == 'yes' || auth()->user()->isSuperAdmin())
              <li>
                <a href="{{ url('upload') }}" class="btn btn-custom me-4 animate-up-2 d-none d-lg-block" title="{{ __('users.upload') }}">
                  <strong><i class="bi-cloud-arrow-up-fill me-1"></i> {{ __('users.upload') }}</strong>
                </a>
              </li>
              @endif

              @endauth

            </ul><!-- End Nav -->

                @guest
                  @php
                    $dailyFreeLimit = $settings->daily_limit_prompts ?? 5;
                  @endphp
                  <div class="d-none d-lg-flex align-items-center ms-auto flex-shrink-0">
                    <a class="nav-link link-dark px-3 fw-semibold text-nowrap" href="{{ url('login') }}">
                      {{ __('auth.login') }}
                    </a>
                    <a class="btn btn-custom btn-sm rounded-pill px-3 py-2 ms-1 animate-up-2 text-nowrap fw-bold shadow-sm" href="{{ url('register') }}" style="white-space: nowrap; flex-shrink: 0; line-height: 1.2;">
                      Get {{ $dailyFreeLimit }} Free Prompts Daily
                    </a>
                  </div>
                @endguest


            @auth
            <div class="flex-shrink-0 dropdown">

              <a href="javascript:void(0);" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ Storage::url(config('path.avatar').auth()->user()->avatar) }}" width="32" height="32" class="rounded-circle avatarUser">
              </a>
              <ul class="dropdown-menu dropdown-menu-macos arrow-dm" aria-labelledby="dropdownUser2">
                @include('includes.menu-dropdown')
              </ul>

            </div>
            @endauth

            <a class="ms-3 toggle-menu d-block d-lg-none fs-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvas" href="#">
            <i class="bi-list"></i>
            </a>

          </div><!-- d-flex -->
        </div><!-- container-fluid -->
      </header>

    <div class="offcanvas offcanvas-end w-75" tabindex="-1" id="offcanvas" data-bs-keyboard="false" data-bs-backdrop="false">
    <div class="offcanvas-header">
        <span class="offcanvas-title" id="offcanvas"></span>
        <button type="button" class="btn-close text-reset close-menu-mobile" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-0">
        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-start" id="menu">

          <li>
            <a href="#promptsMobile" data-bs-toggle="collapse" class="nav-link text-truncate link-dark dropdown-toggle @if (request()->is('prompts*', 'photoshoots*', 'latest*')) fw-bold @endif">
              Prompts
            </a>
          </li>

          <div class="collapse ps-3" id="promptsMobile">
            <li>
              <a class="nav-link text-truncate text-muted @if (request()->is('prompts/free*')) fw-bold text-dark @endif" href="{{ url('prompts/free') }}">
                <i class="bi bi-gift me-2 text-success"></i> Free Prompts
              </a>
            </li>
            @if ($settings->sell_option == 'on')
            <li>
              <a class="nav-link text-truncate text-muted @if (request()->is('prompts/premium*')) fw-bold text-dark @endif" href="{{ url('prompts/premium') }}">
                <i class="fa fa-crown me-2 text-warning"></i> Premium Prompts
              </a>
            </li>
            @endif
            <li>
              <a class="nav-link text-truncate text-muted @if (request()->is('prompts*') && !request()->is('prompts/free*') && !request()->is('prompts/premium*')) fw-bold text-dark @endif" href="{{ url('prompts') }}">
                <i class="bi bi-layers me-2"></i> All Prompts
              </a>
            </li>
            <li>
              <a class="nav-link text-truncate text-muted @if (request()->is('photoshoots*')) fw-bold text-dark @endif" href="{{ url('photoshoots') }}">
                <i class="bi bi-collection-play me-2"></i> Photoshoots
              </a>
            </li>
            <li>
              <a class="nav-link text-truncate text-muted arrow @if (request()->is('latest*')) fw-bold text-dark @endif" href="{{ url('latest') }}">
                <strong>{{ __('misc.view_all') }}</strong>
              </a>
            </li>
          </div>

          <li>
            <a href="{{url('skills')}}" class="nav-link link-dark text-truncate @if (request()->is('skills*')) fw-bold text-color-default @endif">
              <span class="position-relative d-inline-block">
                Skills
                <span class="badge-nav-bubble">NEW</span>
              </span>
            </a>
          </li>

          @if ($plansActive != 0 && $settings->sell_option == 'on')
            <li>
              <a href="{{url('pricing')}}" class="nav-link link-dark text-truncate @if (request()->is('pricing*')) fw-bold @endif">
              {{__('misc.pricing')}}
            </a>
          </li>
          @endif

          @if ((\App\Models\HireSetting::getSettings()->status ?? 'on') == 'on')
          <li>
            <a href="{{url('hire')}}" class="nav-link link-dark text-truncate @if (request()->is('hire*')) fw-bold text-color-default @endif d-inline-flex align-items-center">
              HIRE US
              <span class="badge ms-1" style="font-size: 0.62rem; font-weight: 700; background: rgba(16, 185, 129, 0.15); color: #059669; border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 9999px; padding: 2px 6px; letter-spacing: 0.03em;">Studio</span>
            </a>
          </li>
          @endif

          {{-- HIDDEN_NAV: Feed (/feed) --}}
          @if(false)
          @auth
            <li>
            <a href="{{url('feed')}}" class="nav-link link-dark text-truncate @if (request()->is('feed*')) fw-bold @endif">
              {{__('misc.feed')}}
            </a>
            </li>
          @endauth
          @endif

            <li>
                <a href="#explore" data-bs-toggle="collapse" class="nav-link text-truncate link-dark dropdown-toggle @if (request()->is('blog*', 'ai-models*', 'tags*', 'featured*', 'popular*', 'latest*', 'most/*', 'industry*', 'use-case*', 'marketplace*', 'product*', 'garment*', 'platform-ai-ads*')) fw-bold @endif">
                    {{__('misc.explore')}}
                  </a>
            </li>

            <div class="collapse ps-3" id="explore">

              <li><a class="nav-link text-truncate text-muted @if (request()->is('ai-models*')) fw-bold text-dark @endif" href="{{ url('ai-models') }}"><i class="bi bi-cpu me-2"></i> {{ __('misc.ai_models') }}</a></li>
              <li><a class="nav-link text-truncate text-muted @if (request()->is('tags*')) fw-bold text-dark @endif" href="{{ url('tags') }}" rel="nofollow"><i class="bi-tags me-2"></i> {{ __('misc.tags') }}</a></li>
              <li><a class="nav-link text-truncate text-muted @if (request()->is('blog*')) fw-bold text-dark @endif" href="{{ url('blog') }}"><i class="bi bi-journal-text me-2"></i> Blog</a></li>

              @if (!empty($exploreVerticals))
                @foreach ($exploreVerticals as $vertical)
              <li><a class="nav-link text-truncate text-muted @if (request()->is($vertical['prefix'] . '*')) fw-bold text-dark @endif" href="{{ url($vertical['prefix']) }}"><i class="bi {{ $vertical['icon'] }} me-2"></i> {{ $vertical['label'] }}</a></li>
                @endforeach
              @endif

              <li><a class="nav-link text-truncate text-muted @if (request()->is('featured*')) fw-bold text-dark @endif" href="{{ url('featured') }}">{{ __('misc.featured') }}</a></li>
              <li><a class="nav-link text-truncate text-muted @if (request()->is('popular*')) fw-bold text-dark @endif" href="{{ url('popular') }}">{{ __('misc.popular') }}</a></li>
              <li><a class="nav-link text-truncate text-muted @if (request()->is('latest*')) fw-bold text-dark @endif" href="{{ url('latest') }}">{{ __('misc.latest') }}</a></li>
              @if ($settings->comments)
              <li><a class="nav-link text-truncate text-muted @if (request()->is('most/commented*')) fw-bold text-dark @endif" href="{{ url('most/commented') }}">{{__('misc.most_commented')}}</a></li>
            @endif
              <li><a class="nav-link text-truncate text-muted @if (request()->is('most/viewed*')) fw-bold text-dark @endif" href="{{ url('most/viewed') }}">{{__('misc.most_viewed')}}</a></li>
              <li><a class="nav-link text-truncate text-muted @if (request()->is('most/downloads*')) fw-bold text-dark @endif" href="{{ url('most/downloads') }}">{{__('misc.most_downloads')}}</a></li>
              <li><a class="nav-link text-truncate text-muted @if (request()->is('most/copied*')) fw-bold text-dark @endif" href="{{ url('most/copied') }}">{{__('misc.most_copied_prompts')}}</a></li>
            </div>

            <li>
                <a href="#categories" data-bs-toggle="collapse" class="nav-link text-truncate link-dark dropdown-toggle @if (request()->is('category*', 'categories*')) fw-bold @endif">
                    {{__('misc.categories')}}
                  </a>
            </li>

            <div class="collapse ps-3" id="categories">
              @foreach ($categoriesMain as $category)
                <li>
                <a class="nav-link text-truncate text-muted @if (request()->is('category/' . $category->slug . '*')) fw-bold text-dark @endif" href="{{ url('category', $category->slug) }}">
                {{ Lang::has('categories.' . $category->slug) ? __('categories.' . $category->slug) : $category->name }}
                  </a>
                </li>
                @endforeach

                @if ($categoriesCount > 5)
                <li>
                  <a class="nav-link text-truncate text-muted arrow @if (request()->is('categories*')) fw-bold text-dark @endif" href="{{ url('categories') }}">
                    <strong>{{ __('misc.view_all') }}</strong>
                    </a>
                  </li>
                  @endif
            </div>

          @guest
            @php
              $dailyFreeLimit = $settings->daily_limit_prompts ?? 5;
            @endphp
            <li class="p-3 w-100">
              <a href="{{ url('register') }}" class="btn btn-custom d-block w-100 py-2.5 fw-bold mb-2 shadow-sm animate-up-2">
                <i class="bi bi-stars text-warning me-1"></i> Get {{ $dailyFreeLimit }} Free Prompts Daily
              </a>
              <a href="{{ url('login') }}" class="btn btn-outline-dark d-block w-100 py-2 fw-semibold" title="{{ __('auth.login') }}">
                {{ __('auth.login') }}
              </a>
            </li>
          @endguest
        </ul>
    </div>
</div>

@auth
<div class="menuMobile w-100 d-lg-none d-sm-block bg-white shadow-lg p-3 border-top">
	<ul class="list-inline d-flex m-0 text-center">

				<li class="flex-fill">
					<a class="p-3 btn-mobile" href="{{ url('home') }}">
						<i class="bi-house{{ request()->is('/') ? '-fill' : null }} icon-navbar"></i>
					</a>
				</li>

				<li class="flex-fill">
					<a class="p-3 btn-mobile" href="{{ url('latest') }}">
						<i class="bi-compass{{ request()->is('latest') ? '-fill' : null }} icon-navbar"></i>
					</a>
				</li>

        @if (auth()->user()->authorized_to_upload == 'yes' || auth()->user()->isSuperAdmin())
          <li class="flex-fill">
  					<a class="p-3 btn-mobile" href="{{ url('upload') }}">
  						<i class="bi-plus-circle{{ request()->is('upload') ? '-fill' : null }} icon-navbar"></i>
  					</a>
  				</li>
        @endif

			<li class="flex-fill position-relative">
        <span class="noti_notifications notify notify-mobile d-lg-none @if (auth()->user()->unseenNotifications()) d-block @else display-none @endif">
        {{ auth()->user()->unseenNotifications() }}
        </span>

				<a href="{{ url('notifications') }}" class="p-3 btn-mobile position-relative">
					<i class="bi-bell{{ request()->is('notifications') ? '-fill' : null }} icon-navbar"></i>
				</a>
			</li>

      <li class="flex-fill">
				<a href="{{ url(auth()->user()->username) }}" class="p-3 btn-mobile position-relative">

					<i class="bi-person{{ request()->is(auth()->user()->username) ? '-fill' : null }} icon-navbar"></i>
				</a>
			</li>

			</ul>
</div>
@endauth
