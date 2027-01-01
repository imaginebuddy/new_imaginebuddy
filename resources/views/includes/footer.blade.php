<div class="py-5 py-footer-large bg-dark-2 text-light">
  @if (!request()->is('newsletter/*'))
  <div class="container mb-5">
    @include('includes.newsletter-box')
  </div>
  @endif
  <footer class="container pt-4 border-top border-secondary border-opacity-10">
    @php
        $footerCmsSections = Helper::footerCmsNavigation();
        $sectionCount = count($footerCmsSections);
        $colClass = match($sectionCount) {
            1 => 'col-12 col-md-6 col-lg-4',
            2 => 'col-6 col-md-6 col-lg-4',
            3 => 'col-6 col-md-4 col-lg-4',
            4 => 'col-6 col-md-3 col-lg-3',
            5 => 'col-6 col-md-4 col-lg',
            default => 'col-6 col-md-4 col-lg-2',
        };
    @endphp

    @if (!empty($footerCmsSections) && $sectionCount > 0)
    <div class="footer-cms-nav mb-4 pb-4 border-bottom border-secondary border-opacity-10">
       <div class="row g-4">
          @foreach ($footerCmsSections as $sec)
          <div class="{{ $colClass }} d-flex flex-column">
             <h6 class="footer-cms-heading">{{ $sec['heading'] }}</h6>
             <ul class="list-unstyled footer-cms-list">
                @foreach ($sec['pages'] as $page)
                <li>
                   <a class="footer-cms-link" href="{{ $page->public_url }}" title="{{ $page->title }}">
                      {{ !empty($page->internal_name) ? $page->internal_name : $page->title }}
                   </a>
                </li>
                @endforeach
             </ul>
             <a class="footer-cms-explore mt-auto align-self-start" href="{{ preg_replace('#/index\.php(?=/|$)#', '', $sec['url']) }}">
                Explore all <i class="bi-arrow-right"></i>
             </a>
          </div>
          @endforeach
       </div>
    </div>
    @endif

    @php
        $footerPriority = Helper::footerPriorityCollections();
    @endphp
    @if ((!empty($footerPriority['photoshoots']) && $footerPriority['photoshoots']->isNotEmpty()) || (!empty($footerPriority['promptCollections']) && $footerPriority['promptCollections']->isNotEmpty()))
    <div class="footer-cms-nav mb-4 pb-4 border-bottom border-secondary border-opacity-10">
       <div class="row g-4">
          @if (!empty($footerPriority['photoshoots']) && $footerPriority['photoshoots']->isNotEmpty())
          <div class="col-12 col-md-6 d-flex flex-column">
             <h6 class="footer-cms-heading">Featured AI Photoshoots</h6>
             <ul class="list-unstyled footer-cms-list">
                @foreach ($footerPriority['photoshoots'] as $ps)
                <li>
                   <a class="footer-cms-link" href="{{ url('photoshoots', $ps->slug) }}" title="{{ $ps->title }}">
                      {{ $ps->title }}
                   </a>
                </li>
                @endforeach
             </ul>
             <a class="footer-cms-explore mt-auto align-self-start" href="{{ url('photoshoots') }}">
                Browse all photoshoots <i class="bi-arrow-right"></i>
             </a>
          </div>
          @endif
          @if (!empty($footerPriority['promptCollections']) && $footerPriority['promptCollections']->isNotEmpty())
          <div class="col-12 col-md-6 d-flex flex-column">
             <h6 class="footer-cms-heading">Top Prompt Collections</h6>
             <ul class="list-unstyled footer-cms-list">
                @foreach ($footerPriority['promptCollections'] as $pc)
                <li>
                   <a class="footer-cms-link" href="{{ url('prompts', $pc->slug) }}" title="{{ $pc->title }}">
                      {{ $pc->title }}
                   </a>
                </li>
                @endforeach
             </ul>
             <a class="footer-cms-explore mt-auto align-self-start" href="{{ url('prompts') }}">
                Browse all collections <i class="bi-arrow-right"></i>
             </a>
          </div>
          @endif
       </div>
    </div>
    @endif

     <div class="row">
        <div class="col-md-3">
           <a href="{{ url('/') }}">
           <img src="{{ url('public/img', $settings->logo_light) }}" width="150" alt="{{ $settings->title }} - AI Product Photoshoot Prompts">
           </a>
           @if ($settings->twitter != ''
           ||$settings->facebook != ''
           || $settings->instagram != ''
           || $settings->linkedin != ''
           || $settings->youtube != ''
           || $settings->pinterest != '')
           <span class="w-100 d-block mb-2">{{ __('misc.desc_footer_social') }}</span>
           @endif
           <ul class="list-inline list-social">
              @if ($settings->twitter != '')
              <li class="list-inline-item"><a href="{{$settings->twitter}}" target="_blank" class="ico-social"><i class="bi-twitter-x"></i></a></li>
              @endif
              @if ($settings->facebook != '')
              <li class="list-inline-item"><a href="{{$settings->facebook}}" target="_blank" class="ico-social"><i class="fab fa-facebook"></i></a></li>
              @endif
              @if ($settings->instagram != '')
              <li class="list-inline-item"><a href="{{$settings->instagram}}" target="_blank" class="ico-social"><i class="fab fa-instagram"></i></a></li>
              @endif
              @if ($settings->linkedin != '')
              <li class="list-inline-item"><a href="{{$settings->linkedin}}" target="_blank" class="ico-social"><i class="fab fa-linkedin"></i></a></li>
              @endif
              @if ($settings->youtube != '')
              <li class="list-inline-item"><a href="{{$settings->youtube}}" target="_blank" class="ico-social"><i class="fab fa-youtube"></i></a></li>
              @endif
              @if ($settings->pinterest != '')
              <li class="list-inline-item"><a href="{{$settings->pinterest}}" target="_blank" class="ico-social"><i class="fab fa-pinterest"></i></a></li>
              @endif
           </ul>
           <div id="installContainer" class="display-none">
              <button class="btn btn-custom w-100 rounded-pill mb-4" id="butInstall" type="button">
              <i class="bi-phone mr-1"></i> {{ __('misc.install_web_app') }}
              </button>
           </div>
        </div>
        <div class="col-md-3">
           <h6 class="text-uppercase">{{__('misc.about')}}</h6>
           <ul class="list-unstyled">
              @foreach (Helper::pages() as $page)
              <li><a class="text-white text-decoration-none" href="{{url('page', $page->slug) }}">{{ $page->title }}</a></li>
              @endforeach
              <li><a class="text-white text-decoration-none" href="{{ url('blog') }}">{{ __('misc.blog') }}</a></li>
              <li><a class="text-white text-decoration-none" href="{{ url('hire') }}">Hire Us</a></li>
              <li><a class="text-white text-decoration-none" href="{{ url('directory') }}">Directory</a></li>
              <li><a class="text-white text-decoration-none" href="{{ url('contact') }}">{{ __('misc.contact') }}</a></li>
              <li><a class="text-white text-decoration-none" href="{{ url('frequently-asked-questions') }}">{{ __('admin.faq') }}</a></li>
           </ul>
        </div>
        <div class="col-md-3">
           <h6 class="text-uppercase">{{__('misc.categories')}}</h6>
           <ul class="list-unstyled">
              @foreach ($categoriesMain as $category)
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('category', $category->slug) }}">
                 {{ Lang::has('categories.' . $category->slug) ? __('categories.' . $category->slug) : $category->name }}
                 </a>
              </li>
              @endforeach
              @if ($categoriesCount > 6)
              <li><a class="text-white text-decoration-none arrow" href="{{ url('categories') }}">{{ __('misc.view_all') }}</a></li>
              @endif
           </ul>
        </div>
        <div class="col-md-3">
           <h6 class="text-uppercase">{{__('misc.links')}}</h6>
           <ul class="list-unstyled">
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('prompts/free') }}">{{ __('misc.free') }} Prompts</a>
              </li>
              @if ($settings->sell_option == 'on')
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('prompts/premium') }}">{{ __('misc.premium') }}</a>
              </li>
              @endif
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('photoshoots') }}">Photoshoots</a>
              </li>
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('skills') }}">AI Skills Library</a>
              </li>
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('ai-models') }}">{{ __('misc.ai_models') }}</a>
              </li>
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('featured') }}">{{ __('misc.featured') }}</a>
              </li>
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('prompts') }}">Prompt Collections</a>
              </li>
              @guest
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('login') }}">{{ __('auth.login') }}</a>
              </li>
              @if ($settings->registration_active == 1)
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('register') }}">{{ __('auth.sign_up') }}</a>
              </li>
              @endif

              <li class="my-2">
               <a class="text-white text-decoration-none" href="javascript:void(0);" id="switchTheme">
                  @if (is_null(request()->cookie('theme')))

                  <i class="bi-{{ $settings->theme == 'light' ? 'moon-stars' : 'sun' }} me-2"></i> 
                    {{ $settings->theme == 'light' ? __('misc.dark_mode') : __('misc.light_mode') }}
                        
                    @elseif (request()->cookie('theme') == 'light')
                    <i class="bi-moon-stars me-2"></i> {{ __('misc.dark_mode') }}
                    @elseif (request()->cookie('theme') == 'dark')
                     <i class="bi-sun me-2"></i> {{ __('misc.light_mode') }}
                    @endif
                </a>
               </li>

              @else
              @if (auth()->user()->role)
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('panel/admin') }}">{{ __('admin.admin') }}</a>
              </li>
              @endif
              <li>
                 <a class="text-white text-decoration-none" href="{{ url(auth()->user()->username) }}">{{ __('users.my_profile') }}</a>
              </li>
              <li>
                 <a class="text-white text-decoration-none" href="{{ url('logout') }}">{{ __('users.logout') }}</a>
              </li>
              @endguest
              <li class="dropdown mt-1">
                 <div class="btn-group dropup">
                    <a class="btn btn-outline-light rounded-pill mt-2 dropdown-toggle px-4" id="dropdownLang" href="javascript:;" data-bs-toggle="dropdown">
                    <i class="fa fa-globe me-1"></i>
                    @foreach ($languages as $language)
                    @if ($language->abbreviation == config('app.locale'))
                    {{ $language->name }}
                    @endif
                    @endforeach
                    </a>
                    <div class="dropdown-menu dropdown-menu-macos">
                       @foreach ($languages as $language)
                       <a class="dropdown-item dropdown-lang @if ($language->abbreviation == config('app.locale')) active  @endif" aria-labelledby="dropdownLang" @if ($language->abbreviation != config('app.locale')) href="{{ url('change/lang', $language->abbreviation) }}" @endif>
                       @if ($language->abbreviation == config('app.locale'))
                       <i class="bi bi-check2 me-1"></i>
                       @endif
                       {{ $language->name }}
                       @endforeach
                       </a>
                    </div>
                 </div>
                 <!-- dropup -->
              </li>
           </ul>
        </div>
     </div>
  </footer>
</div>
<footer class="py-2 bg-dark-3 text-white">
  <div class="container">
     <div class="row">
        <div class="col-md-12 text-center">
           &copy; {{ date('Y') }} - {{ $settings->title }}, {{ __('emails.rights_reserved') }}
        </div>
     </div>
  </div>
</footer>