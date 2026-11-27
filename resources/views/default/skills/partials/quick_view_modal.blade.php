<div class="modal-header border-0 pb-0">
    <div class="d-flex align-items-center gap-2">
        @if ($skill->category === 'video')
            <span class="badge rounded-pill bg-purple-subtle text-purple px-2.5 py-1 fw-bold" style="background-color: rgba(139, 92, 246, 0.15); color: #8b5cf6;">
                <i class="bi bi-camera-reels me-1"></i> VIDEO SKILL
            </span>
        @else
            <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-2.5 py-1 fw-bold">
                <i class="bi bi-image me-1"></i> IMAGE SKILL
            </span>
        @endif
        <span class="badge bg-body-secondary text-body font-monospace">v{{ $skill->version }}</span>
        <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $skill->ai_platform }}</span>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-4">
    <div class="row g-4 align-items-start">
        <!-- Media Preview Gallery -->
        <div class="col-md-6">
            @include('default.skills.partials.media_gallery', ['skill' => $skill, 'mode' => 'modal'])
        </div>

        <!-- Details & Download -->
        <div class="col-md-6 d-flex flex-column">
            <h4 class="fw-bold mb-2">{{ $skill->title }}</h4>
            <p class="text-muted small mb-3">{{ $skill->short_description }}</p>

            <div class="bg-body-secondary p-3 rounded-3 mb-3 small">
                <div class="row g-2">
                    <div class="col-6">
                        <span class="text-muted d-block">AI Platform:</span>
                        <strong class="text-body">{{ $skill->ai_platform }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">File Size:</span>
                        <strong class="text-body">{{ $skill->formatted_file_size }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">License:</span>
                        <strong class="text-success"><i class="bi bi-check2-circle me-1"></i> Commercial</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Format:</span>
                        <strong class="text-body">Private ZIP Archive</strong>
                    </div>
                </div>
            </div>

            <!-- Tags -->
            @if (!empty($skill->tags_array))
                <div class="mb-4">
                    <div class="small text-muted mb-1">Tags & Keywords:</div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach ($skill->tags_array as $t)
                            <span class="badge bg-secondary bg-opacity-10 text-muted border small">#{{ $t }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="quickview-modal-actions mt-auto pt-3 border-top d-flex flex-column flex-sm-row align-items-stretch">
                <a href="{{ url('skills/' . $skill->slug) }}" class="btn btn-quickview-details rounded-pill">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Full Details Guide</span>
                </a>

                @if ($canDownload)
                    <a href="{{ url('skills/' . $skill->slug . '/download') }}" class="btn btn-quickview-download rounded-pill">
                        <i class="bi bi-cloud-arrow-down-fill fs-5"></i>
                        <span>Download Pack ZIP</span>
                    </a>
                @else
                    <a href="{{ url('pricing?upgrade=skills&plan=pro_skills_399') }}" class="btn btn-quickview-unlock rounded-pill">
                        <span class="quickview-lock-badge">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <span>Unlock with Pro + Skills</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* ==========================================================================
   QUICK VIEW MODAL - DYNAMIC IMAGE ASPECT RATIO & PRESENTATION STYLES
   ========================================================================== */
.skill-modal-gallery {
  display: flex !important;
  flex-direction: column !important;
  width: 100% !important;
}

/* Modal Carousel Container */
.skill-modal-gallery .prompt-card-carousel {
  background-color: #ffffff !important;
  border: 2.5px solid #ffffff !important;
  border-radius: 18px !important;
  width: 100% !important;
  max-width: 100% !important;
  margin: 0 auto 1rem auto !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  overflow: hidden !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(0, 0, 0, 0.05) !important;
  position: relative !important;
  transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
}

[data-bs-theme="dark"] .skill-modal-gallery .prompt-card-carousel,
[data-theme="dark"] .skill-modal-gallery .prompt-card-carousel,
body.dark-mode .skill-modal-gallery .prompt-card-carousel {
  border-color: #ffffff !important;
  background-color: #0b0f17 !important;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.2) !important;
}

.skill-modal-gallery .prompt-carousel-track {
  width: 100% !important;
  height: auto !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  position: relative !important;
}

.skill-modal-gallery .prompt-carousel-slide {
  width: 100% !important;
  display: none !important;
  align-items: center !important;
  justify-content: center !important;
}

.skill-modal-gallery .prompt-carousel-slide.active {
  display: flex !important;
  width: 100% !important;
  height: auto !important;
  position: relative !important;
}

/* Modal Slide Stage with Natural Aspect Ratio */
.skill-modal-gallery .skill-modal-stage {
  position: relative !important;
  width: 100% !important;
  max-width: 100% !important;
  max-height: 440px !important;
  background-color: #ffffff !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  overflow: hidden !important;
  margin: 0 auto !important;
  transition: aspect-ratio 0.25s cubic-bezier(0.16, 1, 0.3, 1), max-height 0.25s ease !important;
}

[data-bs-theme="dark"] .skill-modal-gallery .skill-modal-stage,
[data-theme="dark"] .skill-modal-gallery .skill-modal-stage,
body.dark-mode .skill-modal-gallery .skill-modal-stage {
  background-color: #0b0f17 !important;
}

/* 1. Square Images (1:1) */
.skill-modal-gallery .skill-modal-stage.aspect-square {
  aspect-ratio: 1 / 1;
  max-width: 440px;
}

/* 2. Portrait / Vertical Images */
.skill-modal-gallery .skill-modal-stage.aspect-portrait {
  width: auto !important;
  max-width: 100% !important;
  max-height: 440px !important;
}

/* 3. Landscape / Horizontal Images */
.skill-modal-gallery .skill-modal-stage.aspect-landscape {
  width: 100% !important;
  max-width: 100% !important;
}

/* Natural Image Visibility - Zero Cropping, Zero Distortion */
.skill-modal-gallery .skill-modal-stage img.skill-modal-main-img {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 440px !important;
  object-fit: contain !important;
  display: block !important;
  margin: 0 auto !important;
  transition: none !important;
  transform: none !important;
}

.skill-modal-gallery .skill-modal-stage img.skill-modal-main-img:hover {
  transform: none !important;
}

.skill-modal-gallery .skill-modal-stage video {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 440px !important;
  object-fit: contain !important;
  display: block !important;
}

/* ==========================================================================
   THUMBNAILS STRIP - DYNAMIC ASPECT RATIOS (UNCLIPPED HOVER)
   ========================================================================== */
.skill-modal-gallery .skill-modal-thumbnails {
  display: flex !important;
  gap: 8px !important;
  overflow-x: auto !important;
  padding: 8px 4px !important;
  width: 100% !important;
  align-items: center !important;
  box-sizing: border-box !important;
}

.skill-modal-gallery .skill-gallery-thumb-item {
  height: 64px !important;
  width: auto !important;
  min-width: 44px !important;
  max-width: 120px !important;
  flex-shrink: 0 !important;
  cursor: pointer !important;
  background: #ffffff !important;
  border-radius: 12px !important;
  overflow: hidden !important;
  border: 2.5px solid #ffffff !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(0, 0, 0, 0.08) !important;
  transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  padding: 1px !important;
  box-sizing: border-box !important;
  transform: none !important;
}

[data-bs-theme="dark"] .skill-modal-gallery .skill-gallery-thumb-item,
[data-theme="dark"] .skill-modal-gallery .skill-gallery-thumb-item,
body.dark-mode .skill-modal-gallery .skill-gallery-thumb-item {
  background: #0f172a !important;
  border-color: #ffffff !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.2) !important;
}

.skill-modal-gallery .skill-gallery-thumb-item:hover {
  transform: none !important;
  border-color: #ffffff !important;
  box-shadow: 0 0 0 2.5px #00d690, 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}

.skill-modal-gallery .skill-gallery-thumb-item.border-primary,
.skill-modal-gallery .skill-gallery-thumb-item.ring-2,
.skill-modal-gallery .skill-gallery-thumb-item.active-thumb {
  border-color: #ffffff !important;
  box-shadow: 0 0 0 2.5px #00d690, 0 4px 12px rgba(0, 214, 144, 0.35) !important;
  transform: none !important;
}

.skill-modal-gallery .skill-gallery-thumb-item.aspect-square {
  aspect-ratio: 1 / 1 !important;
  width: 64px !important;
}

.skill-modal-gallery .skill-gallery-thumb-item.aspect-portrait {
  aspect-ratio: 3 / 4;
}

.skill-modal-gallery .skill-gallery-thumb-item.aspect-landscape {
  aspect-ratio: 16 / 9;
}

.skill-modal-gallery .skill-gallery-thumb-item img {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 100% !important;
  object-fit: contain !important;
  display: block !important;
  border-radius: 6px !important;
  transition: none !important;
  transform: none !important;
}

.skill-modal-gallery .skill-gallery-thumb-item:hover img {
  transform: none !important;
}

/* Quick View Actions Scoped Styles */
.quickview-modal-actions {
  display: flex !important;
  gap: 12px !important;
  border-top: 1px solid rgba(226, 232, 240, 0.9) !important;
}

@media (max-width: 575px) {
  .quickview-modal-actions {
    flex-direction: column !important;
    gap: 10px !important;
  }
}

.quickview-modal-actions .btn-quickview-details {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  height: 46px !important;
  padding: 0 0.95rem !important;
  font-size: 0.84rem !important;
  font-weight: 600 !important;
  color: #1e293b !important;
  background: #f8fafc !important;
  border: 1.5px solid #cbd5e1 !important;
  border-radius: 9999px !important;
  text-decoration: none !important;
  white-space: nowrap !important;
  transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1) !important;
  flex: 1 1 0 !important;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
}

.quickview-modal-actions .btn-quickview-details i {
  margin-right: 8px !important;
  font-size: 1rem !important;
  display: inline-flex !important;
  align-items: center !important;
  opacity: 0.8 !important;
  flex-shrink: 0 !important;
}

.quickview-modal-actions .btn-quickview-details:hover {
  background: #ffffff !important;
  border-color: #059669 !important;
  color: #059669 !important;
  box-shadow: 0 6px 16px rgba(5, 150, 105, 0.14) !important;
  transform: translateY(-1.5px) !important;
}

[data-bs-theme="dark"] .quickview-modal-actions .btn-quickview-details,
[data-theme="dark"] .quickview-modal-actions .btn-quickview-details,
body.dark-mode .quickview-modal-actions .btn-quickview-details {
  background: rgba(255, 255, 255, 0.06) !important;
  border-color: rgba(255, 255, 255, 0.16) !important;
  color: #f1f5f9 !important;
}

[data-bs-theme="dark"] .quickview-modal-actions .btn-quickview-details:hover,
[data-theme="dark"] .quickview-modal-actions .btn-quickview-details:hover,
body.dark-mode .quickview-modal-actions .btn-quickview-details:hover {
  background: rgba(255, 255, 255, 0.12) !important;
  border-color: #00d690 !important;
  color: #00d690 !important;
}

.quickview-modal-actions .btn-quickview-unlock {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  height: 46px !important;
  padding: 0 1.15rem !important;
  font-size: 0.84rem !important;
  font-weight: 700 !important;
  letter-spacing: -0.15px !important;
  color: #ffffff !important;
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #0f172a 100%) !important;
  border: 1px solid rgba(255, 255, 255, 0.16) !important;
  border-radius: 9999px !important;
  text-decoration: none !important;
  white-space: nowrap !important;
  transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1) !important;
  flex: 1.25 1 0 !important;
  box-shadow: 0 4px 14px rgba(15, 23, 42, 0.28), 0 1px 2px rgba(0, 0, 0, 0.2) !important;
}

.quickview-modal-actions .btn-quickview-unlock:hover {
  background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
  border-color: rgba(245, 158, 11, 0.6) !important;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.4), 0 0 18px rgba(245, 158, 11, 0.28) !important;
  color: #ffffff !important;
  transform: translateY(-1.5px) !important;
}

.quickview-modal-actions .quickview-lock-badge {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 22px !important;
  height: 22px !important;
  border-radius: 50% !important;
  background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%) !important;
  color: #0f172a !important;
  font-size: 0.7rem !important;
  margin-right: 8px !important;
  flex-shrink: 0 !important;
  box-shadow: 0 2px 6px rgba(217, 119, 6, 0.4) !important;
  transition: transform 0.2s ease !important;
}

.quickview-modal-actions .btn-quickview-unlock:hover .quickview-lock-badge {
  transform: scale(1.12) rotate(-6deg) !important;
}

.quickview-modal-actions .btn-quickview-download {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  height: 46px !important;
  padding: 0 1.15rem !important;
  font-size: 0.84rem !important;
  font-weight: 700 !important;
  color: #ffffff !important;
  background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
  border: 1px solid rgba(255, 255, 255, 0.2) !important;
  border-radius: 9999px !important;
  text-decoration: none !important;
  white-space: nowrap !important;
  transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1) !important;
  flex: 1.25 1 0 !important;
  box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35) !important;
}

.quickview-modal-actions .btn-quickview-download i {
  margin-right: 8px !important;
  font-size: 1.15rem !important;
  display: inline-flex !important;
  align-items: center !important;
  flex-shrink: 0 !important;
}

.quickview-modal-actions .btn-quickview-download:hover {
  background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
  box-shadow: 0 8px 22px rgba(16, 185, 129, 0.45) !important;
  color: #ffffff !important;
  transform: translateY(-1.5px) !important;
}
</style>

<script>
(function() {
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
  };

  // Run immediately for cached images
  if (typeof window.initQuickViewMedia === 'function') {
    setTimeout(function() {
      window.initQuickViewMedia(document);
    }, 10);
  }
})();
</script>
