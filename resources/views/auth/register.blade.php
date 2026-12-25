@extends('layouts.app')

@section('title'){{ trans('auth.sign_up').' - ' }}@endsection

@section('content')
  <div class="container-fluid">
        <div class="row">

          <div class="col-sm-6 px-0 d-none d-sm-block bg-auth"></div>

          <div class="col-sm-6 login-section-wrapper">
            <a href="{{ url('/') }}" class="mb-4 mb-lg-0 logo-login">
              <img src="{{ url('public/img', $settings->logo) }}" class="logoMain" alt="logo" width="150">
              <img src="{{ url('public/img', $settings->logo_light) }}" class="logoLight" alt="logo" width="150">
            </a>
            <div class="login-wrapper my-auto">

              @include('errors.errors-forms')

              @if (session('status'))
      						<div class="alert alert-success text-center mt-3">
      							<i class="bi bi-stars me-2"></i> {{ session('status') }}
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

                <div class="text-muted small text-center mb-2 px-1" style="font-size: 11px; line-height: 1.4;">
                  By continuing with social login, you agree to our <a href="{{$settings->link_terms}}" target="_blank" class="text-decoration-underline text-reset">{{__('admin.terms_conditions')}}</a> and to receive platform updates. You can opt out anytime in settings.
                </div>

                <small class="btn-block text-center my-3 text-uppercase or">{{ trans('misc.or') }}</small>
                @endif

              <h3 class="login-title">{{ trans('auth.sign_up') }}</h3>
              <div class="alert alert-light border shadow-sm text-center py-2 px-3 mb-3 small rounded-3">
                <i class="bi bi-stars text-warning me-1"></i> Free account includes <strong>{{ isset($settings->daily_limit_prompts) && $settings->daily_limit_prompts == 0 ? strtolower(trans('admin.unlimited')) : ($settings->daily_limit_prompts ?? 5) }} free prompt copies every day</strong>
              </div>

              <form action="{{ url('register') }}" method="post" id="signup_form">

                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_url" value="{{ $returnUrl }}">

                <div class="form-floating mb-3">
                 <input type="email" required class="form-control" id="inputemail" value="{{old('email')}}" name="email" placeholder="{{ trans('auth.email') }}" autocomplete="email" inputmode="email">
                 <label for="inputemail">{{ trans('auth.email') }}</label>
               </div>

               <div class="form-floating mb-3">
                <input type="password" minlength="8" required class="form-control showHideInput" id="inputepassword" name="password" placeholder="{{ trans('auth.password') }}" autocomplete="new-password">
                <label for="inputepassword">{{ trans('auth.password') }} <span class="text-muted small">(8+ characters)</span></label>

                <span class="input-show-password" id="showHidePassword">
                  <i class="far fa-eye-slash"></i>
                </span>
              </div>

              <div class="form-check mb-3">
                <input class="form-check-input" required type="checkbox" name="agree_gdpr" value="1" id="flexCheckDefault" @if (old('agree_gdpr')) checked="checked" @endif>
                <label class="form-check-label" for="flexCheckDefault">
                  {{ trans('admin.i_agree_gdpr') }}

                  <a href="{{$settings->link_terms}}" class="text-decoration-underline" target="_blank">{{__('admin.terms_conditions')}}</a>,
                    <a href="{{$settings->link_privacy}}" target="_blank" class="text-decoration-underline">{{ trans('admin.privacy_policy') }}</a>
                </label>
              </div>

              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="marketing_opt_in" value="1" id="marketingOptInCheck" @if (old('marketing_opt_in')) checked="checked" @endif>
                <label class="form-check-label text-muted small" for="marketingOptInCheck" style="font-size: 12px; line-height: 1.4;">
                  Send me the weekly drop of commercial photoshoot prompts, AI updates, and member discounts. (Optional, 1-click unsubscribe anytime)
                </label>
              </div>

              @if ($settings->captcha == 'on')
                {!! NoCaptcha::displaySubmit('signup_form', __('auth.sign_up'), [
                  'data-size' => 'invisible', 
                  'class' => 'btn w-100 btn-lg btn-custom'
                  ]) !!}
      
                {!! NoCaptcha::renderJs() !!}
              @else

              <button type="submit" id="buttonSubmitRegister" class="btn w-100 btn-lg btn-custom">{{ trans('auth.sign_up') }}</button>
              @endif

              @if ($settings->captcha == 'on')
                <small class="d-block mt-3">
                  {{trans('misc.protected_recaptcha')}}
                  <a href="https://policies.google.com/privacy" target="_blank">{{trans('misc.privacy')}}</a> - <a href="https://policies.google.com/terms" target="_blank">{{trans('misc.terms')}}</a>
                </small>
              @endif

              </form>

              @if ($settings->registration_active == 1)
              <p class="login-wrapper-footer-text mt-3">
                {{ trans('auth.already_have_an_account') }} <a href="{{ url('login') }}{{ $returnUrl ? '?return=' . urlencode($returnUrl) : '' }}" class="text-reset text-decoration-underline">{{ trans('auth.login') }}</a>
              </p>
            @endif

            </div>
          </div>

        </div>
      </div>
@endsection

@section('javascript')
<script type="text/javascript">
(function() {
  var form = document.getElementById('signup_form');
  var formStarted = false;

  if (form) {
    form.addEventListener('focusin', function() {
      if (formStarted) return;
      formStarted = true;
      fetch('{{ url("analytics/event") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ event: 'register_form_start' }),
        keepalive: true
      }).catch(function() {});
    });

    form.addEventListener('submit', function() {
      var btn = document.getElementById('buttonSubmitRegister');
      if (btn && !btn.disabled && form.checkValidity()) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Creating account...';
      }
    });
  }

  document.querySelectorAll('.auth-social-btn').forEach(function(el) {
    el.addEventListener('click', function() {
      var provider = el.getAttribute('data-provider') || 'unknown';
      fetch('{{ url("analytics/event") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ event: 'oauth_click', metadata: { provider: provider, page: 'register' } }),
        keepalive: true
      }).catch(function() {});
      el.classList.add('disabled');
    });
  });
})();
</script>
@endsection
