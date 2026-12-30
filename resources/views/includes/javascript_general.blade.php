<!-- Bootstrap core JavaScript
================================================== -->
<!-- Placed at the end of the document so the pages load faster -->
<script src="{{ asset('public/js/core.min.js') }}?v={{$settings->version}}"></script>
<script src="{{ asset('public/js/bootstrap.min.js') }}?v={{$settings->version}}"></script>
<script src="{{ asset('public/js/fleximages/jquery.flex-images.min.js') }}"></script>
<script src="{{ asset('public/js/timeago/jqueryTimeago_'.Lang::locale().'.js') }}"></script>
<script src="{{ asset('public/js/functions.js') }}?v={{$settings->version}}"></script>
<script src="{{ asset('public/js/infinite-scroll.js') }}?v={{$settings->version}}"></script>
<script src="{{ asset('public/js/install-app.js') }}?v={{$settings->version}}" defer></script>
<script src="{{ asset('public/js/switch-theme.js') }}?v={{$settings->version}}" defer></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js" defer></script>

<script type="text/javascript">

// Initialize GLightbox Modal Popup
$(document).ready(function() {
  if (typeof GLightbox === 'function') {
    window.globalLightbox = GLightbox({
      selector: '.glightbox',
      touchNavigation: true,
      loop: false,
      zoomable: true
    });
  }
});

// Delete Confirmation Handler
$(document).on('click', '#deletePhoto, .actionDelete', function(e) {
  e.preventDefault();
  var element = $(this);
  var form = element.closest('form');
  var url = element.attr('data-url') || element.attr('href');
  var confirmTitle = element.attr('data-confirm-title') || (typeof delete_confirm !== 'undefined' ? delete_confirm : "Are you sure you want to delete this?");

  function performDelete() {
    if (url && url !== 'javascript:void(0);' && url !== '#') {
      window.location.href = url;
    } else if (form && form.length) {
      form.submit();
    }
  }

  if (typeof swal === 'function') {
    swal({
      title: confirmTitle,
      type: "warning",
      showLoaderOnConfirm: true,
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: typeof yes_confirm !== 'undefined' ? yes_confirm : "Yes, delete it!",
      cancelButtonText: typeof cancel_confirm !== 'undefined' ? cancel_confirm : "Cancel",
      closeOnConfirm: false,
    }, function (isConfirm) {
      if (isConfirm) {
        performDelete();
      }
    });
  } else if (confirm(confirmTitle)) {
    performDelete();
  }
});

@if ($settings->custom_js)
  {!! $settings->custom_js !!}
@endif

@if (session('required_2fa'))
var myModal = new bootstrap.Modal(document.getElementById('modal2fa'), {
  backdrop: 'static',
  keyboard: false
});
myModal.show();
@endif

// Grid Card & Show Page Copy & Share Handlers
$(document).on('click', '.btn-copy-prompt-grid, .btn-copy-prompt', function(e) {
  e.preventDefault();
  e.stopPropagation();
  var btn = $(this);
  var id = btn.data('id');
  var originalHtml = btn.html();

  @guest
    // Store target ID and update auth modal return URLs in case quota is exhausted
    if (id) {
      sessionStorage.setItem('pending_autocopy_id', id);
      try {
        var returnTarget = new URL(window.location.href);
        returnTarget.searchParams.set('autocopy_id', id);
        var returnUrl = returnTarget.toString();
        $('#authCopyGoogleBtn').attr('href', URL_BASE + '/oauth/google?return=' + encodeURIComponent(returnUrl));
        $('#authCopyRegisterBtn').attr('href', URL_BASE + '/register?return=' + encodeURIComponent(returnUrl));
        $('#authCopyLoginBtn').attr('href', URL_BASE + '/login?return=' + encodeURIComponent(returnUrl));
      } catch (err) {}
    }
  @endguest

  btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i> Copying...');

  $.ajax({
    url: URL_BASE + '/prompt/copy/' + id,
    type: 'POST',
    data: { _token: '{{ csrf_token() }}' },
    dataType: 'json',
    success: function(response) {
      btn.prop('disabled', false).html(originalHtml);
      if (response.success) {
        var promptText = response.prompt;
        var isUnlimited = (response.total_limit === 0 || response.total_limit === '∞' || response.remaining_copies === '∞');
        var remainingMsg = (response.remaining_copies !== undefined && !isUnlimited) ? ' (' + response.remaining_copies + ' left)' : '';
        if (response.remaining_copies !== undefined) {
          $('.remaining-copies-count').text(response.remaining_copies);
        }
        if (response.total_limit !== undefined) {
          $('.total-copies-limit').text(isUnlimited ? '∞' : response.total_limit);
        }
        if (response.total_copies !== undefined) {
          $('.total-copies-stat').text(response.total_copies);
        }

        // Dynamically unblur and reveal prompt on successful copy for guest
        if ($('#guestPromptText').length > 0 && promptText) {
          $('#guestPromptText').html('<span class="text-dark">' + $('<div>').text(promptText).html() + '</span>');
          $('#guestBlurFade').remove();
        }

        // When anonymous visitor reaches 0 remaining copies, transition actions to registration modal trigger
        if (response.is_anonymous && response.remaining_copies === 0) {
          var benefit = response.daily_limit || 5;
          setTimeout(function() {
            if ($('#guestActionContainer').length > 0) {
              $('#guestActionContainer').html(
                '<button type="button" class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#authCopyModal">' +
                '<i class="bi bi-lock-fill text-warning"></i> Monthly Limit Reached (3/3 Used) — Sign Up Free for ' + benefit + ' Daily Copies</button>' +
                '<div class="text-center text-muted small mt-1"><i class="bi bi-stars text-warning me-1"></i> You\'ve used all 3 free monthly prompt copies. <a href="' + URL_BASE + '/register" class="text-decoration-underline text-reset fw-bold">Sign up free</a> to get <strong>' + benefit + ' prompt copies every day</strong>.</div>'
              );
            }
          }, 3200);
        }

        var applyCopiedState = function() {
          btn.removeClass('btn-primary btn-dark').addClass('btn-success').html('<i class="bi bi-check-lg me-1"></i> Copied!' + remainingMsg);
          setTimeout(function() {
            btn.removeClass('btn-success').html(originalHtml);
          }, 3000);
        };

        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(promptText).then(applyCopiedState);
        } else {
          var textArea = document.createElement("textarea");
          textArea.value = promptText;
          document.body.appendChild(textArea);
          textArea.select();
          try {
            document.execCommand("copy");
          } catch(err) {}
          document.body.removeChild(textArea);
          applyCopiedState();
        }
      }
    },
    error: function(xhr) {
      btn.prop('disabled', false).html(originalHtml);
      var res = xhr.responseJSON;
      if (res && res.require_login) {
        if ($('#authCopyModal').length > 0) {
          var authModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('authCopyModal'));
          authModal.show();
        } else {
          var currentTarget = window.location.href;
          window.location.href = URL_BASE + '/login?return=' + encodeURIComponent(currentTarget);
        }
      } else if (res && res.require_subscription) {
        window.location.href = URL_BASE + '/pricing';
      } else if (res && res.limit_reached) {
        var alertTitle = res.title || "{{ \Lang::has('misc.daily_limit_reached') ? __('misc.daily_limit_reached') : 'Daily Limit Reached' }}";
        var alertText = res.message || 'You have reached your daily prompt copy limit.';
        var upgradeUrl = res.upgrade_url || (URL_BASE + '/pricing');
        if (typeof swal === 'function') {
          swal({
            title: alertTitle,
            text: alertText,
            type: "warning",
            showCancelButton: true,
            confirmButtonText: res.upgrade_text || "Upgrade Now",
            cancelButtonText: "{{ \Lang::has('admin.cancel') ? __('admin.cancel') : 'Maybe Later' }}",
            confirmButtonColor: "#101828",
            closeOnConfirm: true
          }, function(isConfirm) {
            if (isConfirm) {
              window.location.href = upgradeUrl;
            }
          });
        } else {
          if (confirm(alertTitle + "\n\n" + alertText)) {
            window.location.href = upgradeUrl;
          }
        }
      } else {
        if (typeof swal === 'function') {
          swal({
            title: "{{ \Lang::has('misc.error_oops') ? __('misc.error_oops') : 'Oops...' }}",
            text: (res && res.message) ? res.message : 'An error occurred while copying the prompt.',
            type: "error",
            confirmButtonText: "{{ \Lang::has('users.ok') ? __('users.ok') : 'OK' }}",
            confirmButtonColor: "#101828"
          });
        } else {
          alert(res && res.message ? res.message : 'An error occurred while copying the prompt.');
        }
      }
    }
  });
});

@guest
// Guest Copy Protection: Scoped event listeners on .prompt-guest-protected
$(document).on('selectstart', '.prompt-guest-protected', function(e) {
  e.preventDefault();
  return false;
});

$(document).on('copy cut', '.prompt-guest-protected', function(e) {
  e.preventDefault();
  if (e.originalEvent && e.originalEvent.clipboardData) {
    e.originalEvent.clipboardData.clearData();
  }
  if ($('#authCopyModal').length > 0) {
    var authModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('authCopyModal'));
    authModal.show();
  }
  return false;
});

document.addEventListener('copy', function(e) {
  var protectedEl = document.querySelector('.prompt-guest-protected');
  if (protectedEl) {
    var sel = window.getSelection();
    if (sel && sel.rangeCount > 0) {
      var range = sel.getRangeAt(0);
      if (protectedEl.contains(range.commonAncestorContainer) || protectedEl.contains(document.activeElement)) {
        e.preventDefault();
        if (e.clipboardData) {
          e.clipboardData.clearData();
        }
        if ($('#authCopyModal').length > 0) {
          var authModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('authCopyModal'));
          authModal.show();
        }
      }
    }
  }
});

$(document).on('contextmenu', '.prompt-guest-protected', function(e) {
  e.preventDefault();
  if ($('#authCopyModal').length > 0) {
    var authModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('authCopyModal'));
    authModal.show();
  }
  return false;
});

$(document).on('keydown', function(e) {
  var isCtrlOrCmd = e.ctrlKey || e.metaKey;
  if (isCtrlOrCmd && (e.key === 'c' || e.key === 'C' || e.key === 'x' || e.key === 'X')) {
    var protectedEl = document.querySelector('.prompt-guest-protected');
    if (protectedEl) {
      var sel = window.getSelection();
      var isWithin = false;
      if (sel && sel.rangeCount > 0) {
        var container = sel.getRangeAt(0).commonAncestorContainer;
        if (protectedEl.contains(container)) {
          isWithin = true;
        }
      }
      if (protectedEl.contains(document.activeElement) || isWithin) {
        e.preventDefault();
        if ($('#authCopyModal').length > 0) {
          var authModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('authCopyModal'));
          authModal.show();
        }
        return false;
      }
    }
  }
});

$(document).on('dragstart', '.prompt-guest-protected', function(e) {
  e.preventDefault();
  return false;
});

@if (isset($settings->google_login) && $settings->google_login == 'on' && config('services.google.client_id'))
window.handleGoogleOneTap = function(response) {
  if (response && response.credential) {
    $.ajax({
      url: URL_BASE + '/oauth/google/one-tap',
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        credential: response.credential
      },
      dataType: 'json',
      success: function(res) {
        if (res.success) {
          if ($('#authCopyModal').length > 0) {
            var authModal = bootstrap.Modal.getInstance(document.getElementById('authCopyModal'));
            if (authModal) authModal.hide();
          }
          var pendingId = sessionStorage.getItem('pending_autocopy_id');
          if (pendingId) {
            var targetUrl = new URL(window.location.href);
            targetUrl.searchParams.set('autocopy_id', pendingId);
            window.location.href = targetUrl.toString();
          } else {
            window.location.reload();
          }
        }
      },
      error: function(xhr) {
        console.error('Google One Tap verification failed:', xhr.responseJSON);
      }
    });
  }
};

window.initGoogleOneTap = function() {
  if (window._googleOneTapInitialized) return;
  if (typeof google !== 'undefined' && google.accounts && google.accounts.id) {
    window._googleOneTapInitialized = true;
    google.accounts.id.initialize({
      client_id: "{{ config('services.google.client_id') }}",
      callback: window.handleGoogleOneTap,
      auto_select: false,
      cancel_on_tap_outside: true
    });
    google.accounts.id.prompt();
  }
};

$(document).ready(function() {
  window.initGoogleOneTap();
});
@endif
@endguest

$(document).ready(function() {
  var urlParams = new URLSearchParams(window.location.search);
  var autocopyParam = urlParams.get('autocopy_id') || urlParams.get('autocopy');
  var storageAutocopyId = sessionStorage.getItem('pending_autocopy_id');
  var targetId = autocopyParam && autocopyParam !== '1' ? autocopyParam : storageAutocopyId;

  if (urlParams.has('autocopy_id') || urlParams.has('autocopy')) {
    urlParams.delete('autocopy_id');
    urlParams.delete('autocopy');
    var newSearch = urlParams.toString();
    var newUrl = window.location.pathname + (newSearch ? '?' + newSearch : '') + window.location.hash;
    window.history.replaceState({}, document.title, newUrl);
  }
  sessionStorage.removeItem('pending_autocopy_id');

  if (targetId) {
    var copyBtn = $('.btn-copy-prompt-grid[data-id="' + targetId + '"], .btn-copy-prompt[data-id="' + targetId + '"]');
    if (copyBtn.length === 0) {
      copyBtn = $('.btn-copy-prompt');
    }

    if (copyBtn.length > 0) {
      setTimeout(function() {
        copyBtn.first().trigger('click');
      }, 400);
    }
  } else if (autocopyParam === '1') {
    var defaultCopyBtn = $('.btn-copy-prompt');
    if (defaultCopyBtn.length > 0) {
      setTimeout(function() {
        defaultCopyBtn.first().trigger('click');
      }, 400);
    }
  }
});

$(document).on('click', '.btn-share-prompt', function(e) {
  e.preventDefault();
  e.stopPropagation();
  var url = $(this).data('url');
  var title = $(this).data('title');

  if (navigator.share) {
    navigator.share({ title: title, url: url }).catch(function(){});
  } else {
    navigator.clipboard.writeText(url);
    alert('Prompt link copied to clipboard!');
  }
});

@php
  $isTransparentPage = request()->is('/') || request()->is('home') || request()->is('prompts') || (request()->is('prompts/*') && !request()->is('prompts/free*') && !request()->is('prompts/premium*'));
@endphp
@if ($isTransparentPage)
$(window).on('scroll resize', function() {
  if ($(window).scrollTop() > 150) {
    $('#header').removeClass('header-home-transparent').addClass('shadow-sm bg-white');
    $('.navbar-search-form').removeClass('home-search-hidden');
  } else {
    $('#header').addClass('header-home-transparent').removeClass('shadow-sm bg-white');
    $('.navbar-search-form').addClass('home-search-hidden');
  }
});
@endif

// Real Human Analytics Heartbeat & Verification Engine
(function() {
  var pingUrl = URL_BASE + '/analytics/ping';
  var csrfToken = '{{ csrf_token() }}';

  function sendAnalyticsPing() {
    var payload = { _token: csrfToken, path: window.location.pathname };
    if (typeof $ !== 'undefined' && $.ajax) {
      $.ajax({
        url: pingUrl,
        type: 'POST',
        data: payload,
        dataType: 'json'
      });
    } else if (window.fetch) {
      fetch(pingUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(payload)
      }).catch(function() {});
    }
  }

  function sendExitBeacon() {
    var payload = JSON.stringify({ _token: csrfToken, path: window.location.pathname });
    if (navigator.sendBeacon) {
      var blob = new Blob([payload], { type: 'application/json' });
      navigator.sendBeacon(pingUrl, blob);
    } else if (window.fetch) {
      fetch(pingUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: payload,
        keepalive: true
      }).catch(function() {});
    }
  }

  // 1. Quick initial ping after 3 seconds:
  // Bots/crawlers never execute JavaScript. Any visitor whose browser fires this is instantly verified as a Real Human.
  setTimeout(function() {
    if (document.visibilityState === 'visible') {
      sendAnalyticsPing();
    }
  }, 3000);

  // 2. Periodic heartbeat every 60 seconds while active
  var pingInterval = 60000;
  setInterval(function() {
    if (document.visibilityState === 'visible') {
      sendAnalyticsPing();
    }
  }, pingInterval);

  // 3. Tab switch or page exit: send final exit beacon so dwell time is captured even on single-page bounce
  document.addEventListener('visibilitychange', function() {
    if (document.visibilityState === 'hidden') {
      sendExitBeacon();
    } else if (document.visibilityState === 'visible') {
      sendAnalyticsPing();
    }
  });

  window.addEventListener('pagehide', sendExitBeacon);
})();

// Prompt Card Image Carousel Navigation
$(document).on('click', '.prompt-carousel-arrow', function(e) {
  e.preventDefault();
  e.stopPropagation();

  var btn = $(this);
  var action = btn.attr('data-action') || (btn.hasClass('prompt-carousel-next') ? 'next' : 'prev');
  var carousel = btn.closest('.prompt-card-carousel');
  var slides = carousel.find('.prompt-carousel-slide');
  var dots = carousel.find('.prompt-carousel-dot');
  var total = slides.length;
  if (total <= 1) return;

  var currentIdx = parseInt(carousel.attr('data-current-slide') || '0', 10);
  if (isNaN(currentIdx) || currentIdx < 0 || currentIdx >= total) {
    currentIdx = slides.index(slides.filter('.active'));
    if (currentIdx === -1) currentIdx = 0;
  }

  var nextIdx;
  if (action === 'next') {
    nextIdx = (currentIdx + 1) % total;
  } else {
    nextIdx = (currentIdx - 1 + total) % total;
  }

  // Switch active slide
  var targetSlide = slides.eq(nextIdx);

  // Guarantee correct image & video src
  var intendedSrc = targetSlide.attr('data-img-src');
  if (intendedSrc) {
    targetSlide.find('img').each(function() {
      if ($(this).attr('src') !== intendedSrc) {
        $(this).attr('src', intendedSrc);
      }
    });
  }
  var intendedVidSrc = targetSlide.attr('data-video-src');
  if (intendedVidSrc) {
    var vidEl = targetSlide.find('video').get(0);
    if (vidEl && !vidEl.getAttribute('src')) {
      vidEl.setAttribute('src', intendedVidSrc);
      vidEl.load();
    }
  }

  slides.removeClass('active').attr('aria-hidden', 'true');
  targetSlide.addClass('active').attr('aria-hidden', 'false');

  // Pause videos on inactive slides and manage target video
  carousel.find('.prompt-carousel-slide video').each(function() {
    this.pause();
  });

  // Adapt aspect ratio on card media slider when navigating slides
  if (carousel.hasClass('skill-card-media-box')) {
    var ratioStr = targetSlide.attr('data-aspect-ratio');
    if (ratioStr) {
      carousel.css('aspect-ratio', ratioStr);
    } else {
      var activeImg = targetSlide.find('img').get(0);
      if (activeImg && activeImg.naturalWidth && activeImg.naturalHeight) {
        carousel.css('aspect-ratio', activeImg.naturalWidth + ' / ' + activeImg.naturalHeight);
      } else {
        var activeVid = targetSlide.find('video').get(0);
        if (activeVid && activeVid.videoWidth && activeVid.videoHeight) {
          carousel.css('aspect-ratio', activeVid.videoWidth + ' / ' + activeVid.videoHeight);
        }
      }
    }

    // If card is currently hovered and target slide has a video, play it automatically
    var cardWrapper = carousel.closest('.skill-card-wrapper');
    var targetVideo = targetSlide.find('video.skill-card-video').get(0);
    if (cardWrapper.length && cardWrapper.is(':hover') && targetVideo) {
      targetVideo.muted = true;
      var playP = targetVideo.play();
      if (playP !== undefined) {
        playP.catch(function() {});
      }
      targetSlide.find('.skill-video-play-badge').css('opacity', '0');
    } else if (targetVideo) {
      targetSlide.find('.skill-video-play-badge').css('opacity', '1');
    }
  }

  // Update dots
  if (dots.length) {
    dots.removeClass('active');
    dots.eq(nextIdx).addClass('active');
  }

  carousel.attr('data-current-slide', nextIdx);
});

// Prompt Card Carousel Dot Navigation
$(document).on('click', '.prompt-carousel-dot', function(e) {
  e.preventDefault();
  e.stopPropagation();

  var dot = $(this);
  var targetIdx = parseInt(dot.attr('data-dot-index') || '0', 10);
  var carousel = dot.closest('.prompt-card-carousel');
  var slides = carousel.find('.prompt-carousel-slide');
  var dots = carousel.find('.prompt-carousel-dot');
  var total = slides.length;
  if (total <= 1 || targetIdx < 0 || targetIdx >= total) return;

  var targetSlide = slides.eq(targetIdx);
  var intendedSrc = targetSlide.attr('data-img-src');
  if (intendedSrc) {
    var img = targetSlide.find('img');
    if (img.length && img.attr('src') !== intendedSrc) {
      img.attr('src', intendedSrc);
    }
  }

  slides.removeClass('active').attr('aria-hidden', 'true');
  targetSlide.addClass('active').attr('aria-hidden', 'false');

  // Pause videos on inactive slides
  carousel.find('.prompt-carousel-slide video').each(function() {
    this.pause();
  });

  // Adapt aspect ratio on card media slider when clicking dots
  if (carousel.hasClass('skill-card-media-box')) {
    var ratioStr = targetSlide.attr('data-aspect-ratio');
    if (ratioStr) {
      carousel.css('aspect-ratio', ratioStr);
    } else {
      var activeImg = targetSlide.find('img').get(0);
      if (activeImg && activeImg.naturalWidth && activeImg.naturalHeight) {
        carousel.css('aspect-ratio', activeImg.naturalWidth + ' / ' + activeImg.naturalHeight);
      } else {
        var activeVid = targetSlide.find('video').get(0);
        if (activeVid && activeVid.videoWidth && activeVid.videoHeight) {
          carousel.css('aspect-ratio', activeVid.videoWidth + ' / ' + activeVid.videoHeight);
        }
      }
    }

    var cardWrapper = carousel.closest('.skill-card-wrapper');
    var targetVideo = targetSlide.find('video.skill-card-video').get(0);
    if (cardWrapper.length && cardWrapper.is(':hover') && targetVideo) {
      targetVideo.muted = true;
      var playP = targetVideo.play();
      if (playP !== undefined) {
        playP.catch(function() {});
      }
      targetSlide.find('.skill-video-play-badge').css('opacity', '0');
    } else if (targetVideo) {
      targetSlide.find('.skill-video-play-badge').css('opacity', '1');
    }
  }

  dots.removeClass('active');
  dots.eq(targetIdx).addClass('active');

  carousel.attr('data-current-slide', targetIdx);
});

// Restore/ensure correct carousel image src for active slides only (lazy-load hidden slides on demand)
function syncCarouselImages() {
  $('.prompt-card-carousel .prompt-carousel-slide.active').each(function() {
    var slide = $(this);
    var intendedSrc = slide.attr('data-img-src');
    if (intendedSrc) {
      var img = slide.find('img');
      if (img.length && img.attr('src') !== intendedSrc) {
        img.attr('src', intendedSrc);
      }
    }
  });
}

$(document).ready(syncCarouselImages);
$(document).ajaxComplete(function() {
  syncCarouselImages();
});

// Mobile Touch Swipe for Prompt Card Carousel
(function() {
  var touchStartX = 0;
  var touchStartY = 0;

  $(document).on('touchstart', '.prompt-card-carousel', function(e) {
    var touch = e.originalEvent.touches[0] || e.originalEvent.changedTouches[0];
    touchStartX = touch.pageX;
    touchStartY = touch.pageY;
  });

  $(document).on('touchend', '.prompt-card-carousel', function(e) {
    var carousel = $(this);
    var slides = carousel.find('.prompt-carousel-slide');
    if (slides.length <= 1) return;

    var touch = e.originalEvent.touches[0] || e.originalEvent.changedTouches[0];
    var diffX = touch.pageX - touchStartX;
    var diffY = touch.pageY - touchStartY;

    // Detect horizontal swipe gesture (at least 40px and more horizontal than vertical)
    if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
      if (diffX < 0) {
        carousel.find('.prompt-carousel-next').trigger('click');
      } else {
        carousel.find('.prompt-carousel-prev').trigger('click');
      }
    }
  });
})();

// Skill Gallery Thumbnail Navigation & Video Synchronization
$(document).on('click', '.skill-gallery-thumb-item', function(e) {
  e.preventDefault();
  var thumb = $(this);
  var targetGalleryId = thumb.attr('data-gallery-target');
  var targetIdx = parseInt(thumb.attr('data-target-index') || '0', 10);
  var galleryContainer = $('#' + targetGalleryId);
  if (!galleryContainer.length) {
    galleryContainer = thumb.closest('.skill-modal-gallery, .skill-detail-gallery');
  }
  var carousel = galleryContainer.find('.prompt-card-carousel');
  var slides = carousel.find('.prompt-carousel-slide');
  var dots = carousel.find('.prompt-carousel-dot');

  // Activate target slide directly
  if (slides.length > targetIdx) {
    slides.removeClass('active').attr('aria-hidden', 'true');
    var targetSlide = slides.eq(targetIdx);
    var intendedImgSrc = targetSlide.attr('data-img-src');
    if (intendedImgSrc) {
      targetSlide.find('img').each(function() {
        if ($(this).attr('src') !== intendedImgSrc) {
          $(this).attr('src', intendedImgSrc);
        }
      });
    }
    var intendedVidSrc = targetSlide.attr('data-video-src');
    if (intendedVidSrc) {
      var vidEl = targetSlide.find('video').get(0);
      if (vidEl && !vidEl.getAttribute('src')) {
        vidEl.setAttribute('src', intendedVidSrc);
        vidEl.load();
      }
    }
    targetSlide.addClass('active').attr('aria-hidden', 'false');
    carousel.attr('data-current-slide', targetIdx);

    if (dots.length > targetIdx) {
      dots.removeClass('active');
      dots.eq(targetIdx).addClass('active');
    }

    // Sync detail stage aspect ratio
    if (galleryContainer.hasClass('skill-detail-gallery')) {
      var detailImg = targetSlide.find('img.skill-detail-main-img').get(0);
      if (detailImg && window.detectSkillDetailAspect) {
        window.detectSkillDetailAspect(detailImg);
      }
    }
  }

  // Update thumbnail active ring
  galleryContainer.find('.skill-gallery-thumb-item').removeClass('border-primary ring-2 active-thumb');
  thumb.addClass('border-primary ring-2 active-thumb');

  // Update slide counter badge if present
  var counter = galleryContainer.find('.skill-counter-current');
  if (counter.length) {
    counter.text(targetIdx + 1);
  }

  // Handle video playback
  var activeSlide = carousel.find('.prompt-carousel-slide').eq(targetIdx);
  var targetVideo = activeSlide.find('video.skill-main-video, video:not(.skill-thumb-video)');

  // Pause all other slide videos in the container
  galleryContainer.find('.prompt-carousel-slide video').not(targetVideo).each(function() {
    this.pause();
  });

  // If this thumbnail is for a video or target slide has a video, start playing immediately!
  if (targetVideo.length) {
    var vid = targetVideo.get(0);
    if (vid.ended) {
      vid.currentTime = 0;
    }
    var playPromise = vid.play();
    if (playPromise !== undefined) {
      playPromise.catch(function(err) {
        // If unmuted autoplay blocked by browser, play muted so user sees video motion
        vid.muted = true;
        vid.play().catch(function(e) {
          console.log('Video play deferred:', e);
        });
      });
    }

    // Pre-warm the next slide's video metadata in the background once current starts
    var nextSlide = slides.eq(targetIdx + 1);
    if (nextSlide.length) {
      var nextVidSrc = nextSlide.attr('data-video-src');
      var nextVidEl = nextSlide.find('video').get(0);
      if (nextVidSrc && nextVidEl && !nextVidEl.getAttribute('src')) {
        nextVidEl.setAttribute('preload', 'metadata');
        nextVidEl.setAttribute('src', nextVidSrc);
      }
    }
  }
});

// Sync counter and thumbnails on carousel navigation
$(document).on('click', '.prompt-carousel-arrow, .prompt-carousel-dot', function() {
  var carousel = $(this).closest('.prompt-card-carousel');
  var currentIdx = parseInt(carousel.attr('data-current-slide') || '0', 10);
  var container = carousel.closest('.skill-modal-gallery, .skill-detail-gallery');
  if (container.length) {
    container.find('.skill-counter-current').text(currentIdx + 1);
    container.find('.skill-gallery-thumb-item').removeClass('border-primary ring-2 active-thumb');
    container.find('.skill-gallery-thumb-item[data-target-index="' + currentIdx + '"]').addClass('border-primary ring-2 active-thumb');

    // Sync detail stage aspect ratio on navigation
    if (container.hasClass('skill-detail-gallery')) {
      var currentSlide = carousel.find('.prompt-carousel-slide').eq(currentIdx);
      var detailImg = currentSlide.find('img.skill-detail-main-img').get(0);
      if (detailImg && window.detectSkillDetailAspect) {
        window.detectSkillDetailAspect(detailImg);
      }
      var detailVid = currentSlide.find('video.skill-main-video').get(0);
      if (detailVid && window.detectSkillVideoAspect) {
        window.detectSkillVideoAspect(detailVid);
      }
    }

    // Pause slide videos when navigating away from video slide
    var currentSlide = carousel.find('.prompt-carousel-slide').eq(currentIdx);
    var currentVideo = currentSlide.find('video.skill-main-video, video:not(.skill-thumb-video)');
    container.find('.prompt-carousel-slide video').not(currentVideo).each(function() {
      this.pause();
    });
  }
});

// Universal Video Aspect Ratio Detector for Skills (Card, Modal, Detail)
window.detectSkillVideoAspect = function(video) {
  if (!video || !video.videoWidth || !video.videoHeight) return;
  var vw = video.videoWidth;
  var vh = video.videoHeight;
  var ratio = vw / vh;
  var ratioStr = vw + ' / ' + vh;

  var stage = video.closest('.skill-modal-stage, .skill-detail-stage');
  if (stage) {
    stage.style.aspectRatio = ratioStr;
    stage.setAttribute('data-aspect-ratio', ratio.toFixed(4));
    stage.setAttribute('data-natural-width', vw);
    stage.setAttribute('data-natural-height', vh);

    stage.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
    if (ratio >= 0.92 && ratio <= 1.08) {
      stage.classList.add('aspect-square');
    } else if (ratio < 0.92) {
      stage.classList.add('aspect-portrait');
    } else {
      stage.classList.add('aspect-landscape');
    }
  }

  var slide = video.closest('.prompt-carousel-slide');
  if (slide) {
    slide.setAttribute('data-aspect-ratio', ratioStr);
    slide.setAttribute('data-natural-width', vw);
    slide.setAttribute('data-natural-height', vh);

    var carousel = slide.closest('.skill-card-media-box');
    if (carousel && (slide.classList.contains('active') || carousel.querySelectorAll('.prompt-carousel-slide').length === 1)) {
      carousel.style.aspectRatio = ratioStr;
      carousel.setAttribute('data-aspect-ratio', ratio.toFixed(4));
      carousel.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
      if (ratio >= 0.92 && ratio <= 1.08) {
        carousel.classList.add('aspect-square');
      } else if (ratio < 0.92) {
        carousel.classList.add('aspect-portrait');
      } else {
        carousel.classList.add('aspect-landscape');
      }
    }
  }
};

// Skill Card Hover Video Playback & Pause on Leave
$(document).on('mouseenter', '.skill-card-wrapper', function() {
  var activeSlide = $(this).find('.prompt-carousel-slide.active');
  var vid = activeSlide.find('video.skill-card-video').get(0);
  if (vid) {
    vid.muted = true;
    var playPromise = vid.play();
    if (playPromise !== undefined) {
      playPromise.catch(function() {});
    }
    $(this).find('.skill-video-play-badge').css('opacity', '0');
  }
});

$(document).on('mouseleave', '.skill-card-wrapper', function() {
  $(this).find('video.skill-card-video').each(function() {
    this.pause();
    this.currentTime = 0;
  });
  $(this).find('.skill-video-play-badge').css('opacity', '1');
});

// Pause videos upon closing Quick View modal
$(document).on('hidden.bs.modal', '#quickViewModal', function() {
  $(this).find('video').each(function() {
    this.pause();
    this.currentTime = 0;
  });
});

// Quick View Modal Media Aspect Ratio Auto-Detection & Preservation
window.detectSkillMediaAspect = function(img) {
  if (!img || !img.naturalWidth || !img.naturalHeight) return;
  var nw = img.naturalWidth;
  var nh = img.naturalHeight;
  var ratio = nw / nh;
  var ratioStr = nw + ' / ' + nh;

  var stage = img.closest('.skill-modal-stage');
  if (stage) {
    stage.style.aspectRatio = ratioStr;
    stage.setAttribute('data-aspect-ratio', ratio.toFixed(4));
    stage.setAttribute('data-natural-width', nw);
    stage.setAttribute('data-natural-height', nh);

    stage.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
    if (ratio >= 0.92 && ratio <= 1.08) {
      stage.classList.add('aspect-square');
    } else if (ratio < 0.92) {
      stage.classList.add('aspect-portrait');
    } else {
      stage.classList.add('aspect-landscape');
    }
  }

  var slide = img.closest('.prompt-carousel-slide');
  if (slide) {
    var idx = slide.getAttribute('data-slide-index');
    var gallery = slide.closest('.skill-modal-gallery');
    if (gallery && idx !== null) {
      var thumb = gallery.querySelector('.skill-gallery-thumb-item[data-target-index="' + idx + '"]');
      if (thumb) {
        thumb.style.aspectRatio = ratioStr;
        thumb.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
        if (ratio >= 0.92 && ratio <= 1.08) {
          thumb.classList.add('aspect-square');
        } else if (ratio < 0.92) {
          thumb.classList.add('aspect-portrait');
        } else {
          thumb.classList.add('aspect-landscape');
        }
      }
    }
  }
};

window.onSkillModalThumbLoad = function(thumbImg) {
  if (!thumbImg || !thumbImg.naturalWidth || !thumbImg.naturalHeight) return;
  var nw = thumbImg.naturalWidth;
  var nh = thumbImg.naturalHeight;
  var ratio = nw / nh;
  var thumbItem = thumbImg.closest('.skill-gallery-thumb-item');
  if (thumbItem) {
    thumbItem.style.aspectRatio = nw + ' / ' + nh;
    thumbItem.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
    if (ratio >= 0.92 && ratio <= 1.08) {
      thumbItem.classList.add('aspect-square');
    } else if (ratio < 0.92) {
      thumbItem.classList.add('aspect-portrait');
    } else {
      thumbItem.classList.add('aspect-landscape');
    }
  }
};

window.initQuickViewMedia = function(container) {
  var root = container || document;
  var imgs = root.querySelectorAll('.skill-modal-main-img, .skill-modal-gallery .skill-gallery-thumb-item img');
  imgs.forEach(function(img) {
    if (img.complete && img.naturalWidth) {
      if (img.classList.contains('skill-modal-main-img')) {
        window.detectSkillMediaAspect(img);
      } else {
        window.onSkillModalThumbLoad(img);
      }
    }
  });

  var vids = root.querySelectorAll('.skill-modal-stage video.skill-main-video');
  vids.forEach(function(vid) {
    if (vid.readyState >= 1 && vid.videoWidth) {
      window.detectSkillVideoAspect(vid);
    } else {
      vid.addEventListener('loadedmetadata', function() {
        window.detectSkillVideoAspect(this);
      }, { once: true });
    }
  });
};

// Skill Card Media Slider (Mode: Card) Dynamic Aspect Ratio Detector
window.detectSkillCardAspect = function(img) {
  if (!img || !img.naturalWidth || !img.naturalHeight) return;
  var nw = img.naturalWidth;
  var nh = img.naturalHeight;
  var ratioStr = nw + ' / ' + nh;
  var ratio = nw / nh;

  var slide = img.closest('.prompt-carousel-slide');
  if (slide) {
    slide.setAttribute('data-aspect-ratio', ratioStr);
    slide.setAttribute('data-natural-width', nw);
    slide.setAttribute('data-natural-height', nh);

    var carousel = slide.closest('.skill-card-media-box');
    if (carousel && (slide.classList.contains('active') || carousel.querySelectorAll('.prompt-carousel-slide').length === 1)) {
      carousel.style.aspectRatio = ratioStr;
      carousel.setAttribute('data-aspect-ratio', ratio.toFixed(4));
      carousel.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
      if (ratio >= 0.92 && ratio <= 1.08) {
        carousel.classList.add('aspect-square');
      } else if (ratio < 0.92) {
        carousel.classList.add('aspect-portrait');
      } else {
        carousel.classList.add('aspect-landscape');
      }
    }
  }
};

window.initSkillCardAspects = function(container) {
  var root = container || document;
  var imgs = root.querySelectorAll('.skill-card-media-box img.skill-gallery-img');
  imgs.forEach(function(img) {
    if (img.complete && img.naturalWidth) {
      window.detectSkillCardAspect(img);
    }
  });

  var vids = root.querySelectorAll('.skill-card-media-box video.skill-card-video');
  vids.forEach(function(vid) {
    if (vid.readyState >= 1 && vid.videoWidth) {
      window.detectSkillVideoAspect(vid);
    } else {
      vid.addEventListener('loadedmetadata', function() {
        window.detectSkillVideoAspect(this);
      }, { once: true });
    }
  });
};

// Skill Detail Page Gallery (Mode: Detail) Dynamic Aspect Ratio Detector
window.detectSkillDetailAspect = function(img) {
  if (!img || !img.naturalWidth || !img.naturalHeight) return;
  var nw = img.naturalWidth;
  var nh = img.naturalHeight;
  var ratio = nw / nh;
  var ratioStr = nw + ' / ' + nh;

  var stage = img.closest('.skill-detail-stage');
  if (stage) {
    stage.style.aspectRatio = ratioStr;
    stage.setAttribute('data-aspect-ratio', ratio.toFixed(4));
    stage.setAttribute('data-natural-width', nw);
    stage.setAttribute('data-natural-height', nh);

    stage.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
    if (ratio >= 0.92 && ratio <= 1.08) {
      stage.classList.add('aspect-square');
    } else if (ratio < 0.92) {
      stage.classList.add('aspect-portrait');
    } else {
      stage.classList.add('aspect-landscape');
    }
  }

  var slide = img.closest('.prompt-carousel-slide');
  if (slide) {
    slide.setAttribute('data-aspect-ratio', ratioStr);
    var idx = slide.getAttribute('data-slide-index');
    var gallery = slide.closest('.skill-detail-gallery');
    if (gallery && idx !== null) {
      var thumb = gallery.querySelector('.skill-gallery-thumb-item[data-target-index="' + idx + '"]');
      if (thumb) {
        thumb.style.aspectRatio = ratioStr;
        thumb.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
        if (ratio >= 0.92 && ratio <= 1.08) {
          thumb.classList.add('aspect-square');
        } else if (ratio < 0.92) {
          thumb.classList.add('aspect-portrait');
        } else {
          thumb.classList.add('aspect-landscape');
        }
      }
    }
  }
};

window.onSkillDetailThumbLoad = function(thumbImg) {
  if (!thumbImg || !thumbImg.naturalWidth || !thumbImg.naturalHeight) return;
  var nw = thumbImg.naturalWidth;
  var nh = thumbImg.naturalHeight;
  var ratio = nw / nh;
  var thumbItem = thumbImg.closest('.skill-gallery-thumb-item');
  if (thumbItem) {
    thumbItem.style.aspectRatio = nw + ' / ' + nh;
    thumbItem.classList.remove('aspect-square', 'aspect-portrait', 'aspect-landscape');
    if (ratio >= 0.92 && ratio <= 1.08) {
      thumbItem.classList.add('aspect-square');
    } else if (ratio < 0.92) {
      thumbItem.classList.add('aspect-portrait');
    } else {
      thumbItem.classList.add('aspect-landscape');
    }
  }
};

window.initSkillDetailMedia = function(container) {
  var root = container || document;
  var imgs = root.querySelectorAll('.skill-detail-main-img, .skill-detail-gallery .skill-gallery-thumb-item img');
  imgs.forEach(function(img) {
    if (img.complete && img.naturalWidth) {
      if (img.classList.contains('skill-detail-main-img')) {
        window.detectSkillDetailAspect(img);
      } else {
        window.onSkillDetailThumbLoad(img);
      }
    }
  });

  var vids = root.querySelectorAll('.skill-detail-stage video.skill-main-video');
  vids.forEach(function(vid) {
    if (vid.readyState >= 1 && vid.videoWidth) {
      window.detectSkillVideoAspect(vid);
    } else {
      vid.addEventListener('loadedmetadata', function() {
        window.detectSkillVideoAspect(this);
      }, { once: true });
    }
  });
};

window.showSkillDailyLimitAlert = function(title, message) {
  var alertTitle = title || @json(\Lang::has('misc.daily_limit_reached') ? __('misc.daily_limit_reached') : 'Daily Limit Reached');
  var alertText = message || @json(\Lang::has('misc.daily_limit_skills_reached') ? __('misc.daily_limit_skills_reached') : "You've reached today's skill download limit. Your download allowance will reset tomorrow.");

  if (typeof swal === 'function') {
    swal({
      title: alertTitle,
      text: alertText,
      type: "warning",
      confirmButtonText: @json(\Lang::has('users.ok') ? __('users.ok') : 'OK'),
      confirmButtonColor: "#101828"
    });
  } else {
    alert(alertTitle + "\n\n" + alertText);
  }
};

@if (session('skill_daily_limit_reached'))
$(document).ready(function() {
  var limitFlash = @json(session('skill_daily_limit_reached'));
  window.showSkillDailyLimitAlert(limitFlash.title, limitFlash.message);
});
@endif

$(document).on('click', 'a[href*="/skills/"][href$="/download"], a.download-skill-btn, a.btn-quickview-download', function(e) {
  var $link = $(this);
  var downloadUrl = $link.attr('href');
  if (!downloadUrl || downloadUrl.indexOf('/download') === -1) {
    return;
  }

  e.preventDefault();
  if ($link.data('skill-checking')) {
    return;
  }
  $link.data('skill-checking', true);

  var separator = downloadUrl.indexOf('?') === -1 ? '?' : '&';
  $.ajax({
    url: downloadUrl + separator + 'preflight=1',
    type: 'GET',
    dataType: 'json',
    success: function(res) {
      $link.data('skill-checking', false);
      if (res && res.allowed) {
        window.location.href = downloadUrl;
      }
    },
    error: function(xhr) {
      $link.data('skill-checking', false);
      var res = xhr.responseJSON;
      if (xhr.status === 429 && res && res.code === 'daily_skill_limit_reached') {
        window.showSkillDailyLimitAlert(res.title, res.message);
      } else if (res && res.redirect) {
        window.location.href = res.redirect;
      } else {
        window.location.href = downloadUrl;
      }
    }
  });
});
</script>
