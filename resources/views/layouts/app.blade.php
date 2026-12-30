<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="{{ !is_null(request()->cookie('theme')) ? request()->cookie('theme') : $settings->theme }}" id="theme-asset">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('includes.seo_meta')
    <meta name="theme-color" content="{{ $settings->color_default }}">
    <link rel="shortcut icon" href="{{ url('public/img', $settings->favicon) }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">

    @include('includes.css_general')

    @if ($settings->status_pwa)
      @laravelPWA
    @endif
    
    @yield('css')

    @if ($settings->google_analytics != '')
      {!! $settings->google_analytics !!}
    @endif

    @include('includes.meta-pixel')
  </head>
  <body>
    <div class="overlay" data-bs-toggle="offcanvas" data-bs-target="#offcanvas"></div>
  <div class="popout font-default"></div>

  <div class="wrap-loader">
  <div class="progress-wrapper display-none position-absolute w-100" id="progress">
    <div class="progress progress-container">
      <div class="progress-bar progress-bg" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>
    </div>
    <div class="wrap-container">
      <div class="progress-info">
        <div class="progress-percentage">
          <span class="percent">0%</span>
        </div>
      </div>
    </div>

  </div>
  </div>

  @if ($settings->banner_cookies)
  <div class="fixed-bottom">
    <div class="d-flex justify-content-center align-items-center">
      <div class="text-center display-none bg-white showBanner shadow-sm mb-3 mx-2 border">
        {{trans('misc.cookies_text')}}

        <button class="btn btn-sm btn-custom ms-1" id="close-banner">
          {{trans('misc.go_it')}}
        </button>
      </div>
    </div>
  </div>
@endif


    <main>
      @if (! request()->is('login')
          && ! request()->is('register')
          && ! request()->is('password/*')
          )
      @include('includes.navbar')
    @endif

        @yield('content')

    @if (! request()->is('login')
        && ! request()->is('register')
        && ! request()->is('password/*')
        )
      @include('includes.footer')
    @endif

    </main>

    @guest
      @include('includes.modal-auth-copy')
      @if (isset($settings->google_login) && $settings->google_login == 'on' && config('services.google.client_id'))
        <script src="https://accounts.google.com/gsi/client" async defer onload="if (typeof window.initGoogleOneTap === 'function') { window.initGoogleOneTap(); }"></script>
      @endif
    @endguest

    @auth
      @include('includes.modal-complete-profile')
    @endauth

    @include('includes.javascript_general')

    @yield('javascript')

    @include('includes.social-proof-toast')

     <div id="bodyContainer"></div>
     </body>
</html>
