@extends('layouts.app')

@section('title'){{ __('auth.login').' - ' }}@endsection

@section('content')
  <div class="container-fluid">
        <div class="row">

          @include('auth.partials.auth-showcase')

          <div class="col-sm-6 login-section-wrapper">
            <div class="login-wrapper my-auto">

              <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="{{ url('/') }}" class="logo-login">
                  <img src="{{ url('public/img', $settings->logo) }}" class="logoMain" alt="{{ $settings->title }}" width="145">
                  <img src="{{ url('public/img', $settings->logo_light) }}" class="logoLight" alt="{{ $settings->title }}" width="145">
                </a>
                <a href="{{ url('/') }}" class="d-sm-none text-muted small text-decoration-none">
                  <i class="bi bi-arrow-left me-1"></i> Home
                </a>
              </div>

              <div class="mb-4">
                <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.02em;">Welcome back</h1>
                <p class="text-muted small mb-0">Log in to access your daily prompts and saved collections.</p>
              </div>

              @include('errors.errors-forms')

          			@if (session('login_required'))
          			<div class="alert alert-danger mb-3">
              		<i class="fa fa-exclamation-triangle me-1"></i> {{ is_string(session('login_required')) ? session('login_required') : __('auth.login_required') }}
              		</div>
                @endif

                @php
                  $returnUrl = request('return') ?: (url()->previous() != url()->current() ? url()->previous() : url('/'));
                @endphp

                @if ($settings->facebook_login == 'on' || $settings->twitter_login == 'on' || $settings->google_login == 'on')
                <div class="d-grid gap-2 mb-2">
                  @if ($settings->google_login == 'on')
                    <a href="{{url('oauth/google')}}?return={{ urlencode($returnUrl) }}" class="btn btn-lg btn-google w-100 d-flex align-items-center justify-content-center gap-2 auth-social-btn" data-provider="google">
                      <img src="{{ url('public/img/google.svg') }}" width="20" height="20" alt="Google" />
                      <span>Continue with Google</span>
                    </a>
                  @endif

                  @if ($settings->facebook_login == 'on')
                    <a href="{{url('oauth/facebook')}}?return={{ urlencode($returnUrl) }}" class="btn btn-lg btn-facebook w-100 d-flex align-items-center justify-content-center gap-2 auth-social-btn" data-provider="facebook">
                      <i class="fab fa-facebook"></i>
                      <span>Continue with Facebook</span>
                    </a>
                  @endif

                  @if ($settings->twitter_login == 'on')
                    <a href="{{url('oauth/twitter')}}?return={{ urlencode($returnUrl) }}" class="btn btn-lg btn-twitter w-100 d-flex align-items-center justify-content-center gap-2 auth-social-btn" data-provider="twitter">
                      <i class="fab fa-twitter"></i>
                      <span>Continue with Twitter</span>
                    </a>
                  @endif
                </div>

                <div class="text-muted text-center mb-2 px-1" style="font-size: 11px; line-height: 1.4;">
                  By continuing with social login, you agree to our <a href="{{$settings->link_terms}}" target="_blank" class="text-decoration-underline text-reset">{{__('admin.terms_conditions')}}</a> &amp; <a href="{{$settings->link_privacy}}" target="_blank" class="text-decoration-underline text-reset">{{ trans('admin.privacy_policy') }}</a>.
                </div>

                <small class="btn-block text-center my-3 text-uppercase or" style="font-size: 11px; letter-spacing: 0.06em;">{{ __('misc.or') }}</small>
                @endif

              <form action="{{ url('login') }}" method="post" id="login_form">

                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_url" value="{{ $returnUrl }}">

                <div class="form-floating mb-3">
                 <input type="text" required class="form-control" id="inputemail" value="{{old('email')}}" name="email" placeholder="{{ __('auth.username_or_email') }}" autocomplete="username">
                 <label for="inputemail">{{ __('auth.username_or_email') }}</label>
               </div>

               <div class="form-floating mb-3">
                <input type="password" required class="form-control showHideInput" id="inputepassword" name="password" placeholder="{{ __('auth.password') }}" autocomplete="current-password">
                <label for="inputepassword">{{ __('auth.password') }}</label>

                <span class="input-show-password" id="showHidePassword">
                  <i class="far fa-eye-slash"></i>
                </span>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" name="remember" value="1" id="flexCheckDefault" @if (old('remember')) checked="checked" @endif>
                  <label class="form-check-label small" for="flexCheckDefault">
                    {{ __('auth.remember_me') }}
                  </label>
                </div>
                <a href="{{url('password/reset')}}" class="small text-reset text-decoration-underline">{{ __('auth.forgot_password') }}</a>
              </div>

              @if ($settings->captcha == 'on')
                {!! NoCaptcha::displaySubmit('login_form', 'Log In to Imagine Buddy', [
                  'data-size' => 'invisible', 
                  'class' => 'btn btn-custom w-100 btn-lg auth-cta-btn'
                  ]) !!}
      
                {!! NoCaptcha::renderJs() !!}
              @else

              <button type="submit" id="buttonSubmit" class="btn btn-custom w-100 btn-lg auth-cta-btn">Log In to Imagine Buddy</button>
              @endif

              @if ($settings->captcha == 'on')
                <small class="d-block mt-2 text-muted text-center" style="font-size: 11px;">
                  {{__('misc.protected_recaptcha')}}
                  <a href="https://policies.google.com/privacy" target="_blank" class="text-reset text-decoration-underline">{{__('misc.privacy')}}</a> - <a href="https://policies.google.com/terms" target="_blank" class="text-reset text-decoration-underline">{{__('misc.terms')}}</a>
                </small>
              @endif

              </form>

              @if ($settings->registration_active)
              <div class="text-center mt-4 pt-3 border-top">
                <p class="mb-0 small text-muted">
                  {{ __('auth.not_have_account') }}
                  <a href="{{ url('register') }}{{ $returnUrl ? '?return=' . urlencode($returnUrl) : '' }}" class="fw-semibold text-reset text-decoration-underline ms-1">Create free account</a>
                </p>
              </div>
              @endif

            </div>
          </div>

        </div>
      </div>

      @if (session('required_2fa'))
        @include('includes.modal-2fa')
      @endif

@endsection

@section('javascript')
<script type="text/javascript">
(function() {
  var form = document.getElementById('login_form');
  if (form) {
    form.addEventListener('submit', function() {
      var btn = document.getElementById('buttonSubmit');
      if (btn && !btn.disabled && form.checkValidity()) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Logging in...';
      }
    });
  }
  document.querySelectorAll('.auth-social-btn').forEach(function(el) {
    el.addEventListener('click', function() {
      el.classList.add('disabled');
    });
  });
})();
</script>
@endsection
