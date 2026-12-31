<!-- Bootstrap core CSS -->
<link href="{{ asset('public/css/core.min.css') }}?v={{$settings->version}}" rel="stylesheet">
<link href="{{ asset('public/css/bootstrap.min.css') }}?v={{$settings->version}}" rel="stylesheet">
<link href="{{ asset('public/css/bootstrap-icons.css') }}?v={{$settings->version}}" rel="stylesheet">
<link href="{{ asset('public/js/fleximages/jquery.flex-images.css') }}" rel="stylesheet">
<link href="{{ asset('public/css/styles.css') }}?v={{$settings->version}}" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
<style type="text/css">
@if ($settings->custom_css)
  {!! $settings->custom_css !!}
@endif
.home-cover {
  background-image: url('{{ asset('public/img/' . $settings->image_header) }}') !important;
  background-size: cover !important;
  background-position: center center !important;
  background-repeat: no-repeat !important;
}
:root {
  --color-default: {{ $settings->color_default }} !important;
  --bg-auth: url('{{ url('public/img', $settings->image_header) }}');
}

.text-color-default,
.text-theme-default,
.text-mint {
  color: var(--color-default) !important;
}
.bg-color-default,
.bg-theme-default {
  background-color: var(--color-default) !important;
}
.border-color-default,
.border-theme-default {
  border-color: var(--color-default) !important;
}

/* --- Theme Dynamic Styles for Cards --- */
.item-category {
  background-color: var(--bs-card-bg, #ffffff) !important;
  border-color: var(--bs-border-color, #e9ecef) !important;
  transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.3s ease, border-color 0.3s ease;
}

.item-category:hover {
  transform: translateY(-3px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.12) !important;
}

/* Dark Mode Specific Overrides */
[data-bs-theme="dark"] .item-category {
  background-color: var(--bs-dark-bg-subtle, #1e2227) !important;
  border-color: rgba(255, 255, 255, 0.1) !important;
}
/* --- Custom Dynamic Theme Cards --- */
.bg-card-custom {
  background-color: #ffffff !important;
  border-color: #e9ecef !important;
  transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease !important;
}

.bg-card-custom:hover {
  transform: translateY(-3px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
}

.badge-custom {
  background-color: #f8f9fa !important;
  color: #6c757d !important;
  border-color: #e9ecef !important;
}

.title-custom {
  color: #1a1d20 !important;
}

/* --- Dark Mode Active State --- */
[data-bs-theme="dark"] .bg-card-custom {
  background-color: #1e2227 !important;
  border-color: rgba(255, 255, 255, 0.1) !important;
}

[data-bs-theme="dark"] .bg-card-custom:hover {
  background-color: #242930 !important;
  border-color: rgba(0, 214, 144, 0.3) !important;
  box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.4) !important;
}

[data-bs-theme="dark"] .badge-custom {
  background-color: rgba(255, 255, 255, 0.06) !important;
  color: #a0aec0 !important;
  border-color: rgba(255, 255, 255, 0.12) !important;
}

[data-bs-theme="dark"] .title-custom {
  color: #ffffff !important;
}

[data-bs-theme="dark"] .tag-avatar-badge {
  background-color: rgba(0, 214, 144, 0.18) !important;
  color: #00d690 !important;
}

[data-bs-theme="dark"] .collection-1,
[data-bs-theme="dark"] .collection-2 {
  background-color: #14171a !important;
}

/* --- Dynamic Pill Tabs Styling --- */
.category-pills .nav-link {
  color: #6c757d;
  transition: all 0.2s ease;
}

.category-pills .nav-link.active {
  background-color: #00d690 !important;
  color: #ffffff !important;
  box-shadow: 0 0.25rem 0.75rem rgba(0, 214, 144, 0.3) !important;
}

.photoshoot-category-scroll .btn.active,
.blog-category-scroll .btn.active {
  background-color: #00d690 !important;
  border-color: #00d690 !important;
  color: #ffffff !important;
  box-shadow: 0 0.25rem 0.75rem rgba(0, 214, 144, 0.35) !important;
}

.photoshoot-category-scroll .btn.active:hover,
.blog-category-scroll .btn.active:hover {
  background-color: #00c082 !important;
  border-color: #00c082 !important;
  color: #ffffff !important;
}

.blog-category-scroll .btn.active .badge {
  background-color: rgba(255, 255, 255, 0.25) !important;
  color: #ffffff !important;
}

.bg-subtle-custom {
  background-color: #f8f9fa !important;
  border-color: #e9ecef !important;
}

[data-bs-theme="dark"] .bg-subtle-custom {
  background-color: #1e2227 !important;
  border-color: rgba(255, 255, 255, 0.1) !important;
}

[data-bs-theme="dark"] .category-pills .nav-link {
  color: #a0aec0;
}

[data-bs-theme="dark"] .category-pills .nav-link.active {
  background-color: #00d690 !important;
  color: #ffffff !important;
  box-shadow: 0 0.25rem 0.75rem rgba(0, 214, 144, 0.4) !important;
}

/* --- Search Input Styling --- */
.form-control.bg-card-custom:focus {
  border-color: #00d690 !important;
  box-shadow: 0 0 0 0.25rem rgba(0, 214, 144, 0.2) !important;
}

[data-bs-theme="dark"] .form-control.bg-card-custom {
  color: #ffffff !important;
}

[data-bs-theme="dark"] .form-control.bg-card-custom::placeholder {
  color: #a0aec0 !important;
}

/* --- Show Prompt Page Custom Styling --- */
.bg-custom-mint {
  background-color: #00d690 !important;
  color: #ffffff !important;
  font-weight: 600 !important;
}

.breadcrumb-pill-box {
  background-color: #ffffff !important;
  border: 1px solid #e9ecef !important;
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05) !important;
  max-width: 100% !important;
  overflow-x: auto !important;
  -webkit-overflow-scrolling: touch !important;
  scrollbar-width: none !important;
}

.breadcrumb-pill-box::-webkit-scrollbar {
  display: none !important;
}

.breadcrumb-pill-box .breadcrumb {
  flex-wrap: nowrap !important;
  white-space: nowrap !important;
}

.breadcrumb-pill-box .breadcrumb-item {
  display: inline-flex !important;
  align-items: center !important;
  white-space: nowrap !important;
}

[data-bs-theme="dark"] .breadcrumb-pill-box {
  background-color: #1e2227 !important;
  border-color: rgba(255, 255, 255, 0.1) !important;
}

.breadcrumb-pill-box .breadcrumb-item + .breadcrumb-item::before {
  content: ">" !important;
  color: #a0aec0 !important;
  padding-left: 0.5rem !important;
  padding-right: 0.5rem !important;
}

.breadcrumb-pill-box .breadcrumb-item a {
  color: #718096 !important;
  font-weight: 500 !important;
  font-size: 0.86rem !important;
  transition: color 0.2s ease !important;
  white-space: nowrap !important;
}

.breadcrumb-pill-box .breadcrumb-item a:hover {
  color: #00d690 !important;
}

.breadcrumb-pill-box .breadcrumb-item.active {
  min-width: 0 !important;
}

.breadcrumb-pill-box .breadcrumb-item.active .badge {
  max-width: 155px;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  white-space: nowrap !important;
  display: inline-block !important;
  vertical-align: middle !important;
}

@media (min-width: 576px) {
  .breadcrumb-pill-box .breadcrumb-item.active .badge {
    max-width: 260px;
  }
}

@media (min-width: 992px) {
  .breadcrumb-pill-box .breadcrumb-item.active .badge {
    max-width: 420px;
  }
}

@media (max-width: 575.98px) {
  .breadcrumb-pill-box {
    padding-left: 0.85rem !important;
    padding-right: 0.85rem !important;
    padding-top: 0.35rem !important;
    padding-bottom: 0.35rem !important;
  }
  .breadcrumb-pill-box .breadcrumb-item a {
    font-size: 0.8rem !important;
  }
  .breadcrumb-pill-box .breadcrumb-item + .breadcrumb-item::before {
    padding-left: 0.35rem !important;
    padding-right: 0.35rem !important;
    font-size: 0.75rem !important;
  }
  .breadcrumb-pill-box .breadcrumb-item.active .badge {
    font-size: 0.78rem !important;
    padding: 0.25rem 0.65rem !important;
  }
}

[data-bs-theme="dark"] .breadcrumb-pill-box .breadcrumb-item a {
  color: #a0aec0 !important;
}

[data-bs-theme="dark"] .breadcrumb-pill-box .breadcrumb-item a:hover {
  color: #00d690 !important;
}

/* --- Edit & Delete Pill Buttons --- */
.btn-outline-blue-pill {
  border: 1.5px solid #3b82f6 !important;
  color: #3b82f6 !important;
  background-color: #ffffff !important;
  transition: all 0.2s ease !important;
}

.btn-outline-blue-pill:hover {
  background-color: #3b82f6 !important;
  color: #ffffff !important;
}

.btn-outline-red-pill {
  border: 1.5px solid #ef4444 !important;
  color: #ef4444 !important;
  background-color: #ffffff !important;
  transition: all 0.2s ease !important;
}

.btn-outline-red-pill:hover {
  background-color: #ef4444 !important;
  color: #ffffff !important;
}

/* --- Action Pill Buttons with Icon Circle (Like & Collection) --- */
.btn-outline-pill-action {
  border: 1.5px solid #d1d5db !important;
  color: #1f2937 !important;
  background-color: #ffffff !important;
  transition: all 0.2s ease !important;
}

.btn-outline-pill-action:hover {
  border-color: #00d690 !important;
  color: #00d690 !important;
}

/* --- Liked Active State Styling --- */
.btn-outline-pill-action.active,
.btn-outline-pill-action.btn-liked {
  border-color: #ef4444 !important;
}

.btn-outline-pill-action.active .textLike,
.btn-outline-pill-action.btn-liked .textLike {
  color: #ef4444 !important;
}

.btn-outline-pill-action.active .action-icon-circle i,
.btn-outline-pill-action.btn-liked .action-icon-circle i {
  color: #ef4444 !important;
}

.btn-outline-pill-action .action-icon-circle {
  width: 28px;
  height: 28px;
  background-color: #f3f4f6;
  color: #374151;
  font-size: 13px;
  transition: background-color 0.2s ease, color 0.2s ease;
}

.btn-outline-pill-action:hover .action-icon-circle {
  background-color: #00d690;
  color: #ffffff;
}

[data-bs-theme="dark"] .btn-outline-blue-pill {
  background-color: transparent !important;
}

[data-bs-theme="dark"] .btn-outline-red-pill {
  background-color: transparent !important;
}

[data-bs-theme="dark"] .btn-outline-pill-action {
  border-color: #374151 !important;
  color: #f3f4f6 !important;
  background-color: transparent !important;
}

[data-bs-theme="dark"] .btn-outline-pill-action .action-icon-circle {
  background-color: #374151;
  color: #f3f4f6;
}

/* --- Main Prompt Card Box & Action Buttons --- */
.prompt-card-box-custom {
  background-color: #f8fafc !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 28px !important;
}

[data-bs-theme="dark"] .prompt-card-box-custom {
  background-color: #1a202c !important;
  border-color: #2d3748 !important;
}

.prompt-inner-content-box {
  background-color: #ffffff !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 20px !important;
}

[data-bs-theme="dark"] .prompt-inner-content-box {
  background-color: #2d3748 !important;
  border-color: #4a5568 !important;
}

/* --- Left Sticky Image Card Box --- */
[data-bs-theme="dark"] .left-image-card-box {
  background-color: #1a202c !important;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;
}

.btn-outline-custom {
  border-color: #e2e8f0;
  color: #4a5568;
  background-color: transparent;
  transition: all 0.2s ease;
}

.btn-outline-custom:hover {
  border-color: #00d690;
  color: #00d690;
  background-color: rgba(0, 214, 144, 0.05);
}

[data-bs-theme="dark"] .btn-outline-custom {
  border-color: #2d3748;
  color: #cbd5e0;
}

[data-bs-theme="dark"] .btn-outline-custom:hover {
  border-color: #00d690;
  color: #00d690;
  background-color: rgba(0, 214, 144, 0.1);
}

.sticky-preview-container {
  position: -webkit-sticky;
  position: sticky;
  top: 90px;
  z-index: 10;
}

/* --- Standardized Prompt Card Dynamic Masonry Layout System --- */
.flex-images {
  display: block !important;
  column-count: 3 !important;
  column-gap: 1.25rem !important;
  overflow: visible !important;
  height: auto !important;
  margin: 0 !important;
  padding: 0 !important;
  box-sizing: border-box !important;
}

.flex-images .item {
  width: 100% !important;
  max-width: 100% !important;
  min-width: 0 !important;
  display: inline-block !important;
  break-inside: avoid !important;
  page-break-inside: avoid !important;
  -webkit-column-break-inside: avoid !important;
  margin: 0 !important;
  padding: 0 0 1.25rem 0 !important;
  background: transparent !important;
  background-color: transparent !important;
  border: none !important;
  box-shadow: none !important;
  float: none !important;
  box-sizing: border-box !important;
  height: auto !important;
  vertical-align: top !important;
}

[data-bs-theme="dark"] .flex-images .item,
[data-theme="dark"] .flex-images .item,
body.dark-mode .flex-images .item {
  background: transparent !important;
  background-color: transparent !important;
  box-shadow: none !important;
}

@media (max-width: 991px) {
  .flex-images {
    column-count: 2 !important;
    column-gap: 1.25rem !important;
  }
  .flex-images .item {
    padding: 0 0 1.25rem 0 !important;
  }
}

@media (max-width: 575px) {
  .flex-images {
    column-count: 1 !important;
    column-gap: 0 !important;
  }
  .flex-images .item {
    padding: 0 0 1rem 0 !important;
  }
}

/* Visually hide crawlable pagination when JS infinite scroll is active without removing links from DOM */
.infinite-pagination-sr {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0, 0, 0, 0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}

/* --- Navbar Homepage Scroll Search & Header Transition --- */
#header {
  transition: background-color 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease !important;
  z-index: 1030;
}

/* Light Mode: Transparent Header (homepage hero top) */
#header.header-home-transparent {
  background-color: transparent !important;
  background: transparent !important;
  box-shadow: none !important;
  border-bottom: none !important;
}

#header.header-home-transparent .link-dark,
#header.header-home-transparent .nav-link,
#header.header-home-transparent .toggle-menu {
  color: #ffffff !important;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.4);
}

/* Light Mode: Solid Header (scrolled on homepage or on subpages) */
#header:not(.header-home-transparent),
#header.bg-white {
  background-color: #ffffff !important;
  border-bottom: 1px solid #e9ecef !important;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
}

#header:not(.header-home-transparent) .navbar-session a.nav-link,
#header:not(.header-home-transparent) .link-dark,
#header:not(.header-home-transparent) .toggle-menu,
#header.bg-white .navbar-session a.nav-link,
#header.bg-white .link-dark,
#header.bg-white .toggle-menu {
  color: #1e293b !important;
}

#header:not(.header-home-transparent) .navbar-session a.nav-link:hover,
#header:not(.header-home-transparent) .link-dark:hover,
#header.bg-white .navbar-session a.nav-link:hover,
#header.bg-white .link-dark:hover {
  color: #00d690 !important;
}

#header:not(.header-home-transparent) .navbar-session a.nav-link.fw-bold,
#header.bg-white .navbar-session a.nav-link.fw-bold {
  color: #0f172a !important;
}

/* Skills Nav "NEW" Speech Bubble Badge */
.badge-nav-bubble {
  position: absolute;
  top: -8px;
  right: -13px;
  background-color: #00D690;
  color: #ffffff !important;
  font-size: 0.52rem;
  font-weight: 800;
  line-height: 1;
  padding: 2.5px 4.5px;
  border-radius: 3px;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  box-shadow: 0 2px 5px rgba(0, 214, 144, 0.4);
  pointer-events: none;
  z-index: 10;
}
.badge-nav-bubble::after {
  content: "";
  position: absolute;
  bottom: -3px;
  left: 3px;
  width: 0;
  height: 0;
  border-style: solid;
  border-width: 3.5px 3.5px 0 0;
  border-color: #00D690 transparent transparent transparent;
}

#header:not(.header-home-transparent) .search-navbar,
#header.bg-white .search-navbar {
  background-color: #f1f5f9 !important;
  border: 1px solid #e2e8f0 !important;
  color: #0f172a !important;
}

#header:not(.header-home-transparent) .search-navbar:focus,
#header.bg-white .search-navbar:focus {
  background-color: #ffffff !important;
  border-color: #00d690 !important;
  box-shadow: 0 0 0 0.2rem rgba(0, 214, 144, 0.15) !important;
}

#header:not(.header-home-transparent) .search-navbar::placeholder,
#header.bg-white .search-navbar::placeholder {
  color: #64748b !important;
}

#header:not(.header-home-transparent) .bar-search,
#header.bg-white .bar-search {
  color: #64748b !important;
}

/* ========================================================
   DARK MODE OPTIMIZATION FOR HEADER, DROPDOWNS & MOBILE
======================================================== */
[data-bs-theme="dark"] #header:not(.header-home-transparent),
[data-bs-theme="dark"] #header.bg-white {
  background-color: #12171d !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.45) !important;
}

[data-bs-theme="dark"] #header .navbar-session a.nav-link,
[data-bs-theme="dark"] #header .link-dark,
[data-bs-theme="dark"] #header .toggle-menu {
  color: #cbd5e1 !important;
}

[data-bs-theme="dark"] #header .navbar-session a.nav-link:hover,
[data-bs-theme="dark"] #header .link-dark:hover {
  color: #00d690 !important;
}

[data-bs-theme="dark"] #header .navbar-session a.nav-link.fw-bold {
  color: #ffffff !important;
}

[data-bs-theme="dark"] #header .search-navbar {
  background-color: rgba(255, 255, 255, 0.08) !important;
  border: 1px solid rgba(255, 255, 255, 0.12) !important;
  color: #ffffff !important;
}

[data-bs-theme="dark"] #header .search-navbar:focus {
  background-color: rgba(255, 255, 255, 0.12) !important;
  border-color: #00d690 !important;
  box-shadow: 0 0 0 0.2rem rgba(0, 214, 144, 0.2) !important;
}

[data-bs-theme="dark"] #header .search-navbar::placeholder {
  color: #94a3b8 !important;
}

[data-bs-theme="dark"] #header .bar-search {
  color: #94a3b8 !important;
}

/* Dark mode dropdowns */
[data-bs-theme="dark"] #header .dropdown-menu {
  background-color: #1a202c !important;
  border: 1px solid rgba(255, 255, 255, 0.1) !important;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5) !important;
}

[data-bs-theme="dark"] #header .dropdown-item {
  color: #cbd5e1 !important;
}

[data-bs-theme="dark"] #header .dropdown-item:hover,
[data-bs-theme="dark"] #header .dropdown-item:focus {
  background-color: #242c38 !important;
  color: #00d690 !important;
}

[data-bs-theme="dark"] #header .dropdown-item.active {
  background-color: #00d690 !important;
  color: #ffffff !important;
}

[data-bs-theme="dark"] #header .dropdown-divider {
  border-color: rgba(255, 255, 255, 0.08) !important;
}

/* Dark mode mobile offcanvas */
[data-bs-theme="dark"] .offcanvas {
  background-color: #12171d !important;
  color: #f1f5f9 !important;
}

[data-bs-theme="dark"] .offcanvas .nav-link {
  color: #cbd5e1 !important;
}

[data-bs-theme="dark"] .offcanvas .nav-link:hover {
  color: #00d690 !important;
}

[data-bs-theme="dark"] .offcanvas .nav-link.fw-bold {
  color: #ffffff !important;
}

[data-bs-theme="dark"] .offcanvas .btn-close {
  filter: invert(1) brightness(1.5);
}

/* Header logo display rules */
#header .logoMain,
#header .logoLight,
#header .logo {
  display: none !important;
}

@media (max-width: 991.98px) {
  #header .logo {
    display: block !important;
  }
  [data-bs-theme="dark"] #header .logo {
    filter: invert(1);
  }
}

@media (min-width: 992px) {
  #header .logo {
    display: none !important;
  }

  /* Default Desktop Light mode solid: show logoMain */
  #header:not(.header-home-transparent) .logoMain {
    display: block !important;
  }
  #header:not(.header-home-transparent) .logoLight {
    display: none !important;
  }

  /* Transparent header (homepage hero): show logoLight */
  #header.header-home-transparent .logoMain {
    display: none !important;
  }
  #header.header-home-transparent .logoLight {
    display: block !important;
  }

  /* Dark mode: ALWAYS show logoLight */
  [data-bs-theme="dark"] #header .logoMain {
    display: none !important;
  }
  [data-bs-theme="dark"] #header .logoLight {
    display: block !important;
  }
}

/* Auth Pages (Login / Register / Password Recovery) logo display rules */
.logo-login {
  display: inline-block !important;
}
.logo-login .logoMain {
  display: inline-block !important;
}
.logo-login .logoLight {
  display: none !important;
}
[data-bs-theme="dark"] .logo-login .logoMain {
  display: none !important;
}
[data-bs-theme="dark"] .logo-login .logoLight {
  display: inline-block !important;
}


.navbar-search-form {
  transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease !important;
}

.navbar-search-form.home-search-hidden {
  opacity: 0 !important;
  visibility: hidden !important;
  transform: translateY(-8px) !important;
  pointer-events: none !important;
}
</style>
@auth
@if ($settings->push_notification_status)
<script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
<script>
  const myDeviceKeysId = {!! json_encode(auth()->user()->oneSignalDevices->pluck('player_id')->all()) !!};

  var OneSignal = window.OneSignal || [];
    var initConfig = {
      appId: "{{ $settings->onesignal_appid }}",
      autoResubscribe: true,
      safari_web_id: "web.onesignal.auto.0c986762-0fae-40b1-a5f6-ee95f7275a97",
      notifyButton: {
        enable: false,
      },
      welcomeNotification: {
        message: "{{ __('misc.notifications_activated_successfully') }}"
      },
      persistNotification: true,

      promptOptions: {
      slidedown: {
        prompts: [
          {
            type: "push", // current types are "push" & "category"
            autoPrompt: true,
            text: {
              /* limited to 90 characters */
              actionMessage: "{{ __('misc.push_notification_title', ['app' => $settings->title]) }}",
              /* acceptButton limited to 15 characters */
              acceptButton: "{{ __('misc.activate') }}",
              /* cancelButton limited to 15 characters */
              cancelButton: "{{ __('misc.maybe_later') }}"
            },
            delay: {
              pageViews: 1,
              timeDelay: 20
            }
          }
        ]
      }
    }
    // END promptOptions,
    };
 

  OneSignal.push(function () {
        OneSignal.SERVICE_WORKER_PARAM = { scope: '/public/js/' };
        OneSignal.SERVICE_WORKER_PATH = 'public/js/OneSignalSDKWorker.js'
        OneSignal.SERVICE_WORKER_UPDATER_PATH = 'public/js/OneSignalSDKWorker.js'
        OneSignal.init(initConfig);

        OneSignal.showSlidedownPrompt();
    });

  OneSignal.push(function() {

    // Get User Id
    OneSignal.getUserId(function(userId) {
      pushUserId = userId;

      if (pushUserId !== null) {
        var isRegisterDevice = $.inArray(pushUserId, myDeviceKeysId);
        if (isRegisterDevice === -1) {
          $.post("{{ url('api/device/register') }}", {player_id: pushUserId, user_id: {{ auth()->id() }} });
        }
      }
    });

    OneSignal.isPushNotificationsEnabled(function(isEnabled) {
    if (isEnabled)
      console.log("Push notifications are enabled!");
    else
      console.log("Push notifications are not enabled yet.");
  });
    
  // Subscription Change
	OneSignal.on("subscriptionChange", 
  function(isSubscribed) {

    OneSignal.push(function() {
        OneSignal.getUserId(function(userId) {
          pushUserId = userId;

        if (isSubscribed == false) {
        $.get("{{ url('api/device/delete') }}", {player_id: pushUserId});
      } else {
            $.post("{{ url('api/device/register') }}", {player_id: pushUserId, user_id: {{ auth()->id() }} });
          }});

        });
      });
});
</script>
@endif

@endauth

<script type="text/javascript">
var URL_BASE = "{{ url('/') }}";
var lang = '{{ session('locale') }}';
var _title = document.title ? document.title.replace(/^\(\d+\)\s*/, '') : '{{ e($settings->title) }}';
var session_status = "{{ auth()->check() ? 'on' : 'off' }}";
var colorStripe = '#000000';
var copiedSuccess = "{{ __('misc.copied_success') }}";
var error = "{{__('misc.error')}}";
var error_oops = "{{__('misc.error_oops')}}";
var resending_code = "{{__('misc.resending_code')}}";
var isProfile = {{ (request()->route() && request()->route()->named('profile')) ? 'true' : 'false' }};
var download = '{{__('misc.download')}}';
var downloading = '{{__('misc.downloading')}}';
var announcement_cookie = "{{$settings->announcement_cookie}}";
var ok = "{{__('misc.ok')}}";
var darkMode = "{{ __('misc.dark_mode') }}";
var lightMode = "{{ __('misc.light_mode') }}";

@auth
var stripeKey = "{{ PaymentGateways::where('id', 2)->where('enabled', '1')->first() ? env('STRIPE_KEY') : false }}";
var delete_confirm = "{{__('misc.delete_confirm')}}";
var confirm_delete = "{{ __('misc.yes') }}";
var cancel_confirm = "{{ __('misc.no') }}";
var your_subscribed = "{{__('misc.your_subscribed')}}";
var formats_available = "{{ __('misc.formats_available') }}";
var max_size_upload = "{{__('misc.max_size_upload').' '.Helper::formatBytes(1048576)}}";
var thanks = "{{ __('misc.thanks') }}";
@endauth
</script>

<style type="text/css">

@if ($settings->custom_css)
  {!! $settings->custom_css !!}
@endif

.home-cover {
  background-image: url('{{ asset('public/img/' . $settings->image_header) }}') !important;
  background-size: cover !important;
  background-position: center center !important;
  background-repeat: no-repeat !important;
}
:root {
  --color-default: {{ $settings->color_default }} !important;
  --bg-auth: url('{{ url('public/img', $settings->image_header) }}');
}

/* --- Modern AI Prompt Card Custom Styling --- */
.prompt-card-container {
  background-color: #ffffff !important;
}

.prompt-card-bg {
  background-color: #ffffff !important;
}

.prompt-card-info-bg {
  background-color: #ffffff !important;
}

.prompt-card-top-bar {
  opacity: 0.88;
  transition: opacity 0.25s ease-in-out;
}

.prompt-card-item:hover .prompt-card-top-bar,
.guide-prompt-card-wrapper:hover .prompt-card-top-bar {
  opacity: 1;
}

.prompt-glass-badge {
  font-size: 11px;
  font-weight: 600 !important;
  color: #ffffff !important;
  background-color: rgba(15, 23, 42, 0.42) !important;
  backdrop-filter: blur(10px) saturate(150%) !important;
  -webkit-backdrop-filter: blur(10px) !important;
  border: 1px solid rgba(255, 255, 255, 0.22) !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12) !important;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.45) !important;
  letter-spacing: 0.2px !important;
  line-height: 1.2 !important;
  transition: background-color 0.2s ease, border-color 0.2s ease;
}

.prompt-card-item:hover .prompt-glass-badge,
.guide-prompt-card-wrapper:hover .prompt-glass-badge,
.photoshoot-card:hover .prompt-glass-badge,
.lookbook-hero-preview:hover .prompt-glass-badge {
  background-color: rgba(15, 23, 42, 0.65) !important;
  border-color: rgba(255, 255, 255, 0.35) !important;
}

.prompt-badge-circle {
  background-color: rgba(255, 255, 255, 0.85) !important;
  backdrop-filter: blur(8px) !important;
  -webkit-backdrop-filter: blur(8px) !important;
  border: 1px solid rgba(255, 255, 255, 0.5) !important;
  color: #1e293b !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
  transition: transform 0.2s ease, background-color 0.2s ease;
}

.prompt-badge-circle:hover {
  background-color: #ffffff !important;
  transform: scale(1.05);
}

.prompt-badge-circle-text {
  color: #1e293b !important;
}

.prompt-free-badge {
  background-color: rgba(0, 184, 124, 0.88) !important;
  backdrop-filter: blur(8px) !important;
  -webkit-backdrop-filter: blur(8px) !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  font-size: 10px !important;
  letter-spacing: 0.5px !important;
  padding: 4px 9px !important;
  line-height: 1.2 !important;
  box-shadow: 0 2px 8px rgba(0, 184, 124, 0.35) !important;
  text-transform: uppercase !important;
  border: 1px solid rgba(255, 255, 255, 0.3) !important;
}

.prompt-card-title,
.photoshoot-card-title {
  white-space: normal !important;
  word-break: break-word !important;
  overflow-wrap: break-word !important;
}

.prompt-title-link {
  color: #090d16 !important;
  display: inline-block !important;
  width: 100% !important;
}

.line-clamp-2 {
  display: -webkit-box !important;
  -webkit-line-clamp: 2 !important;
  -webkit-box-orient: vertical !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  white-space: normal !important;
}

.prompt-snippet-text {
  color: #94a3b8 !important;
  line-height: 1.4 !important;
}

.btn-explore-product {
  background-color: #f1f5f9 !important;
  color: #1e293b !important;
  border: 1px solid #e2e8f0 !important;
  font-size: 12px !important;
  font-weight: 700 !important;
  padding: 0 12px !important;
  height: 36px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  border-radius: 50rem !important;
  text-decoration: none !important;
  transition: all 0.2s ease !important;
  max-width: 185px !important;
  white-space: nowrap !important;
}

.btn-explore-product:hover {
  background-color: #00df81 !important;
  color: #041209 !important;
  border-color: #00df81 !important;
  transform: translateY(-1px) !important;
}

.prompt-author-pill {
  background-color: #f1f5f9 !important;
  color: #1e293b !important;
  max-width: 185px !important;
}

.prompt-share-btn {
  background-color: #f1f5f9 !important;
  color: #334155 !important;
}

.prompt-copy-btn {
  background-color: #111827 !important;
  border-color: #111827 !important;
  color: #ffffff !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  padding: 0 4px 0 14px !important;
  height: 36px !important;
  border-radius: 50rem !important;
  gap: 8px !important;
  font-weight: 700 !important;
  font-size: 13px !important;
  line-height: 1 !important;
  border: 1px solid transparent !important;
}

.prompt-copy-btn .prompt-copy-text {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  line-height: 1;
  margin: 0 !important;
  padding: 0 !important;
  font-weight: 700;
  font-size: 13px;
}

.prompt-copy-icon-bg {
  background-color: #ffffff !important;
  color: #111827 !important;
  width: 28px !important;
  height: 28px !important;
  min-width: 28px !important;
  border-radius: 50% !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-size: 12px !important;
  flex-shrink: 0 !important;
  margin: 0 !important;
}

.prompt-copy-icon-bg i {
  line-height: 1 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
}

/* Dark Mode Overrides */
[data-bs-theme="dark"] .prompt-card-container,
[data-theme="dark"] .prompt-card-container,
body.dark-mode .prompt-card-container {
  background-color: #1e293b !important;
}

[data-bs-theme="dark"] .prompt-card-bg,
[data-theme="dark"] .prompt-card-bg,
body.dark-mode .prompt-card-bg {
  background-color: #1e293b !important;
}

[data-bs-theme="dark"] .prompt-card-info-bg,
[data-theme="dark"] .prompt-card-info-bg,
body.dark-mode .prompt-card-info-bg {
  background-color: #1e293b !important;
}

[data-bs-theme="dark"] .prompt-title-link,
[data-theme="dark"] .prompt-title-link,
body.dark-mode .prompt-title-link {
  color: #f8fafc !important;
}

[data-bs-theme="dark"] .prompt-snippet-text,
[data-theme="dark"] .prompt-snippet-text,
body.dark-mode .prompt-snippet-text {
  color: #94a3b8 !important;
}

[data-bs-theme="dark"] .prompt-author-pill,
[data-theme="dark"] .prompt-author-pill,
body.dark-mode .prompt-author-pill {
  background-color: #334155 !important;
  color: #e2e8f0 !important;
}

[data-bs-theme="dark"] .btn-explore-product,
[data-theme="dark"] .btn-explore-product,
body.dark-mode .btn-explore-product {
  background-color: #334155 !important;
  color: #f1f5f9 !important;
  border-color: rgba(255, 255, 255, 0.12) !important;
}

[data-bs-theme="dark"] .btn-explore-product:hover,
[data-theme="dark"] .btn-explore-product:hover,
body.dark-mode .btn-explore-product:hover {
  background-color: #00df81 !important;
  color: #041209 !important;
  border-color: #00df81 !important;
}

[data-bs-theme="dark"] .prompt-share-btn,
[data-theme="dark"] .prompt-share-btn,
body.dark-mode .prompt-share-btn {
  background-color: #334155 !important;
  color: #e2e8f0 !important;
}

[data-bs-theme="dark"] .prompt-copy-btn,
[data-theme="dark"] .prompt-copy-btn,
body.dark-mode .prompt-copy-btn {
  background-color: var(--color-default) !important;
  border-color: var(--color-default) !important;
  color: #ffffff !important;
}

[data-bs-theme="dark"] .prompt-copy-icon-bg,
[data-theme="dark"] .prompt-copy-icon-bg,
body.dark-mode .prompt-copy-icon-bg {
  background-color: #ffffff !important;
  color: var(--color-default) !important;
}

.prompt-card-item {
  border-radius: 20px !important;
  border: 1px solid #e2e8f0 !important;
  overflow: hidden !important;
  box-sizing: border-box !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.2s ease !important;
}

.prompt-card-item:hover {
  transform: translateY(-5px) !important;
  border-color: #cbd5e1 !important;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
}

[data-bs-theme="dark"] .prompt-card-item,
[data-theme="dark"] .prompt-card-item,
body.dark-mode .prompt-card-item {
  border: 1px solid rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .prompt-card-item:hover,
[data-theme="dark"] .prompt-card-item:hover,
body.dark-mode .prompt-card-item:hover {
  border-color: rgba(255, 255, 255, 0.18) !important;
}

.prompt-card-wrapper {
  border-radius: 20px !important;
  border: 1px solid rgba(0, 0, 0, 0.06);
}

.flex-images .item img.prompt-card-img,
.guide-prompt-card-wrapper img.prompt-card-img,
img.prompt-card-img {
  width: 100% !important;
  height: auto !important;
  max-height: none !important;
  object-fit: contain !important;
  display: block !important;
}

/* Prompt Card Dynamic Media Frame & Carousel */
.prompt-card-media-wrapper {
  position: relative;
  overflow: hidden;
  width: 100%;
  height: auto;
  display: block;
}

.prompt-card-carousel {
  position: relative;
  width: 100%;
  height: auto;
  border-radius: inherit;
  overflow: hidden;
}

.prompt-carousel-track {
  position: relative;
  width: 100%;
  height: auto;
  border-radius: inherit;
}

.prompt-carousel-slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
  transition: opacity 0.25s ease-in-out;
  border-radius: inherit;
  z-index: 1;
}

.prompt-carousel-slide.active {
  position: relative !important;
  opacity: 1 !important;
  visibility: visible !important;
  pointer-events: auto !important;
  z-index: 2 !important;
  display: block !important;
  width: 100% !important;
  height: auto !important;
}

.prompt-carousel-slide:not(.active) img.prompt-card-img {
  width: 100% !important;
  height: 100% !important;
  object-fit: contain !important;
}

.prompt-carousel-arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 12;
  width: 32px;
  height: 32px;
  min-width: 32px;
  padding: 0 !important;
  border-radius: 50% !important;
  background-color: rgba(17, 24, 39, 0.65) !important;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  color: #ffffff !important;
  border: 1px solid rgba(255, 255, 255, 0.25) !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  cursor: pointer;
  opacity: 0;
  transition: opacity 0.25s ease, background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  pointer-events: auto;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}

.prompt-carousel-arrow i {
  font-size: 13px;
  line-height: 1;
  font-weight: 700;
  color: #ffffff !important;
}

.prompt-carousel-prev {
  left: 10px;
}

.prompt-carousel-next {
  right: 10px;
}

.prompt-card-item:hover .prompt-carousel-arrow,
.guide-prompt-card-wrapper:hover .prompt-carousel-arrow,
.prompt-card-carousel:hover .prompt-carousel-arrow {
  opacity: 0.9 !important;
}

.prompt-carousel-arrow:hover {
  opacity: 1 !important;
  background-color: rgba(17, 24, 39, 0.95) !important;
  transform: translateY(-50%) scale(1.1);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.35);
}

.prompt-carousel-arrow:active {
  transform: translateY(-50%) scale(0.95);
}

.prompt-carousel-dots {
  z-index: 10;
  pointer-events: auto !important;
}

.prompt-carousel-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.55);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  display: inline-block;
  cursor: pointer !important;
  pointer-events: auto !important;
}

.prompt-carousel-dot.active {
  width: 16px;
  border-radius: 4px;
  background-color: #ffffff;
}

@media (hover: none), (max-width: 768px) {
  .prompt-carousel-arrow {
    opacity: 0.85 !important;
    width: 30px;
    height: 30px;
    min-width: 30px;
  }
}

.btn-copy-prompt-grid {
  transition: all 0.2s ease-in-out !important;
}

.btn-copy-prompt-grid:hover {
  transform: scale(1.04) !important;
}

.btn-share-prompt:hover {
  background-color: #e2e8f0 !important;
}

/* Guest copy protection for prompt detail text */
.prompt-guest-protected {
  -webkit-user-select: none !important;
  -moz-user-select: none !important;
  -ms-user-select: none !important;
  user-select: none !important;
  -webkit-touch-callout: none !important;
  cursor: default !important;
}

.prompt-guest-protected * {
  -webkit-user-select: none !important;
  -moz-user-select: none !important;
  -ms-user-select: none !important;
  user-select: none !important;
  -webkit-touch-callout: none !important;
}

.prompt-guest-protected::selection,
.prompt-guest-protected *::selection {
  background: transparent !important;
  color: inherit !important;
}

.prompt-guest-protected::-moz-selection,
.prompt-guest-protected *::-moz-selection {
  background: transparent !important;
  color: inherit !important;
}

@media print {
  .prompt-guest-protected {
    display: none !important;
  }
}

/* Author Header & Follow Button Mobile Optimization */
.btn-author-follow {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  white-space: nowrap !important;
  flex-shrink: 0 !important;
  border-radius: 50rem !important;
  font-size: 14px !important;
  height: 40px !important;
  padding: 0 18px !important;
  line-height: 1 !important;
  gap: 6px !important;
}

.btn-author-follow i {
  font-size: 15px !important;
  line-height: 1 !important;
}

@media (max-width: 576px) {
  .btn-author-follow {
    font-size: 13px !important;
    height: 36px !important;
    padding: 0 14px !important;
    gap: 4px !important;
  }
  .author-header-username {
    font-size: 1.15rem !important;
  }
  .author-header-avatar {
    width: 44px !important;
    height: 44px !important;
  }
}

/* ==========================================================================
   Explore & Search Page Filter Dropdowns (Mobile & Desktop)
   ========================================================================== */
.explore-filters-wrap {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  gap: 10px;
  width: 100%;
}

.explore-filters-wrap .form-select {
  width: auto;
  min-width: 140px;
  height: 42px;
  font-size: 14px;
  font-weight: 500;
  border-radius: 12px !important;
  border: 1.5px solid #e2e8f0 !important;
  background-color: #ffffff !important;
  color: #1e293b !important;
  padding: 0.4rem 2.2rem 0.4rem 1rem !important;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  text-overflow: ellipsis;
  white-space: nowrap;
  overflow: hidden;
}

.explore-filters-wrap .filter-category {
  max-width: 220px;
}

.explore-filters-wrap .form-select:focus {
  border-color: #0d6efd !important;
  box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12) !important;
  outline: none;
}

@media (max-width: 767.98px) {
  .explore-filters-wrap {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 10px !important;
    width: 100% !important;
    margin-bottom: 1.5rem !important;
  }

  .explore-filters-wrap .filter-primary {
    grid-column: span 2 !important;
  }

  .explore-filters-wrap.has-timeframe .filter-timeframe,
  .explore-filters-wrap.has-timeframe .filter-ai-model {
    grid-column: span 1 !important;
  }

  .explore-filters-wrap.no-timeframe .filter-ai-model {
    grid-column: span 2 !important;
  }

  .search-filters-wrap .filter {
    grid-column: span 1 !important;
  }

  .explore-filters-wrap .filter-category {
    max-width: 100% !important;
  }

  .explore-filters-wrap .form-select {
    width: 100% !important;
    min-width: 0 !important;
    height: 44px !important;
    font-size: 13.5px !important;
    margin: 0 !important;
  }
}

@media (max-width: 350px) {
  .explore-filters-wrap {
    grid-template-columns: 1fr !important;
  }
  .explore-filters-wrap .filter-primary,
  .explore-filters-wrap .filter-timeframe,
  .explore-filters-wrap .filter-ai-model,
  .search-filters-wrap .filter {
    grid-column: span 1 !important;
  }
}

[data-bs-theme="dark"] .explore-filters-wrap .form-select,
[data-theme="dark"] .explore-filters-wrap .form-select,
body.dark-mode .explore-filters-wrap .form-select {
  background-color: #1e293b !important;
  border-color: #334155 !important;
  color: #f8fafc !important;
}

/* ==========================================================================
   Transformation Showcase & Before/After Slider Section
   ========================================================================== */
.font-serif-italic {
  font-family: 'Playfair Display', Georgia, 'Times New Roman', serif !important;
  font-style: italic !important;
  font-weight: 600 !important;
}

.transformation-section {
  position: relative;
  overflow: hidden;
}

.transformation-eyebrow {
  color: #00d690 !important;
  letter-spacing: 0.14em;
  font-size: 0.85rem;
}

.transformation-card {
  border-radius: 24px !important;
  background-color: #ffffff !important;
  border: 1px solid #e9ecef !important;
  box-shadow: 0 20px 45px -15px rgba(0, 0, 0, 0.07) !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Before / After Slider Box */
.before-after-slider-container {
  aspect-ratio: 4 / 5;
  width: 100%;
  max-width: 540px;
  min-height: 540px;
  margin: 0 auto;
  border-radius: 20px !important;
  position: relative;
  overflow: hidden;
  user-select: none;
  -webkit-user-select: none;
  touch-action: none;
  cursor: ew-resize;
  background-color: #0d1117;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
}

@media (min-width: 992px) {
  .before-after-slider-container {
    min-height: 600px;
  }
}

@media (max-width: 576px) {
  .before-after-slider-container {
    min-height: 420px;
    aspect-ratio: 4 / 5;
  }
}

.before-after-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  pointer-events: none;
  image-rendering: -webkit-optimize-contrast;
  image-rendering: high-quality;
}

.before-img-clip {
  will-change: clip-path;
  clip-path: inset(0 50% 0 0);
  pointer-events: none;
}

/* Floating Badges */
.slider-badge {
  z-index: 12;
  pointer-events: none;
}

.slider-badge-before {
  top: 16px;
  left: 16px;
}

.slider-badge-after {
  top: 16px;
  right: 16px;
}

.badge-campaign-ready {
  background-color: #00d690 !important;
  color: #000000 !important;
  font-weight: 700 !important;
  letter-spacing: 0.3px;
}

/* Divider & Draggable Handle */
.slider-divider {
  left: 50%;
  width: 2px;
  background: #ffffff;
  box-shadow: 0 0 12px rgba(0, 0, 0, 0.45);
  pointer-events: none;
  z-index: 10;
  will-change: left;
}

.slider-handle {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 44px;
  height: 44px;
  background: #ffffff;
  border-radius: 50%;
  transform: translate(-50%, -50%);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
  pointer-events: auto;
  cursor: ew-resize;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
  border: 2px solid #ffffff;
  outline: none;
}

.before-after-slider-container:hover .slider-handle,
.before-after-slider-container.is-dragging .slider-handle,
.slider-handle:focus {
  transform: translate(-50%, -50%) scale(1.12);
  box-shadow: 0 6px 22px rgba(0, 214, 144, 0.45);
}

/* Cost & Pricing CTA Elements */
.cost-traditional {
  color: #ef4444 !important;
}

.cost-ib-studio {
  color: #00d690 !important;
}

.badge-tier {
  background-color: rgba(0, 214, 144, 0.16) !important;
  color: #00d690 !important;
  border: 1px solid rgba(0, 214, 144, 0.32) !important;
  font-size: 0.72rem;
}

.pricing-cta-card {
  transition: all 0.25s ease;
}

/* --- Dark Theme Specific Optimizations --- */
[data-bs-theme="dark"] .transformation-card {
  background-color: #16191f !important;
  border-color: rgba(255, 255, 255, 0.08) !important;
  box-shadow: 0 20px 45px -15px rgba(0, 214, 144, 0.06) !important;
}

[data-bs-theme="dark"] .pricing-cta-card {
  background-color: #1e2227 !important;
  border-color: rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .cost-traditional {
  color: #f87171 !important;
}

[data-bs-theme="dark"] .cost-ib-studio {
  color: #00d690 !important;
  text-shadow: 0 0 12px rgba(0, 214, 144, 0.35);
}

@media (min-width: 576px) {
  .border-end-sm {
    border-right: 1px solid var(--bs-border-color, #e9ecef) !important;
  }
}

[data-bs-theme="dark"] .border-end-sm {
  border-right-color: rgba(255, 255, 255, 0.08) !important;
}

.comparison-matrix-card {
  transition: all 0.25s ease;
}

[data-bs-theme="dark"] .comparison-matrix-card {
  background-color: #1a1e24 !important;
  border-color: rgba(255, 255, 255, 0.08) !important;
}

/* ==========================================================================
   Home FAQ Section
   ========================================================================== */
.faq-section {
  background-color: #faf8f5;
  transition: background-color 0.3s ease;
}

[data-bs-theme="dark"] .faq-section {
  background-color: #121519 !important;
}

@media (min-width: 992px) {
  .faq-sticky-header {
    position: sticky;
    top: 110px;
  }
}

.faq-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  border: 1px solid #e9ecef !important;
}

.faq-card:hover {
  border-color: #cbd5e1 !important;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04) !important;
}

[data-bs-theme="dark"] .faq-card {
  background-color: #1a1e24 !important;
  border-color: rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .faq-card:hover {
  border-color: rgba(255, 255, 255, 0.16) !important;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2) !important;
}

.faq-toggle {
  cursor: pointer;
}

.faq-toggle:focus {
  outline: none;
}

.faq-toggle .faq-icon-indicator::before {
  content: '−';
  display: inline-block;
  font-weight: 300;
  font-size: 1.5rem;
  line-height: 1;
}

.faq-toggle.collapsed .faq-icon-indicator::before {
  content: '+';
  font-weight: 300;
  font-size: 1.5rem;
  line-height: 1;
}

/* 
==========================================================================
   Content Lists & Typography (ul / ol / li styling)
========================================================================== */
/* Ensure footer, navigation, breadcrumbs, and unstyled utility lists never display bullets or numbering */
footer li,
.py-footer-large li,
.list-unstyled,
.list-unstyled li,
.list-inline,
.list-inline li,
.breadcrumb,
.breadcrumb li,
.breadcrumb-item,
li.breadcrumb-item {
  list-style: none !important;
  list-style-type: none !important;
}
.breadcrumb-item::marker {
  content: "" !important;
}

ul:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu):not(.pagination):not(.breadcrumb) {
  list-style-type: disc !important;
  padding-left: 1.5rem !important;
  margin-top: 0.5rem;
  margin-bottom: 1rem;
}

ol:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu):not(.pagination):not(.breadcrumb) {
  list-style-type: decimal !important;
  padding-left: 1.5rem !important;
  margin-top: 0.5rem;
  margin-bottom: 1rem;
}

ul:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu):not(.pagination):not(.breadcrumb) > li {
  list-style-type: disc !important;
  margin-bottom: 0.4rem;
  line-height: 1.65;
}

ol:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu):not(.pagination):not(.breadcrumb) > li {
  list-style-type: decimal !important;
  margin-bottom: 0.4rem;
  line-height: 1.65;
}

/* Scoped Content Areas: FAQ & Pricing & Pages */
.faq-answer-content ul,
.faq-collapse ul,
.faq-section ul:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu),
.pricing-faq-body ul,
.accordion-body ul:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu),
dd ul {
  list-style-type: disc !important;
  padding-left: 1.5rem !important;
  margin-top: 0.5rem;
  margin-bottom: 0.75rem;
}

.faq-answer-content ol,
.faq-collapse ol,
.faq-section ol:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu),
.pricing-faq-body ol,
.accordion-body ol:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu),
dd ol {
  list-style-type: decimal !important;
  padding-left: 1.5rem !important;
  margin-top: 0.5rem;
  margin-bottom: 0.75rem;
}

.faq-answer-content ul > li,
.faq-collapse ul > li,
.faq-section ul:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu) > li,
.pricing-faq-body ul > li,
.accordion-body ul:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu) > li,
dd ul > li {
  list-style-type: disc !important;
  margin-bottom: 0.4rem;
  line-height: 1.65;
}

.faq-answer-content ol > li,
.faq-collapse ol > li,
.faq-section ol:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu) > li,
.pricing-faq-body ol > li,
.accordion-body ol:not([class*="nav"]):not([class*="list-"]):not(.dropdown-menu) > li,
dd ol > li {
  list-style-type: decimal !important;
  margin-bottom: 0.4rem;
  line-height: 1.65;
}

.faq-answer-content li::marker,
.pricing-faq-body li::marker {
  color: var(--color-default, #00d690);
}

/* ==========================================================================
   Footer Programmatic Solutions Navigation (Centralized CMS Vertical Silos)
   ========================================================================== */
.footer-cms-nav {
  position: relative;
}

.footer-cms-heading {
  color: var(--color-default, #00d690) !important;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  margin-bottom: 1.15rem;
}

.footer-cms-list:not(.row) {
  list-style: none !important;
  list-style-type: none !important;
  padding-left: 0 !important;
  margin-left: 0 !important;
  margin-bottom: 1rem !important;
}

.footer-cms-list li:not([class*="col"]) {
  padding-left: 0 !important;
  margin-left: 0 !important;
}

.footer-cms-list li {
  list-style: none !important;
  list-style-type: none !important;
  margin-bottom: 0.65rem !important;
  line-height: 1.45;
}

.footer-cms-list li::marker,
.footer-cms-nav li::marker {
  content: "" !important;
  display: none !important;
}

.footer-cms-link {
  color: #94a3b8 !important;
  font-size: 0.875rem;
  text-decoration: none !important;
  transition: all 0.2s ease-in-out;
  display: inline-block;
}

.footer-cms-link:hover {
  color: #ffffff !important;
  text-decoration: none !important;
  transform: translateX(2px);
}

.footer-cms-explore {
  color: var(--color-default, #00d690) !important;
  font-size: 0.825rem;
  font-weight: 600;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  transition: all 0.2s ease-in-out;
}

.footer-cms-explore:hover {
  color: #00ffa3 !important;
  text-decoration: none !important;
  transform: translateX(3px);
}

.footer-cms-explore i {
  transition: transform 0.2s ease-in-out;
  font-size: 0.75rem;
}

.footer-cms-explore:hover i {
  transform: translateX(2px);
}
</style>
