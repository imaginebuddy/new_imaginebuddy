<style type="text/css">
/* ==========================================================================
   SKILL CARD - SHARED STYLES (Mode: Card)
   Used across /skills index and /skills/{slug} related cards
   ========================================================================== */
.skill-card-wrapper {
  background: #ffffff;
  border: 1px solid #eef2f6;
  border-radius: 24px;
  padding: 12px 12px 16px 12px;
  box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
  transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  display: flex;
  flex-direction: column;
}

[data-bs-theme="dark"] .skill-card-wrapper,
[data-theme="dark"] .skill-card-wrapper,
body.dark-mode .skill-card-wrapper,
html[data-bs-theme="dark"] .skill-card-wrapper {
  background: #0d131f;
  border-color: rgba(255, 255, 255, 0.08);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
}

.skill-card-wrapper:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 24px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.05);
  border-color: #cbd5e1;
}

[data-bs-theme="dark"] .skill-card-wrapper:hover,
[data-theme="dark"] .skill-card-wrapper:hover,
body.dark-mode .skill-card-wrapper:hover,
html[data-bs-theme="dark"] .skill-card-wrapper:hover {
  border-color: rgba(0, 214, 144, 0.4);
  box-shadow: 0 12px 26px -4px rgba(0, 0, 0, 0.55);
}

/* ==========================================================================
   SKILLS DYNAMIC MASONRY GRID (Consistent with Homepage .flex-images)
   ========================================================================== */
#skillsFlexGrid,
.skills-masonry-grid {
  display: block !important;
  column-count: 3 !important;
  column-gap: 0.25rem !important;
  overflow: visible !important;
  height: auto !important;
  margin: 0 -10px !important;
  padding: 0 !important;
  box-sizing: border-box !important;
  width: calc(100% + 20px) !important;
}

#skillsFlexGrid .item,
#skillsFlexGrid .skill-card-masonry-item,
.skills-masonry-grid .skill-card-masonry-item {
  width: 100% !important;
  max-width: 100% !important;
  min-width: 0 !important;
  display: inline-block !important;
  break-inside: avoid !important;
  page-break-inside: avoid !important;
  -webkit-column-break-inside: avoid !important;
  margin: 0 !important;
  padding: 6px 10px 20px 10px !important;
  background: transparent !important;
  background-color: transparent !important;
  border: none !important;
  box-shadow: none !important;
  float: none !important;
  box-sizing: border-box !important;
  height: auto !important;
  vertical-align: top !important;
}

#skillsFlexGrid .skill-card-wrapper,
.skills-masonry-grid .skill-card-wrapper {
  width: 100% !important;
  height: auto !important;
  display: flex !important;
  flex-direction: column !important;
  margin: 0 !important;
}

#skillsFlexGrid:not(:has(> .skill-card-masonry-item:nth-child(6))),
.skills-masonry-grid:not(:has(> .skill-card-masonry-item:nth-child(6))) {
  display: grid !important;
  grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
  column-count: unset !important;
  gap: 1.25rem !important;
  row-gap: 1.25rem !important;
  column-gap: 1.25rem !important;
  align-items: start !important;
}

#skillsFlexGrid:not(:has(> .skill-card-masonry-item:nth-child(6))) > .skill-card-masonry-item,
.skills-masonry-grid:not(:has(> .skill-card-masonry-item:nth-child(6))) > .skill-card-masonry-item {
  padding: 0 !important;
  display: block !important;
}

#skillsFlexGrid:not(:has(> .skill-card-masonry-item:nth-child(6))) > :not(.skill-card-masonry-item),
.skills-masonry-grid:not(:has(> .skill-card-masonry-item:nth-child(6))) > :not(.skill-card-masonry-item) {
  grid-column: 1 / -1;
}

@media (max-width: 991px) {
  #skillsFlexGrid,
  .skills-masonry-grid {
    column-count: 2 !important;
    column-gap: 1.25rem !important;
  }
  #skillsFlexGrid:not(:has(> .skill-card-masonry-item:nth-child(6))),
  .skills-masonry-grid:not(:has(> .skill-card-masonry-item:nth-child(6))) {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 1.25rem !important;
  }
  #skillsFlexGrid .item,
  #skillsFlexGrid .skill-card-masonry-item,
  .skills-masonry-grid .skill-card-masonry-item {
    padding: 0 0 1.25rem 0 !important;
  }
  #skillsFlexGrid:not(:has(> .skill-card-masonry-item:nth-child(6))) > .skill-card-masonry-item,
  .skills-masonry-grid:not(:has(> .skill-card-masonry-item:nth-child(6))) > .skill-card-masonry-item {
    padding: 0 !important;
  }
}

@media (max-width: 575px) {
  #skillsFlexGrid,
  .skills-masonry-grid {
    column-count: 1 !important;
    column-gap: 0 !important;
  }
  #skillsFlexGrid:not(:has(> .skill-card-masonry-item:nth-child(6))),
  .skills-masonry-grid:not(:has(> .skill-card-masonry-item:nth-child(6))) {
    grid-template-columns: minmax(0, 1fr) !important;
    gap: 1rem !important;
  }
  #skillsFlexGrid .item,
  #skillsFlexGrid .skill-card-masonry-item,
  .skills-masonry-grid .skill-card-masonry-item {
    padding: 0 0 1rem 0 !important;
  }
  #skillsFlexGrid:not(:has(> .skill-card-masonry-item:nth-child(6))) > .skill-card-masonry-item,
  .skills-masonry-grid:not(:has(> .skill-card-masonry-item:nth-child(6))) > .skill-card-masonry-item {
    padding: 0 !important;
  }
}

/* Media Slider Container inside card - Dynamic Aspect Ratio */
.skill-card-media-box {
  border-radius: 18px;
  overflow: hidden;
  position: relative;
  background-color: #f8fafc;
  width: 100%;
  height: auto;
  min-height: 160px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: aspect-ratio 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

[data-bs-theme="dark"] .skill-card-media-box,
[data-theme="dark"] .skill-card-media-box,
body.dark-mode .skill-card-media-box {
  background-color: #0b0f17;
}

.skill-card-media-box .prompt-carousel-track,
.skill-card-media-box .prompt-carousel-slide {
  height: 100%;
  width: 100%;
}

.skill-card-media-box .prompt-carousel-slide {
  display: none;
  align-items: center;
  justify-content: center;
}

.skill-card-media-box .prompt-carousel-slide.active {
  display: flex;
}

.skill-card-media-box .prompt-carousel-slide a {
  height: 100%;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: transparent;
  text-decoration: none;
}

.skill-card-media-box img.skill-gallery-img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  display: block;
  margin: 0 auto;
  transition: transform 0.3s ease;
}

.skill-card-media-box video.skill-card-video {
  width: 100%;
  height: 100%;
  object-fit: contain;
  display: block;
  margin: 0 auto;
  pointer-events: none;
  background-color: #0b0f17;
}

.skill-card-wrapper:hover .skill-card-media-box img.skill-gallery-img {
  transform: scale(1.02);
}

.skill-card-wrapper:hover .skill-card-media-box .skill-video-play-badge {
  opacity: 0;
  transform: translate(-50%, -50%) scale(0.85);
}

/* Badges */
.skill-badge-category {
  background: rgba(15, 23, 42, 0.07) !important;
  color: #334155 !important;
  font-weight: 700;
  font-size: 0.65rem;
  padding: 2px 7px;
  border-radius: 9999px;
  border: 1px solid rgba(15, 23, 42, 0.14);
  line-height: 1.2;
}

[data-bs-theme="dark"] .skill-badge-category,
html[data-bs-theme="dark"] .skill-badge-category {
  background: rgba(255, 255, 255, 0.08) !important;
  color: #e2e8f0 !important;
  border-color: rgba(255, 255, 255, 0.15);
}

/* Heart / Favorite / Download Circle Badge */
.skill-card-fav-badge {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.88);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.6);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  pointer-events: auto;
  transition: transform 0.2s ease, background 0.2s ease;
  user-select: none;
}

.skill-card-fav-badge:hover {
  transform: scale(1.08);
  background: #ffffff;
}

.skill-card-fav-badge .fav-icon {
  color: #059669;
  font-size: 0.82rem;
  line-height: 1;
}

.skill-card-fav-badge .fav-count {
  font-size: 0.62rem;
  font-weight: 800;
  color: #1e293b;
  line-height: 1;
  margin-top: 1px;
}

[data-bs-theme="dark"] .skill-card-fav-badge,
[data-theme="dark"] .skill-card-fav-badge,
body.dark-mode .skill-card-fav-badge {
  background: rgba(15, 23, 42, 0.88) !important;
  border: 1px solid rgba(255, 255, 255, 0.18) !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
}

[data-bs-theme="dark"] .skill-card-fav-badge .fav-count,
[data-theme="dark"] .skill-card-fav-badge .fav-count,
body.dark-mode .skill-card-fav-badge .fav-count {
  color: #f8fafc !important;
}

/* Dots Styling matching reference */
.skill-card-media-box .prompt-carousel-dots {
  position: absolute;
  bottom: 12px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 15;
  display: flex;
  align-items: center;
  gap: 5px;
  pointer-events: auto;
}

.skill-card-media-box .prompt-carousel-dot {
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.6);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  display: inline-block;
  cursor: pointer;
}

.skill-card-media-box .prompt-carousel-dot.active {
  width: 20px;
  height: 5px;
  border-radius: 100px;
  background-color: #ffffff;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.45);
}

/* Quick View Hover Button */
.skill-card-quickview-btn {
  opacity: 0;
  transform: translate(-50%, -40%);
  transition: opacity 0.2s ease, transform 0.2s ease;
  background: rgba(15, 23, 42, 0.88) !important;
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 255, 255, 0.25) !important;
  color: #ffffff !important;
  font-size: 0.82rem;
  font-weight: 700;
  padding: 0.5rem 1.15rem !important;
  gap: 0.55rem;
  letter-spacing: 0.2px;
  white-space: nowrap;
}

.skill-card-quickview-btn i {
  font-size: 0.95rem;
  line-height: 1;
}

.skill-card-wrapper:hover .skill-card-quickview-btn {
  opacity: 1;
  transform: translate(-50%, -50%);
}

/* Card Body Content */
.skill-card-info {
  padding: 18px 2px 2px 2px;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}

.skill-card-heading {
  font-size: 1.12rem;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.32;
  margin-bottom: 0.45rem;
  letter-spacing: -0.2px;
}

[data-bs-theme="dark"] .skill-card-heading,
html[data-bs-theme="dark"] .skill-card-heading {
  color: #f8fafc;
}

.skill-card-heading a {
  color: inherit;
  text-decoration: none;
  transition: color 0.2s ease;
}

.skill-card-heading a:hover {
  color: #00d690;
}

.skill-card-snippet {
  font-size: 0.84rem;
  color: #94a3b8;
  line-height: 1.48;
  margin-bottom: 1.15rem;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  min-height: 2.5rem;
}

[data-bs-theme="light"] .skill-card-snippet,
html[data-bs-theme="light"] .skill-card-snippet {
  color: #64748b;
}

/* Action Buttons Row */
.skill-card-actions {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 6px;
  margin-top: auto;
  padding-top: 0.5rem;
}

/* Left Pill Button: "View Skill & Blueprint" */
.btn-skill-collection {
  height: 36px !important;
  background: #f1f5f9;
  color: #0f172a !important;
  border: 1px solid #e2e8f0;
  border-radius: 9999px;
  padding: 0 12px !important;
  font-size: 0.76rem !important;
  font-weight: 700 !important;
  letter-spacing: -0.1px;
  text-decoration: none !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  line-height: 1 !important;
  transition: all 0.2s ease;
  white-space: nowrap;
}

[data-bs-theme="dark"] .btn-skill-collection,
html[data-bs-theme="dark"] .btn-skill-collection {
  background: rgba(255, 255, 255, 0.08);
  border-color: rgba(255, 255, 255, 0.12);
  color: #f8fafc !important;
}

.btn-skill-collection:hover {
  background: #e2e8f0;
  color: #0f172a !important;
  transform: translateY(-1px);
}

[data-bs-theme="dark"] .btn-skill-collection:hover,
html[data-bs-theme="dark"] .btn-skill-collection:hover {
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff !important;
}

/* Right Group: Share & Download */
.skill-card-right-group {
  display: flex;
  align-items: center;
  gap: 6px;
  flex-shrink: 0;
}

/* Share Button */
.btn-skill-share {
  width: 36px;
  height: 36px;
  min-width: 36px;
  border-radius: 50%;
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  color: #0f172a;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0;
  transition: all 0.2s ease;
  cursor: pointer;
  flex-shrink: 0;
}

[data-bs-theme="dark"] .btn-skill-share,
html[data-bs-theme="dark"] .btn-skill-share {
  background: rgba(255, 255, 255, 0.08);
  border-color: rgba(255, 255, 255, 0.12);
  color: #f8fafc;
}

.btn-skill-share:hover {
  background: #e2e8f0;
  color: #0f172a;
  transform: translateY(-1px);
}

[data-bs-theme="dark"] .btn-skill-share:hover,
html[data-bs-theme="dark"] .btn-skill-share:hover {
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff;
}

.btn-skill-share i {
  font-size: 0.85rem;
  line-height: 1;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* Download ZIP Button: Dark pill with icon box matching reference design */
.btn-skill-download {
  height: 36px !important;
  background: #0f172a !important;
  color: #ffffff !important;
  border: none;
  border-radius: 9999px;
  padding: 0 6px 0 12px !important;
  font-size: 0.76rem !important;
  font-weight: 700 !important;
  letter-spacing: -0.1px;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 6px !important;
  line-height: 1 !important;
  transition: all 0.2s ease;
  cursor: pointer;
  text-decoration: none !important;
  white-space: nowrap;
}

.btn-skill-download:hover {
  background: #1e293b !important;
  color: #ffffff !important;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}

.btn-skill-download .download-icon-box {
  width: 24px;
  height: 24px;
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.18);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: background 0.2s ease;
  flex-shrink: 0;
}

.btn-skill-download:hover .download-icon-box {
  background: rgba(255, 255, 255, 0.26);
}

.btn-skill-download .download-icon-box i {
  font-size: 0.72rem;
  color: #ffffff;
  line-height: 1;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* Unlock with Pro + Skills Button - Perfectly Centered & Aligned */
.btn-skill-unlock {
  height: 36px !important;
  padding: 0 14px !important;
  background: #0f172a !important;
  color: #ffffff !important;
  border-radius: 9999px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 6px !important;
  font-size: 0.76rem !important;
  font-weight: 700 !important;
  letter-spacing: -0.1px !important;
  line-height: 1 !important;
  white-space: nowrap !important;
  text-decoration: none !important;
  transition: all 0.2s ease;
}

.btn-skill-unlock:hover {
  background: #1e293b !important;
  color: #ffffff !important;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}

.btn-skill-unlock i.bi-lock-fill {
  color: #f59e0b !important;
  font-size: 0.85rem !important;
  line-height: 1 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  position: relative !important;
  top: -0.5px !important;
  margin: 0 !important;
  padding: 0 !important;
  flex-shrink: 0 !important;
}

.btn-skill-unlock span {
  display: inline-flex !important;
  align-items: center !important;
  line-height: 1 !important;
  margin: 0 !important;
  padding: 0 !important;
}

/* Dark Theme Button Adaptations */
[data-bs-theme="dark"] .btn-skill-download,
[data-theme="dark"] .btn-skill-download,
body.dark-mode .btn-skill-download,
[data-bs-theme="dark"] .btn-skill-unlock,
[data-theme="dark"] .btn-skill-unlock,
body.dark-mode .btn-skill-unlock {
  background: #1e293b !important;
  color: #ffffff !important;
  border: 1px solid rgba(255, 255, 255, 0.16) !important;
}

[data-bs-theme="dark"] .btn-skill-download:hover,
[data-theme="dark"] .btn-skill-download:hover,
body.dark-mode .btn-skill-download:hover,
[data-bs-theme="dark"] .btn-skill-unlock:hover,
[data-theme="dark"] .btn-skill-unlock:hover,
body.dark-mode .btn-skill-unlock:hover {
  background: #334155 !important;
  border-color: rgba(0, 214, 144, 0.45) !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
}

/* Mobile Responsive Adjustments for Card Actions */
@media (max-width: 420px) {
  .skill-card-actions {
    gap: 4px !important;
    padding-top: 0.35rem !important;
  }
  .btn-skill-collection {
    padding: 0 8px !important;
    font-size: 0.72rem !important;
    height: 34px !important;
  }
  .btn-skill-share {
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
  }
  .btn-skill-download,
  .btn-skill-unlock {
    padding: 0 10px !important;
    font-size: 0.72rem !important;
    height: 34px !important;
    gap: 4px !important;
  }
  .btn-skill-unlock i.bi-lock-fill {
    font-size: 0.78rem !important;
  }
  .btn-skill-download .download-icon-box {
    width: 20px !important;
    height: 20px !important;
  }
}

/* ==========================================================================
   QUICK VIEW MODAL - ACTION BUTTONS STYLES
   ========================================================================== */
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

[data-bs-theme="dark"] .quickview-modal-actions,
[data-theme="dark"] .quickview-modal-actions,
body.dark-mode .quickview-modal-actions {
  border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
}

/* Secondary Button: Full Details Guide */
.btn-quickview-details {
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

.btn-quickview-details i {
  margin-right: 8px !important;
  font-size: 1rem !important;
  display: inline-flex !important;
  align-items: center !important;
  opacity: 0.8 !important;
  flex-shrink: 0 !important;
}

.btn-quickview-details:hover {
  background: #ffffff !important;
  border-color: #059669 !important;
  color: #059669 !important;
  box-shadow: 0 6px 16px rgba(5, 150, 105, 0.14) !important;
  transform: translateY(-1.5px) !important;
}

.btn-quickview-details:active {
  transform: translateY(0) !important;
}

/* Dark Theme for Details Button */
[data-bs-theme="dark"] .btn-quickview-details,
[data-theme="dark"] .btn-quickview-details,
body.dark-mode .btn-quickview-details {
  background: rgba(255, 255, 255, 0.06) !important;
  border-color: rgba(255, 255, 255, 0.16) !important;
  color: #f1f5f9 !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
}

[data-bs-theme="dark"] .btn-quickview-details:hover,
[data-theme="dark"] .btn-quickview-details:hover,
body.dark-mode .btn-quickview-details:hover {
  background: rgba(255, 255, 255, 0.12) !important;
  border-color: #00d690 !important;
  color: #00d690 !important;
  box-shadow: 0 6px 18px rgba(0, 214, 144, 0.22) !important;
}

/* Primary CTA Button: Unlock with Pro + Skills */
.btn-quickview-unlock {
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

.btn-quickview-unlock:hover {
  background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
  border-color: rgba(245, 158, 11, 0.6) !important;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.4), 0 0 18px rgba(245, 158, 11, 0.28) !important;
  color: #ffffff !important;
  transform: translateY(-1.5px) !important;
}

.btn-quickview-unlock:active {
  transform: translateY(0) !important;
}

/* Golden Lock Badge Inside Unlock Button */
.quickview-lock-badge {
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

.btn-quickview-unlock:hover .quickview-lock-badge {
  transform: scale(1.12) rotate(-6deg) !important;
}

/* Primary CTA Button: Download ZIP (When Unlocked) */
.btn-quickview-download {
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

.btn-quickview-download i {
  margin-right: 8px !important;
  font-size: 1.15rem !important;
  display: inline-flex !important;
  align-items: center !important;
  flex-shrink: 0 !important;
}

.btn-quickview-download:hover {
  background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
  box-shadow: 0 8px 22px rgba(16, 185, 129, 0.45) !important;
  color: #ffffff !important;
  transform: translateY(-1.5px) !important;
}

.btn-quickview-download:active {
  transform: translateY(0) !important;
}

/* ==========================================================================
   QUICK VIEW MODAL - DYNAMIC IMAGE ASPECT RATIO & PRESENTATION STYLES
   ========================================================================== */
.skill-modal-gallery {
  display: flex !important;
  flex-direction: column !important;
  width: 100% !important;
}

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
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45) !important;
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

/* Thumbnails Strip - Unclipped Hover */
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

.skill-modal-gallery .skill-gallery-thumb-item:hover {
  transform: none !important;
  border-color: #ffffff !important;
  box-shadow: 0 0 0 2.5px #00d690, 0 4px 12px rgba(0, 214, 144, 0.25) !important;
}

.skill-modal-gallery .skill-gallery-thumb-item.border-primary,
.skill-modal-gallery .skill-gallery-thumb-item.ring-2,
.skill-modal-gallery .skill-gallery-thumb-item.active-thumb {
  border-color: #ffffff !important;
  box-shadow: 0 0 0 2.5px #00d690, 0 4px 12px rgba(0, 214, 144, 0.4) !important;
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

.skill-modal-gallery .skill-gallery-thumb-item video.skill-thumb-video {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 100% !important;
  object-fit: cover !important;
  display: block !important;
  border-radius: 6px !important;
  pointer-events: none !important;
}

.skill-modal-gallery .skill-gallery-thumb-item:hover img {
  transform: none !important;
}

/* ==========================================================================
   SKILL DETAIL PAGE GALLERY (Mode: Detail)
   Dynamic Aspect Ratio, Zero Cropping, Full Image Visibility
   ========================================================================== */
.skill-detail-gallery .prompt-card-carousel {
  background-color: #ffffff !important;
  border: 1.5px solid #eef2f6 !important;
  border-radius: 24px !important;
  overflow: hidden !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
  margin: 0 auto 1.5rem auto !important;
  width: 100% !important;
  max-width: 100% !important;
  transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
}

[data-bs-theme="dark"] .skill-detail-gallery .prompt-card-carousel,
[data-theme="dark"] .skill-detail-gallery .prompt-card-carousel,
body.dark-mode .skill-detail-gallery .prompt-card-carousel {
  background-color: #0b0f17 !important;
  border-color: rgba(255, 255, 255, 0.1) !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35) !important;
}

.skill-detail-gallery .prompt-carousel-track {
  width: 100% !important;
  height: auto !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  position: relative !important;
}

.skill-detail-gallery .prompt-carousel-slide {
  width: 100% !important;
  display: none !important;
  align-items: center !important;
  justify-content: center !important;
}

.skill-detail-gallery .prompt-carousel-slide.active {
  display: flex !important;
  width: 100% !important;
  height: auto !important;
  position: relative !important;
}

.skill-detail-gallery .skill-detail-stage {
  position: relative !important;
  width: 100% !important;
  max-width: 100% !important;
  max-height: 480px !important;
  background-color: #ffffff !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  overflow: hidden !important;
  margin: 0 auto !important;
  transition: aspect-ratio 0.25s cubic-bezier(0.16, 1, 0.3, 1), max-height 0.25s ease !important;
}

[data-bs-theme="dark"] .skill-detail-gallery .skill-detail-stage,
[data-theme="dark"] .skill-detail-gallery .skill-detail-stage,
body.dark-mode .skill-detail-gallery .skill-detail-stage {
  background-color: #080b12 !important;
}

/* 1. Square Images (1:1) */
.skill-detail-gallery .skill-detail-stage.aspect-square {
  aspect-ratio: 1 / 1;
  max-width: 480px;
}

/* 2. Portrait / Vertical Images */
.skill-detail-gallery .skill-detail-stage.aspect-portrait {
  width: auto !important;
  max-width: 100% !important;
  max-height: 480px !important;
}

/* 3. Landscape / Horizontal Images */
.skill-detail-gallery .skill-detail-stage.aspect-landscape {
  width: 100% !important;
  max-width: 100% !important;
}

.skill-detail-gallery .skill-detail-stage a.skill-detail-lightbox-link {
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 100% !important;
  height: 100% !important;
  cursor: zoom-in;
  text-decoration: none;
  z-index: 2;
  position: relative;
}

.skill-detail-gallery .skill-detail-stage a.skill-detail-lightbox-link:hover img.skill-detail-main-img {
  opacity: 0.96;
}

/* GLightbox - Hide title/description bar to show only pure image in popup */
.glightbox-container .gslide-description,
.glightbox-container .gslide-title,
.glightbox-container .gdesc-inner {
  display: none !important;
}

.glightbox-container .ginner-container.desc-bottom,
.glightbox-container .ginner-container.desc-top {
  padding-bottom: 0 !important;
  margin-bottom: 0 !important;
}

.glightbox-container .gslide-media {
  margin: auto !important;
}

.skill-detail-gallery .skill-detail-stage img.skill-detail-main-img {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 480px !important;
  object-fit: contain !important;
  display: block !important;
  margin: 0 auto !important;
  transition: none !important;
  transform: none !important;
}

.skill-detail-gallery .skill-detail-stage video {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 480px !important;
  object-fit: contain !important;
  display: block !important;
}

/* Thumbnails Strip in Detail Page */
.skill-detail-gallery .skill-gallery-thumb-item {
  height: 64px !important;
  width: auto !important;
  min-width: 48px !important;
  max-width: 110px !important;
  cursor: pointer !important;
  background: #ffffff !important;
  border-radius: 12px !important;
  overflow: hidden !important;
  border: 2px solid #eef2f6 !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06) !important;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  padding: 2px !important;
  box-sizing: border-box !important;
  transform: none !important;
}

[data-bs-theme="dark"] .skill-detail-gallery .skill-gallery-thumb-item,
[data-theme="dark"] .skill-detail-gallery .skill-gallery-thumb-item,
body.dark-mode .skill-detail-gallery .skill-gallery-thumb-item {
  background: #0f172a !important;
  border-color: rgba(255, 255, 255, 0.12) !important;
}

.skill-detail-gallery .skill-gallery-thumb-item:hover {
  transform: none !important;
  border-color: #ffffff !important;
  box-shadow: 0 0 0 2.5px #00d690, 0 4px 12px rgba(0, 214, 144, 0.25) !important;
}

.skill-detail-gallery .skill-gallery-thumb-item.border-primary,
.skill-detail-gallery .skill-gallery-thumb-item.ring-2,
.skill-detail-gallery .skill-gallery-thumb-item.active-thumb {
  border-color: #ffffff !important;
  box-shadow: 0 0 0 2.5px #00d690, 0 4px 12px rgba(0, 214, 144, 0.35) !important;
  transform: none !important;
}

.skill-detail-gallery .skill-gallery-thumb-item.aspect-square {
  aspect-ratio: 1 / 1 !important;
  width: 76px !important;
}

.skill-detail-gallery .skill-gallery-thumb-item.aspect-portrait {
  aspect-ratio: 3 / 4;
}

.skill-detail-gallery .skill-gallery-thumb-item.aspect-landscape {
  aspect-ratio: 16 / 9;
}

.skill-detail-gallery .skill-gallery-thumb-item img {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 100% !important;
  object-fit: contain !important;
  display: block !important;
  border-radius: 8px !important;
  transition: none !important;
  transform: none !important;
}

.skill-detail-gallery .skill-gallery-thumb-item video.skill-thumb-video {
  width: 100% !important;
  height: 100% !important;
  max-width: 100% !important;
  max-height: 100% !important;
  object-fit: cover !important;
  display: block !important;
  border-radius: 8px !important;
  pointer-events: none !important;
}

@media (max-width: 575.98px) {
  .skill-card-media-box {
    max-height: 420px !important;
  }
  .skill-card-info {
    padding: 0.9rem 0.95rem 1rem !important;
  }
  .skill-card-actions {
    flex-wrap: wrap !important;
    gap: 0.5rem !important;
    padding-top: 0.7rem !important;
    margin-top: 0.65rem !important;
  }
}

@media (max-width: 440px) {
  .skill-card-actions .btn-skill-collection {
    flex: 1 1 100% !important;
    width: 100% !important;
    justify-content: center !important;
    height: 36px !important;
  }
  .skill-card-actions .skill-card-right-group {
    flex: 1 1 100% !important;
    width: 100% !important;
    display: flex !important;
    gap: 0.5rem !important;
  }
  .skill-card-actions .btn-skill-share {
    width: 38px !important;
    height: 38px !important;
    flex-shrink: 0 !important;
  }
  .skill-card-actions .btn-skill-download,
  .skill-card-actions .btn-skill-unlock {
    flex: 1 1 auto !important;
    justify-content: center !important;
    height: 38px !important;
  }
}
</style>
