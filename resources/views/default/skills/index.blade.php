@extends('layouts.app')

@php
  $siteTitle = config('settings.title') ?: config('app.name', 'Imagine Buddy');
  $pageTitle = $pageSettings->page_title ?: 'Your full creative agency. <span class="imaginebuddy-headline-highlight">IN ONE PACK!</span>';
@endphp

@section('title'){{ !empty($pageSettings->seo_title) ? $pageSettings->seo_title . ' - ' : 'AI Skills Library - Commercial Art-Direction & Video Blueprints - ' }}@endsection
@if (!empty($pageSettings->meta_description))
@section('description_custom'){{ $pageSettings->meta_description . ' - ' }}@endsection
@endif
@if (!empty($pageSettings->meta_keywords))
@section('keywords_custom'){{ $pageSettings->meta_keywords . ',' }}@endsection
@endif

@section('css')
<style type="text/css">
/* ==========================================================================
   IMAGINEBUDDY-INSPIRED AI SKILLS LIBRARY DESIGN SYSTEM
   ========================================================================== */

:root {
  --imaginebuddy-brand: var(--color-default, #00d690);
  --imaginebuddy-lime: var(--imaginebuddy-brand);
  --imaginebuddy-lime-glow: rgba(0, 214, 144, 0.4);
  --imaginebuddy-lime-subtle: rgba(0, 214, 144, 0.12);
  --imaginebuddy-lime-text: #022918;
  --imaginebuddy-dark-canvas: #080b12;
  --imaginebuddy-dark-surface: #0e1422;
  --imaginebuddy-dark-card: rgba(17, 24, 39, 0.85);
  --imaginebuddy-dark-card-border: rgba(255, 255, 255, 0.1);
  --imaginebuddy-text-muted: #94a3b8;
  --imaginebuddy-text-light: #f8fafc;
  --imaginebuddy-subheading-color: #94a3b8;
}

/* Page Canvas Base */
.imaginebuddy-skills-page {
  background-color: var(--imaginebuddy-dark-canvas);
  color: var(--imaginebuddy-text-light);
  font-family: inherit;
  overflow-x: hidden;
}

html[data-bs-theme="light"],
[data-bs-theme="light"],
html[data-bs-theme="light"] .imaginebuddy-skills-page,
[data-bs-theme="light"] .imaginebuddy-skills-page {
  --imaginebuddy-dark-canvas: #f8fafc;
  --imaginebuddy-dark-surface: #ffffff;
  --imaginebuddy-dark-card: #ffffff;
  --imaginebuddy-dark-card-border: #e2e8f0;
  --imaginebuddy-text-muted: #64748b;
  --imaginebuddy-text-light: #0f172a;
  --imaginebuddy-subheading-color: #475569;
}

html[data-bs-theme="light"] .imaginebuddy-skills-page,
[data-bs-theme="light"] .imaginebuddy-skills-page {
  background-color: #f8fafc !important;
  color: #0f172a !important;
}

/* Consistent Section Canvas & Surface Classes */
.imaginebuddy-canvas-section {
  background-color: var(--imaginebuddy-dark-canvas) !important;
  transition: background-color 0.2s ease;
}
.imaginebuddy-surface-section {
  background-color: var(--imaginebuddy-dark-surface) !important;
  transition: background-color 0.2s ease;
}

html[data-bs-theme="light"] .imaginebuddy-canvas-section,
[data-bs-theme="light"] .imaginebuddy-canvas-section {
  background-color: #f8fafc !important;
}

html[data-bs-theme="light"] .imaginebuddy-surface-section,
[data-bs-theme="light"] .imaginebuddy-surface-section {
  background-color: #ffffff !important;
}

/* Typography Helpers (Dark & Light Adaptive) */
.imaginebuddy-heading {
  color: var(--imaginebuddy-text-light) !important;
}
html[data-bs-theme="light"] .imaginebuddy-heading,
[data-bs-theme="light"] .imaginebuddy-heading {
  color: #0f172a !important;
}

.imaginebuddy-subheading {
  color: var(--imaginebuddy-subheading-color) !important;
}
html[data-bs-theme="light"] .imaginebuddy-subheading,
[data-bs-theme="light"] .imaginebuddy-subheading {
  color: #475569 !important;
}

.imaginebuddy-body-text {
  color: var(--imaginebuddy-text-light);
  opacity: 0.92;
}
html[data-bs-theme="light"] .imaginebuddy-body-text,
[data-bs-theme="light"] .imaginebuddy-body-text {
  color: #334155 !important;
  opacity: 1 !important;
}

/* Highlight Text Utilities */
.imaginebuddy-lime {
  color: var(--imaginebuddy-brand) !important;
}
[data-bs-theme="light"] .imaginebuddy-lime {
  color: #00b377 !important;
}

.imaginebuddy-section-tag {
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--imaginebuddy-brand);
  display: inline-block;
  margin-bottom: 0.75rem;
}
[data-bs-theme="light"] .imaginebuddy-section-tag {
  color: #00b377;
}

.imaginebuddy-title-gradient {
  background: linear-gradient(135deg, #059669 0%, #10b981 50%, #00d690 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline;
  font-weight: 900;
}
[data-bs-theme="light"] .imaginebuddy-title-gradient {
  background: linear-gradient(135deg, #047857 0%, #059669 45%, #10b981 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.imaginebuddy-headline-highlight {
  background: linear-gradient(135deg, #059669 0%, #10b981 100%);
  color: #ffffff !important;
  padding: 0.15em 0.5em;
  border-radius: 0.5rem;
  display: inline-block;
  font-weight: 900;
  box-shadow: 0 4px 20px rgba(16, 185, 129, 0.35);
}

/* Hero Stage & Curtain Aura */
.imaginebuddy-hero-section {
  position: relative;
  padding-top: 7.75rem; /* 124px to clear the fixed-top navbar with elegant breathing room */
  padding-bottom: 6rem;
  background: radial-gradient(circle at 50% -10%, rgba(0, 214, 144, 0.18) 0%, rgba(14, 20, 34, 0) 70%),
              radial-gradient(ellipse at 50% 20%, rgba(0, 214, 144, 0.08) 0%, transparent 60%);
}
[data-bs-theme="light"] .imaginebuddy-hero-section {
  background: radial-gradient(circle at 50% -10%, rgba(16, 185, 129, 0.16) 0%, rgba(248, 250, 252, 0) 70%),
              radial-gradient(ellipse at 50% 25%, rgba(16, 185, 129, 0.08) 0%, transparent 60%);
}

@media (max-width: 991.98px) {
  .imaginebuddy-hero-section {
    padding-top: 6.75rem; /* ~108px for tablet view */
  }
}

@media (max-width: 767.98px) {
  .imaginebuddy-hero-section {
    padding-top: 6rem; /* ~96px for mobile view */
    padding-bottom: 3.5rem;
  }
}

.imaginebuddy-hero-rating {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.4rem 1.1rem;
  border-radius: 100px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(10px);
  font-size: 0.85rem;
  font-weight: 600;
  margin-bottom: 1.5rem;
  color: var(--imaginebuddy-text-light);
}
[data-bs-theme="light"] .imaginebuddy-hero-rating {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
  color: #0f172a;
}

/* Primary CTA Button */
.btn-imaginebuddy-primary {
  background: #059669 !important;
  background: linear-gradient(135deg, #059669 0%, #00b377 100%) !important;
  color: #ffffff !important;
  font-weight: 800;
  border: none !important;
  border-radius: 100px;
  padding: 0.85rem 2.2rem;
  font-size: 1.05rem;
  line-height: 1.3;
  transition: all 0.25s ease;
  box-shadow: 0 6px 22px rgba(5, 150, 105, 0.35);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none !important;
}
.btn-imaginebuddy-primary:hover {
  background: #047857 !important;
  background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
  color: #ffffff !important;
  transform: translateY(-2px);
  box-shadow: 0 10px 28px rgba(5, 150, 105, 0.45);
}

.btn-imaginebuddy-outline {
  background: rgba(255, 255, 255, 0.06);
  color: var(--imaginebuddy-text-light) !important;
  font-weight: 700;
  border: 1.5px solid rgba(255, 255, 255, 0.24);
  border-radius: 100px;
  padding: 0.85rem 2rem;
  font-size: 1.05rem;
  line-height: 1.3;
  transition: all 0.25s ease;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none !important;
}
[data-bs-theme="light"] .btn-imaginebuddy-outline {
  background: #ffffff !important;
  border-color: #cbd5e1 !important;
  color: #0f172a !important;
  box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
}
.btn-imaginebuddy-outline:hover {
  border-color: #059669 !important;
  color: #059669 !important;
  background: rgba(5, 150, 105, 0.06) !important;
}
.btn-imaginebuddy-primary:focus-visible,
.btn-imaginebuddy-outline:focus-visible {
  outline: 3px solid rgba(16, 185, 129, 0.45) !important;
  outline-offset: 2px !important;
}

/* Hero Model Compatibility Badges */
.imaginebuddy-model-badge {
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.14);
  color: #f1f5f9;
  font-size: 0.82rem;
  font-weight: 600;
  padding: 0.4rem 0.85rem;
  display: inline-flex;
  align-items: center;
}
[data-bs-theme="light"] .imaginebuddy-model-badge {
  background: #ffffff !important;
  border-color: #e2e8f0 !important;
  color: #1e293b !important;
}

/* 3D Hero Mockup Fan & Folder (9-Card Curved Fan Reference Layout) */
.imaginebuddy-mockup-fan {
  position: relative;
  max-width: 1100px;
  margin: 3.5rem auto 0;
  perspective: 1200px;
}

.imaginebuddy-fan-cards {
  display: flex;
  justify-content: center;
  align-items: flex-end;
  margin-bottom: 0;
  z-index: 1;
  position: relative;
  padding: 1rem 0 1.5rem;
}

.imaginebuddy-fan-card {
  width: 123px;
  height: 164px;
  aspect-ratio: 3 / 4;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.45);
  border: 1.5px solid rgba(255, 255, 255, 0.2);
  transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.28s ease, z-index 0.28s ease;
  flex-shrink: 0;
  margin: 0 -8px;
  background-color: #0b0f17;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fanCardEmerge 0.85s cubic-bezier(0.2, 1.25, 0.4, 1) both;
}

[data-bs-theme="light"] .imaginebuddy-fan-card {
  background-color: #0f172a;
  box-shadow: 0 16px 32px rgba(0, 0, 0, 0.12);
  border-color: rgba(0, 0, 0, 0.08);
}

.imaginebuddy-fan-card img {
  width: 100%;
  height: 100%;
  object-fit: cover; /* Exact 3:4 ratio - completely eliminates top/bottom letterbox bars */
  display: block;
}

/* Precise Symmetrical Arched Angles, Elevation & Staggered Emergence from Center */
.imaginebuddy-fan-card:nth-child(1) { --fan-rotate: -22deg; --fan-y: 44px; z-index: 1; animation-delay: 0.65s; }
.imaginebuddy-fan-card:nth-child(2) { --fan-rotate: -16deg; --fan-y: 28px; z-index: 2; animation-delay: 0.52s; }
.imaginebuddy-fan-card:nth-child(3) { --fan-rotate: -10deg; --fan-y: 14px; z-index: 3; animation-delay: 0.40s; }
.imaginebuddy-fan-card:nth-child(4) { --fan-rotate: -5deg;  --fan-y: 4px;  z-index: 4; animation-delay: 0.28s; }
.imaginebuddy-fan-card:nth-child(5) { 
  --fan-rotate: 0deg;   
  --fan-y: -8px; 
  z-index: 5; 
  width: 132px; 
  height: 176px; 
  aspect-ratio: 3 / 4; 
  border-color: rgba(255, 255, 255, 0.35); 
  animation-delay: 0.15s; 
}
.imaginebuddy-fan-card:nth-child(6) { --fan-rotate: 5deg;   --fan-y: 4px;  z-index: 4; animation-delay: 0.28s; }
.imaginebuddy-fan-card:nth-child(7) { --fan-rotate: 10deg;  --fan-y: 14px; z-index: 3; animation-delay: 0.40s; }
.imaginebuddy-fan-card:nth-child(8) { --fan-rotate: 16deg;  --fan-y: 28px; z-index: 2; animation-delay: 0.52s; }
.imaginebuddy-fan-card:nth-child(9) { --fan-rotate: 22deg;  --fan-y: 44px; z-index: 1; animation-delay: 0.65s; }

/* Emergence Animation: Comes Out of Folder and Fans into Arc */
@keyframes fanCardEmerge {
  0% {
    opacity: 0;
    transform: translateY(140px) scale(0.3) rotate(0deg);
  }
  35% {
    opacity: 0.85;
  }
  100% {
    opacity: 1;
    transform: rotate(var(--fan-rotate)) translateY(var(--fan-y)) scale(1);
  }
}

/* Interactive Hover Elevation */
.imaginebuddy-fan-card:hover {
  transform: rotate(var(--fan-rotate)) translateY(calc(var(--fan-y) - 18px)) scale(1.08) !important;
  z-index: 25 !important;
  box-shadow: 0 24px 48px rgba(0, 214, 144, 0.45);
  border-color: var(--imaginebuddy-brand) !important;
}

/* Tablet adjustments */
@media (max-width: 991.98px) and (min-width: 768px) {
  .imaginebuddy-mockup-fan {
    max-width: 760px;
  }
  .imaginebuddy-fan-card {
    width: 90px;
    height: 120px;
    aspect-ratio: 3 / 4;
    margin: 0 -6px;
    border-radius: 12px;
  }
  .imaginebuddy-fan-card:nth-child(1) { --fan-rotate: -20deg; --fan-y: 32px; }
  .imaginebuddy-fan-card:nth-child(2) { --fan-rotate: -14deg; --fan-y: 20px; }
  .imaginebuddy-fan-card:nth-child(3) { --fan-rotate: -9deg;  --fan-y: 10px; }
  .imaginebuddy-fan-card:nth-child(4) { --fan-rotate: -4deg;  --fan-y: 2px; }
  .imaginebuddy-fan-card:nth-child(5) { --fan-rotate: 0deg;   --fan-y: -4px; width: 96px; height: 128px; aspect-ratio: 3 / 4; }
  .imaginebuddy-fan-card:nth-child(6) { --fan-rotate: 4deg;   --fan-y: 2px; }
  .imaginebuddy-fan-card:nth-child(7) { --fan-rotate: 9deg;   --fan-y: 10px; }
  .imaginebuddy-fan-card:nth-child(8) { --fan-rotate: 14deg;  --fan-y: 20px; }
  .imaginebuddy-fan-card:nth-child(9) { --fan-rotate: 20deg;  --fan-y: 32px; }
}

/* Mobile adjustments */
@media (max-width: 767.98px) {
  .imaginebuddy-fan-cards {
    justify-content: flex-start;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    padding: 1rem 1rem 1.5rem;
    gap: 10px;
    margin-bottom: 0;
  }
  .imaginebuddy-fan-card {
    width: 102px;
    height: 136px;
    aspect-ratio: 3 / 4;
    margin: 0 !important;
    scroll-snap-align: center;
    border-radius: 12px;
    animation: fanCardMobileEmerge 0.65s cubic-bezier(0.16, 1, 0.3, 1) both;
  }
  .imaginebuddy-fan-card:nth-child(1) { animation-delay: 0.1s; }
  .imaginebuddy-fan-card:nth-child(2) { animation-delay: 0.16s; }
  .imaginebuddy-fan-card:nth-child(3) { animation-delay: 0.22s; }
  .imaginebuddy-fan-card:nth-child(4) { animation-delay: 0.28s; }
  .imaginebuddy-fan-card:nth-child(5) { animation-delay: 0.34s; width: 102px; height: 136px; }
  .imaginebuddy-fan-card:nth-child(6) { animation-delay: 0.40s; }
  .imaginebuddy-fan-card:nth-child(7) { animation-delay: 0.46s; }
  .imaginebuddy-fan-card:nth-child(8) { animation-delay: 0.52s; }
  .imaginebuddy-fan-card:nth-child(9) { animation-delay: 0.58s; }

  @keyframes fanCardMobileEmerge {
    0% {
      opacity: 0;
      transform: translateY(45px) scale(0.85);
    }
    100% {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  .imaginebuddy-fan-card:hover {
    transform: translateY(-5px) !important;
  }
}

/* Authentic Two-Tier Folder Mockup (Reference Matching in ImagineBuddy Theme) */
.imaginebuddy-folder-wrapper {
  position: relative;
  z-index: 3;
  width: 380px;
  max-width: 92%;
  margin: 2.75rem auto 0;
  filter: drop-shadow(0 25px 50px rgba(0, 0, 0, 0.45));
}

.imaginebuddy-folder-back {
  position: relative;
  width: 100%;
  height: 58px;
  margin-bottom: -22px;
  z-index: 1;
}

.imaginebuddy-folder-back svg {
  width: 100%;
  height: 100%;
  display: block;
}

.imaginebuddy-folder-back-fill {
  fill: #064e3b;
  transition: fill 0.25s ease;
}

[data-bs-theme="light"] .imaginebuddy-folder-back-fill {
  fill: #064e3b;
}

.imaginebuddy-folder-front {
  position: relative;
  z-index: 2;
  background: linear-gradient(145deg, #0b1120 0%, #111827 50%, #064e3b 100%);
  color: #ffffff;
  border-radius: 26px;
  border: 1px solid rgba(255, 255, 255, 0.15);
  padding: 1.85rem 1.6rem 2.4rem;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35), 
              0 0 40px rgba(0, 214, 144, 0.25),
              inset 0 1px 0 rgba(255, 255, 255, 0.25);
  text-align: center;
}

[data-bs-theme="light"] .imaginebuddy-folder-front {
  background: linear-gradient(145deg, #0b1120 0%, #111827 50%, #064e3b 100%);
  color: #ffffff;
  border: 1px solid rgba(255, 255, 255, 0.15);
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25), 
              0 0 35px rgba(0, 214, 144, 0.2),
              inset 0 1px 0 rgba(255, 255, 255, 0.25);
}

.imaginebuddy-folder-badge {
  width: 52px;
  height: 52px;
  border-radius: 16px;
  background: linear-gradient(135deg, #059669 0%, #10b981 100%);
  margin: 0 auto 1.1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.4);
}

.imaginebuddy-folder-badge img {
  width: 30px;
  height: 30px;
  object-fit: contain;
}

.imaginebuddy-folder-title {
  font-size: 1.5rem;
  font-weight: 800;
  color: #ffffff !important;
  letter-spacing: -0.4px;
  line-height: 1.2;
  margin: 0 0 0.45rem 0;
}

.imaginebuddy-folder-subtitle {
  font-size: 0.95rem;
  font-weight: 600;
  color: #34d399 !important;
  opacity: 0.95;
  margin: 0;
  letter-spacing: -0.1px;
}

.imaginebuddy-folder-rating {
  margin-top: 2rem;
}

@media (max-width: 991.98px) and (min-width: 768px) {
  .imaginebuddy-folder-wrapper {
    margin: 2rem auto 0;
  }
}

@media (max-width: 576px) {
  .imaginebuddy-folder-wrapper {
    width: 320px;
    margin: 1.5rem auto 0;
  }
  .imaginebuddy-folder-front {
    padding: 1.5rem 1.2rem 1.8rem;
    border-radius: 22px;
  }
  .imaginebuddy-folder-title {
    font-size: 1.3rem;
  }
}

/* Category Filter Pills */
.imaginebuddy-tab-pill {
  padding: 0.6rem 1.6rem;
  border-radius: 100px;
  font-weight: 700;
  font-size: 0.95rem;
  border: 1px solid rgba(255, 255, 255, 0.12);
  background: rgba(255, 255, 255, 0.04);
  color: var(--imaginebuddy-text-muted);
  cursor: pointer;
  transition: all 0.2s ease;
  text-decoration: none !important;
}
[data-bs-theme="light"] .imaginebuddy-tab-pill {
  background: #ffffff;
  border-color: #e2e8f0;
  color: #64748b;
}
.imaginebuddy-tab-pill.active,
.imaginebuddy-tab-pill:hover {
  background: var(--imaginebuddy-brand) !important;
  color: #ffffff !important;
  border-color: var(--imaginebuddy-brand) !important;
}

/* Skill Categories Modern Dropdown Filter */
.skill-filter-toolbar .form-select.imaginebuddy-input,
.skill-filter-toolbar .skill-cat-trigger {
  height: 42px;
  padding: 0.5rem 0.95rem;
  font-size: 0.875rem;
  font-weight: 500;
  border-radius: 12px;
  line-height: 1.4;
}
.skill-filter-toolbar .form-select.imaginebuddy-input {
  padding-right: 2.25rem;
}
.skill-filter-toolbar .input-group .imaginebuddy-input,
.skill-filter-toolbar .input-group-text {
  height: 42px;
}
.skill-cat-dropdown {
  position: relative;
  display: inline-block;
  width: 100%;
}
.skill-cat-trigger {
  width: 100%;
  min-width: 160px;
  display: inline-flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.65rem;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.12);
  color: var(--imaginebuddy-text-light);
  cursor: pointer;
  text-align: left;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}
[data-bs-theme="light"] .skill-cat-trigger {
  background: #ffffff;
  border-color: #cbd5e1;
  color: #0f172a;
}
.skill-cat-trigger:hover {
  border-color: rgba(0, 214, 144, 0.55);
}
[data-bs-theme="light"] .skill-cat-trigger:hover {
  border-color: #94a3b8;
  background: #f8fafc;
}
.skill-cat-trigger:focus-visible,
.skill-cat-dropdown.is-open .skill-cat-trigger {
  outline: none;
  border-color: var(--imaginebuddy-brand) !important;
  box-shadow: 0 0 0 3px var(--imaginebuddy-lime-glow) !important;
}
.skill-cat-trigger.has-selection {
  border-color: rgba(0, 214, 144, 0.6);
}
.skill-cat-trigger-left {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  min-width: 0;
  overflow: hidden;
}
.skill-cat-trigger-icon {
  color: var(--imaginebuddy-brand);
  font-size: 0.9rem;
  flex-shrink: 0;
}
.skill-cat-trigger-label {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.skill-cat-chevron {
  font-size: 0.75rem;
  color: var(--imaginebuddy-text-muted);
  transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  flex-shrink: 0;
}
.skill-cat-dropdown.is-open .skill-cat-chevron {
  transform: rotate(180deg);
  color: var(--imaginebuddy-brand);
}
.skill-cat-menu {
  position: absolute;
  top: calc(100% + 6px);
  left: 0;
  min-width: 100%;
  width: max-content;
  max-width: min(300px, 88vw);
  max-height: 310px;
  overflow-y: auto;
  padding: 6px;
  border-radius: 14px;
  background: #0e1422;
  border: 1px solid rgba(255, 255, 255, 0.14);
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
  z-index: 1055;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-6px);
  transition: opacity 0.18s ease, transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.18s ease;
}
.skill-cat-menu-end {
  left: auto;
  right: 0;
}
[data-bs-theme="light"] .skill-cat-menu {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12), 0 4px 12px rgba(15, 23, 42, 0.06);
}
.skill-cat-dropdown.is-open .skill-cat-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}
.skill-cat-option {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
  padding: 0.52rem 0.75rem;
  border: none;
  border-radius: 9px;
  background: transparent;
  color: var(--imaginebuddy-text-light);
  font-size: 0.86rem;
  font-weight: 500;
  text-align: left;
  cursor: pointer;
  transition: background-color 0.14s ease, color 0.14s ease;
}
[data-bs-theme="light"] .skill-cat-option {
  color: #1e293b;
}
.skill-cat-option:hover,
.skill-cat-option:focus-visible {
  outline: none;
  background: rgba(255, 255, 255, 0.07);
}
[data-bs-theme="light"] .skill-cat-option:hover,
[data-bs-theme="light"] .skill-cat-option:focus-visible {
  background: #f1f5f9;
}
.skill-cat-option.is-selected {
  background: rgba(0, 214, 144, 0.14);
  color: var(--imaginebuddy-brand);
  font-weight: 600;
}
[data-bs-theme="light"] .skill-cat-option.is-selected {
  background: rgba(0, 214, 144, 0.12);
  color: #059669;
}
.skill-cat-check {
  font-size: 0.95rem;
  opacity: 0;
  flex-shrink: 0;
}
.skill-cat-option.is-selected .skill-cat-check {
  opacity: 1;
}
.skill-cat-divider {
  height: 1px;
  margin: 4px 6px;
  background: rgba(255, 255, 255, 0.08);
}
[data-bs-theme="light"] .skill-cat-divider {
  background: #e2e8f0;
}
.skill-filter-reset-btn {
  height: 42px;
  padding: 0 0.95rem;
  border-radius: 12px;
  font-size: 0.875rem;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.45rem;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.12);
  color: var(--imaginebuddy-text-muted);
  cursor: pointer;
  white-space: nowrap;
  transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease, opacity 0.2s ease, box-shadow 0.2s ease;
}
[data-bs-theme="light"] .skill-filter-reset-btn {
  background: #ffffff;
  border-color: #cbd5e1;
  color: #475569;
}
.skill-filter-reset-btn:hover:not(:disabled) {
  border-color: var(--imaginebuddy-brand);
  color: var(--imaginebuddy-brand);
  background: rgba(0, 214, 144, 0.08);
}
.skill-filter-reset-btn:focus-visible {
  outline: none;
  border-color: var(--imaginebuddy-brand);
  box-shadow: 0 0 0 3px var(--imaginebuddy-lime-glow);
}
.skill-filter-reset-btn:disabled {
  opacity: 0.48;
  cursor: not-allowed;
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

/* ==========================================================================
   SKILL CARD - REFERENCE IMAGE MATCHING DESIGN (Mode: Card)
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
html[data-bs-theme="dark"] .skill-card-wrapper:hover {
  border-color: rgba(0, 214, 144, 0.4);
  box-shadow: 0 12px 26px -4px rgba(0, 0, 0, 0.55);
}

/* Media Slider Container inside card - Dynamic Natural Aspect Ratio */
.skill-card-media-box {
  border-radius: 18px;
  overflow: hidden;
  position: relative;
  background-color: #0b0f17;
  width: 100%;
  transition: aspect-ratio 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.skill-card-media-box .prompt-carousel-track,
.skill-card-media-box .prompt-carousel-slide {
  height: 100%;
  width: 100%;
}

.skill-card-media-box .prompt-carousel-slide a {
  height: 100%;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #0b0f17;
}

.skill-card-media-box img.skill-gallery-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

/* Badges */
.skill-badge-free {
  background-color: #00b377 !important;
  color: #ffffff !important;
  font-weight: 800;
  font-size: 0.72rem;
  padding: 0.32rem 0.75rem;
  border-radius: 100px;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  line-height: 1.2;
  box-shadow: 0 2px 6px rgba(0, 179, 119, 0.35);
}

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

/* Heart / Favorite Circle Badge */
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
  color: #f43f5e;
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
  color: var(--imaginebuddy-brand);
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

/* The Showcase Stage Card */
.imaginebuddy-showcase-box {
  background: var(--imaginebuddy-dark-card);
  border: 1px solid var(--imaginebuddy-dark-card-border);
  border-radius: 24px;
  overflow: hidden;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(16px);
}
[data-bs-theme="light"] .imaginebuddy-showcase-box {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
}

.imaginebuddy-showcase-grid-card {
  border-radius: 16px;
  overflow: hidden;
  background: #0b0f17;
  position: relative;
  border: 1px solid rgba(255, 255, 255, 0.08);
  aspect-ratio: 4/5;
  transition: transform 0.3s ease;
}
[data-bs-theme="light"] .imaginebuddy-showcase-grid-card {
  border-color: #e2e8f0;
}
.imaginebuddy-showcase-grid-card:hover {
  transform: translateY(-4px);
  border-color: var(--imaginebuddy-brand);
}
.imaginebuddy-showcase-grid-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Workflow Step Cards */
.imaginebuddy-step-card {
  background: var(--imaginebuddy-dark-card);
  border: 1px solid var(--imaginebuddy-dark-card-border);
  border-radius: 20px;
  padding: 1.5rem;
  height: 100%;
  transition: all 0.25s ease;
  position: relative;
}
[data-bs-theme="light"] .imaginebuddy-step-card {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
}
.imaginebuddy-step-card:hover {
  border-color: var(--imaginebuddy-brand);
  transform: translateY(-4px);
}
.imaginebuddy-step-num {
  font-size: 0.8rem;
  font-weight: 800;
  padding: 0.25rem 0.65rem;
  background: var(--imaginebuddy-brand);
  color: #ffffff;
  border-radius: 6px;
  display: inline-block;
  margin-bottom: 1rem;
}
.imaginebuddy-step-mockup {
  background: #080b12;
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  padding: 1rem;
  font-family: monospace;
  font-size: 0.78rem;
  color: #94a3b8;
  min-height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
}
[data-bs-theme="light"] .imaginebuddy-step-mockup {
  background: #f1f5f9;
  border-color: #e2e8f0;
  color: #1e293b;
}

/* Comparison & Anatomy Boxes */
.imaginebuddy-anatomy-box {
  background: linear-gradient(145deg, rgba(14, 20, 34, 0.95), rgba(18, 26, 45, 0.85));
  border: 1px solid rgba(0, 214, 144, 0.3);
  border-radius: 24px;
  padding: 2.2rem;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
}
[data-bs-theme="light"] .imaginebuddy-anatomy-box {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.04);
}
.imaginebuddy-anatomy-item {
  background: rgba(0, 0, 0, 0.35);
  border: 1px solid rgba(255, 255, 255, 0.08);
}
[data-bs-theme="light"] .imaginebuddy-anatomy-item {
  background: #f8fafc;
  border-color: #e2e8f0;
}

.imaginebuddy-contrast-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 8px;
}
.imaginebuddy-contrast-table tr td {
  padding: 0.9rem 1.2rem;
  background: rgba(255, 255, 255, 0.03);
  border-top: 1px solid rgba(255, 255, 255, 0.06);
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
[data-bs-theme="light"] .imaginebuddy-contrast-table tr td {
  background: #f8fafc;
  border-color: #e2e8f0;
}
.imaginebuddy-contrast-table tr td:first-child {
  border-radius: 12px 0 0 12px;
  border-left: 1px solid rgba(255, 255, 255, 0.06);
}
[data-bs-theme="light"] .imaginebuddy-contrast-table tr td:first-child {
  border-left-color: #e2e8f0;
}
.imaginebuddy-contrast-table tr td:last-child {
  border-radius: 0 12px 12px 0;
  border-right: 1px solid rgba(255, 255, 255, 0.06);
}
[data-bs-theme="light"] .imaginebuddy-contrast-table tr td:last-child {
  border-right-color: #e2e8f0;
}

.imaginebuddy-quote-banner {
  background: rgba(0, 0, 0, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.1);
}
[data-bs-theme="light"] .imaginebuddy-quote-banner {
  background: #f1f5f9;
  border-color: #e2e8f0;
}
.imaginebuddy-quote-text {
  color: rgba(255, 255, 255, 0.7);
}
[data-bs-theme="light"] .imaginebuddy-quote-text {
  color: #334155;
}

/* Audience Tags */
.imaginebuddy-audience-chip {
  padding: 0.65rem 1.4rem;
  border-radius: 100px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: var(--imaginebuddy-text-light);
  font-weight: 600;
  font-size: 0.92rem;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}
[data-bs-theme="light"] .imaginebuddy-audience-chip {
  background: #ffffff;
  border-color: #e2e8f0;
  color: #0f172a;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
}

/* Testimonials Card */
.imaginebuddy-review-card {
  background: var(--imaginebuddy-dark-card);
  border: 1px solid var(--imaginebuddy-dark-card-border);
  border-radius: 20px;
  padding: 2rem;
  height: 100%;
  display: flex;
  flex-direction: column;
  transition: transform 0.25s ease, border-color 0.25s ease;
}
[data-bs-theme="light"] .imaginebuddy-review-card {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.04);
}
.imaginebuddy-review-card:hover {
  transform: translateY(-4px);
  border-color: rgba(0, 214, 144, 0.45);
}
.imaginebuddy-review-text {
  color: #cbd5e1;
  line-height: 1.7;
}
[data-bs-theme="light"] .imaginebuddy-review-text {
  color: #334155;
}

/* Premium Verified Trust Badges */
.imaginebuddy-verified-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.28rem 0.8rem;
  font-size: 0.75rem;
  font-weight: 700;
  letter-spacing: 0.3px;
  border-radius: 100px;
  background: linear-gradient(135deg, rgba(0, 214, 144, 0.18) 0%, rgba(0, 214, 144, 0.06) 100%);
  color: #00f0a0 !important;
  border: 1px solid rgba(0, 214, 144, 0.35);
  box-shadow: 0 2px 8px rgba(0, 214, 144, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  transition: all 0.25s ease;
  line-height: 1;
  vertical-align: middle;
}
.imaginebuddy-verified-badge i {
  font-size: 0.85rem;
  color: #00d690;
}
.imaginebuddy-verified-badge:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 14px rgba(0, 214, 144, 0.3);
  border-color: rgba(0, 214, 144, 0.6);
}

html[data-bs-theme="light"] .imaginebuddy-verified-badge,
[data-bs-theme="light"] .imaginebuddy-verified-badge {
  background: linear-gradient(135deg, rgba(0, 214, 144, 0.14) 0%, rgba(16, 185, 129, 0.06) 100%) !important;
  color: #047857 !important;
  border: 1px solid rgba(0, 180, 120, 0.32) !important;
  box-shadow: 0 2px 8px rgba(0, 214, 144, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.8) !important;
}
html[data-bs-theme="light"] .imaginebuddy-verified-badge i,
[data-bs-theme="light"] .imaginebuddy-verified-badge i {
  color: #00a368 !important;
}

/* Pricing Card Box */
.imaginebuddy-pricing-card {
  background: #ffffff;
  color: #0f172a;
  border-radius: 24px;
  padding: 2.5rem;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
  border: 1px solid #e2e8f0;
}

/* Community Feedback Form Box */
.imaginebuddy-form-box {
  background: var(--imaginebuddy-dark-card);
  border: 1px solid var(--imaginebuddy-dark-card-border);
  border-radius: 24px;
  padding: 2.5rem;
  backdrop-filter: blur(16px);
}
[data-bs-theme="light"] .imaginebuddy-form-box {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
}
.imaginebuddy-input {
  background: rgba(255, 255, 255, 0.04) !important;
  border: 1px solid rgba(255, 255, 255, 0.12) !important;
  color: var(--imaginebuddy-text-light) !important;
  border-radius: 12px;
  padding: 0.8rem 1.1rem;
}
[data-bs-theme="light"] .imaginebuddy-input {
  background: #ffffff !important;
  border-color: #cbd5e1 !important;
  color: #0f172a !important;
}
.imaginebuddy-input:focus {
  border-color: var(--imaginebuddy-brand) !important;
  box-shadow: 0 0 0 3px var(--imaginebuddy-lime-glow) !important;
}

/* FAQ Accordion */
.imaginebuddy-faq-item {
  background: var(--imaginebuddy-dark-card);
  border: 1px solid var(--imaginebuddy-dark-card-border);
  border-radius: 16px !important;
  overflow: hidden;
  margin-bottom: 0.85rem;
}
[data-bs-theme="light"] .imaginebuddy-faq-item {
  background: #ffffff;
  border-color: #e2e8f0;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
}
.imaginebuddy-faq-btn {
  background: transparent !important;
  color: var(--imaginebuddy-text-light) !important;
  font-weight: 700;
  font-size: 1.05rem;
  padding: 1.25rem 1.5rem;
  box-shadow: none !important;
}
[data-bs-theme="light"] .imaginebuddy-faq-btn {
  color: #0f172a !important;
}
.imaginebuddy-faq-btn:not(.collapsed) {
  color: var(--imaginebuddy-brand) !important;
}
[data-bs-theme="light"] .imaginebuddy-faq-btn:not(.collapsed) {
  color: #00b377 !important;
}

/* Bottom Closing Banner */
.imaginebuddy-bottom-banner {
  padding: 6rem 1rem;
  background: radial-gradient(circle at 50% 50%, rgba(0, 214, 144, 0.12) 0%, transparent 70%);
  text-align: center;
}
[data-bs-theme="light"] .imaginebuddy-bottom-banner {
  background: radial-gradient(circle at 50% 50%, rgba(0, 214, 144, 0.1) 0%, #f8fafc 70%);
}

/* Comprehensive Mobile & Small Screen Optimizations */
@media (max-width: 767.98px) {
  .imaginebuddy-hero-section {
    padding-top: 5.25rem;
    padding-bottom: 2.5rem;
  }
  .imaginebuddy-hero-rating {
    flex-wrap: wrap;
    justify-content: center;
    text-align: center;
    padding: 0.4rem 0.85rem;
    margin-bottom: 1rem;
    gap: 0.35rem 0.5rem;
    max-width: 100%;
  }
  .imaginebuddy-hero-section h1.display-3 {
    font-size: clamp(1.8rem, 7.2vw, 2.35rem) !important;
    letter-spacing: -0.75px !important;
    line-height: 1.18 !important;
  }
  .imaginebuddy-hero-section p.lead {
    font-size: 0.96rem !important;
    line-height: 1.55 !important;
    margin-bottom: 1.15rem !important;
  }
  .imaginebuddy-model-badge {
    font-size: 0.74rem !important;
    padding: 0.32rem 0.7rem !important;
  }
  .imaginebuddy-mockup-fan {
    margin: 1.75rem auto 0;
  }
  .imaginebuddy-fan-cards {
    padding: 0.5rem 0.5rem 1rem;
    gap: 8px;
  }
  .imaginebuddy-fan-card,
  .imaginebuddy-fan-card:nth-child(5) {
    width: 90px;
    height: 120px;
    flex-shrink: 0;
  }
  .imaginebuddy-folder-wrapper {
    width: 310px;
    max-width: 94%;
    margin: 1.25rem auto 0;
  }
  .imaginebuddy-folder-back {
    height: 44px;
    margin-bottom: -16px;
  }
  .imaginebuddy-folder-front {
    padding: 1.35rem 1.15rem 1.65rem;
    border-radius: 20px;
  }
  .imaginebuddy-folder-badge {
    width: 44px;
    height: 44px;
    margin-bottom: 0.7rem;
  }
  .imaginebuddy-folder-title {
    font-size: 1.15rem;
  }
  .imaginebuddy-folder-subtitle {
    font-size: 0.82rem;
  }
  .imaginebuddy-folder-rating {
    margin-top: 1.25rem;
    gap: 0.45rem 0.9rem !important;
    font-size: 0.78rem !important;
  }

  /* Scale large display headings & tighten section padding */
  .imaginebuddy-skills-page .display-3 {
    font-size: clamp(1.75rem, 6.8vw, 2.3rem) !important;
    letter-spacing: -0.6px !important;
  }
  .imaginebuddy-skills-page .display-4 {
    font-size: clamp(1.6rem, 6.2vw, 2.1rem) !important;
  }
  .imaginebuddy-skills-page .display-5 {
    font-size: clamp(1.45rem, 5.5vw, 1.9rem) !important;
  }
  .imaginebuddy-skills-page .display-6 {
    font-size: clamp(1.35rem, 5vw, 1.7rem) !important;
  }
  .imaginebuddy-canvas-section.py-5,
  .imaginebuddy-surface-section.py-5 {
    padding-top: 2.75rem !important;
    padding-bottom: 2.75rem !important;
  }

  /* Tabs & Category Dropdown */
  .imaginebuddy-tab-pill {
    padding: 0.5rem 0.95rem;
    font-size: 0.84rem;
    white-space: nowrap;
  }
  .skill-cat-trigger {
    min-width: 0;
  }
  .skill-cat-menu {
    width: 100%;
    max-width: 100%;
  }

  /* Step Cards, Comparison & Anatomy Boxes */
  .imaginebuddy-step-card {
    padding: 1.2rem;
    border-radius: 16px;
  }
  .imaginebuddy-anatomy-box {
    padding: 1.2rem !important;
    border-radius: 18px;
  }
  .imaginebuddy-contrast-table tr td {
    padding: 0.65rem 0.65rem;
    font-size: 0.78rem !important;
    line-height: 1.4;
    vertical-align: middle;
  }
  .imaginebuddy-audience-chip {
    padding: 0.48rem 0.95rem;
    font-size: 0.82rem;
  }
  .imaginebuddy-review-card,
  .imaginebuddy-pricing-card,
  .imaginebuddy-form-box {
    padding: 1.35rem;
    border-radius: 18px;
  }
  .imaginebuddy-faq-btn {
    padding: 1rem 1.1rem;
    font-size: 0.95rem;
  }
  .imaginebuddy-faq-item .accordion-body {
    padding: 0 1.1rem 1.1rem !important;
    font-size: 0.9rem;
  }
  .imaginebuddy-bottom-banner {
    padding: 3.25rem 1rem;
  }
}

@media (max-width: 575.98px) {
  .imaginebuddy-hero-cta-row .btn-imaginebuddy-primary,
  .imaginebuddy-hero-cta-row .btn-imaginebuddy-outline,
  .imaginebuddy-bottom-cta-row .btn-imaginebuddy-primary,
  .imaginebuddy-bottom-cta-row .btn-imaginebuddy-outline {
    width: 100%;
    max-width: 360px;
    padding: 0.85rem 1.25rem !important;
    font-size: 0.96rem !important;
  }

  /* Mobile skill card readability & image height cap */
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
@endsection

@section('content')
<div class="imaginebuddy-skills-page">

  <!-- =========================================================================
       1. HERO SECTION (Stage Aura, Bold Headline, 3D Card Fan & Glowing Folder)
       ========================================================================= -->
  <section class="imaginebuddy-hero-section text-center">
    <div class="container">
      
      <!-- Social Proof Rating Pill -->
      <div class="imaginebuddy-hero-rating shadow-sm">
        <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 20px; height: 20px; background: rgba(16, 185, 129, 0.15); color: #059669; font-size: 0.75rem;">
          <i class="bi bi-stars"></i>
        </span>
        <span class="fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em; color: #059669;">Problem-Specific AI Workflows</span>
        <span class="text-black-50 d-none d-sm-inline">&bull;</span>
        <span class="text-warning small" style="font-size: 0.75rem;">
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
        </span>
        <span style="font-size: 0.8rem; font-weight: 600;">4.9/5 from 2,000+ Brands</span>
      </div>

      <!-- Main Headline -->
      <h1 class="display-3 fw-bolder mb-3 imaginebuddy-heading" style="letter-spacing: -1.5px; line-height: 1.15; max-width: 960px; margin-left: auto; margin-right: auto;">
        Problem-Specific AI Skills for <br class="d-none d-md-inline">
        <span class="imaginebuddy-title-gradient">Commercial Product Photography</span> &amp; Video Ads
      </h1>

      <p class="lead imaginebuddy-subheading mx-auto mb-4" style="max-width: 800px; font-size: 1.15rem; line-height: 1.6; color: #475569;">
        Download plug-and-play AI studio workflows engineered for Claude, Google Gemini, Flux, Midjourney, and Runway. Unlock all problem-specific Skills under one flat {{ $isIndia ? '₹399/mo' : '$9/mo' }} plan—download only the exact workflow you need, when you need it.
      </p>

      <!-- Supported AI Model Badges -->
      <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-4">
        <span class="badge rounded-pill imaginebuddy-model-badge shadow-sm">
          <i class="bi bi-cpu text-primary me-1"></i> Claude 3.5 Sonnet
        </span>
        <span class="badge rounded-pill imaginebuddy-model-badge shadow-sm">
          <i class="bi bi-stars text-warning me-1"></i> Midjourney v6.1
        </span>
        <span class="badge rounded-pill imaginebuddy-model-badge shadow-sm">
          <i class="bi bi-google text-danger me-1"></i> Google Gemini
        </span>
        <span class="badge rounded-pill imaginebuddy-model-badge shadow-sm">
          <i class="bi bi-lightning-charge text-success me-1"></i> Flux.1 Dev
        </span>
        <span class="badge rounded-pill imaginebuddy-model-badge shadow-sm">
          <i class="bi bi-camera-reels me-1" style="color: #8b5cf6;"></i> Runway Gen-3
        </span>
      </div>

      <!-- CTA Row -->
      <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 gap-sm-3 mb-3 imaginebuddy-hero-cta-row">
        <button type="button"
                id="seeHowItWorksBtn"
                class="btn-imaginebuddy-outline"
                data-bs-toggle="modal"
                data-bs-target="#howItWorksVideoModal"
                aria-haspopup="dialog"
                aria-controls="howItWorksVideoModal">
          <i class="bi bi-play-circle-fill me-2 text-success"></i> See How It Works
        </button>
        <a href="{{ url('pricing?plan=pro_skills_399') }}" class="btn-imaginebuddy-primary shadow-lg">
          <i class="bi bi-lightning-charge-fill me-2"></i> Unlock All AI Skills — {{ $isIndia ? '₹399/mo' : '$9/mo' }}
        </a>
      </div>

      <!-- Trust Badges Strip -->
      <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 gap-sm-3 small text-muted mb-3 mb-md-5">
        <span><i class="bi bi-check-circle-fill text-success me-1"></i> Instant ZIP Downloads</span>
        <span class="d-none d-sm-inline text-muted">&bull;</span>
        <span><i class="bi bi-check-circle-fill text-success me-1"></i> 100% Commercial Rights</span>
        <span class="d-none d-sm-inline text-muted">&bull;</span>
        <span><i class="bi bi-check-circle-fill text-success me-1"></i> Zero Per-Skill Fees</span>
        <span class="d-none d-sm-inline text-muted">&bull;</span>
        <span><i class="bi bi-arrow-repeat text-success me-1"></i> Cancel Anytime</span>
      </div>

      <!-- 3D Card Fan Mockup & Folder Presentation (9-Card Curved Fan Reference Layout) -->
      <div class="imaginebuddy-mockup-fan">
        <div class="imaginebuddy-fan-cards">
          @forelse ($heroCards as $idx => $hCard)
            @php
              $cardImg = $hCard->url ?: asset('public/uploads/skills/covers/festive-commercial-packshot.jpg');
              $cardTitle = $hCard->title ?: 'Commercial Concept #' . ($idx + 1);
              $cardAlt = $hCard->alt_text ?: $cardTitle;
              $cardLink = $hCard->custom_url ?: ($hCard->skill ? url('skills/' . $hCard->skill->slug) : '#skills-catalog');
            @endphp
            <a href="{{ $cardLink }}" 
               class="imaginebuddy-fan-card text-decoration-none" 
               title="{{ $cardTitle }}"
               aria-label="{{ $cardTitle }}">
              <img src="{{ $cardImg }}" alt="{{ $cardAlt }}" loading="{{ $idx < 5 ? 'eager' : 'lazy' }}">
            </a>
          @empty
            @for ($i = 1; $i <= 9; $i++)
              <div class="imaginebuddy-fan-card">
                <img src="{{ asset('public/uploads/skills/covers/festive-commercial-packshot.jpg') }}" alt="Skill #{{ $i }}">
              </div>
            @endfor
          @endforelse
        </div>

        <!-- Authentic Two-Tier Folder Mockup (Reference Matching in ImagineBuddy Theme) -->
        <div class="imaginebuddy-folder-wrapper">
          <!-- Back Folder Flap with Rounded Tab on Left and Center Crease Slit -->
          <div class="imaginebuddy-folder-back">
            <svg viewBox="0 0 380 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
              <!-- Back flap in rich darker theme shade -->
              <path d="M 0 60 L 0 20 C 0 8.954 8.954 0 20 0 L 132 0 C 143.046 0 148 5 152 14 C 154 18 158 20 165 20 L 360 20 C 371.046 20 380 28.954 380 40 L 380 60 Z" class="imaginebuddy-folder-back-fill"/>
              <!-- Subtle Center Slit Stitch -->
              <line x1="190" y1="20" x2="190" y2="35" stroke="rgba(255, 255, 255, 0.45)" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
          </div>

          <!-- Front Folder Pocket -->
          <div class="imaginebuddy-folder-front">
            <!-- Center Favicon Badge -->
            <div class="imaginebuddy-folder-badge">
              <img src="{{ !empty($settings?->favicon) ? url('public/img', $settings->favicon) : (config('settings.favicon') ? url('public/img', config('settings.favicon')) : url('public/img/favicon.png')) }}" 
                   alt="{{ $siteTitle }} Favicon">
            </div>

            <!-- Centered Stacked Typography Matching Reference -->
            <h3 class="imaginebuddy-folder-title">Commercial AI Skills Library</h3>
            <p class="imaginebuddy-folder-subtitle">Engineered by {{ $siteTitle ?: 'ImagineBuddy Studio' }}</p>
          </div>
        </div>

        <!-- Trust Features Under Folder -->
        <div class="imaginebuddy-folder-rating d-flex align-items-center justify-content-center gap-3 flex-wrap text-center small text-muted">
          <span><i class="bi bi-shield-check text-success me-1"></i> Verified Studio Workflows</span>
          <span class="d-none d-sm-inline">&bull;</span>
          <span><i class="bi bi-file-earmark-zip-fill text-primary me-1"></i> Ready-to-Upload ZIP Archives</span>
          <span class="d-none d-sm-inline">&bull;</span>
          <span><i class="bi bi-stars text-warning me-1"></i> 100% Camera &amp; Label Geometry Lock</span>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================================
       2. SECTION: "SEE WHAT EACH SKILL MAKES." (Live Showcase & Skill Hub)
       ========================================================================= -->
  <section id="skills-catalog" class="imaginebuddy-surface-section py-5 border-top border-bottom">
    <div class="container py-lg-4">
      
      <div class="text-center mb-5">
        <span class="imaginebuddy-section-tag">SHOWCASE</span>
        <h2 class="display-5 fw-bold mb-3 imaginebuddy-heading">
          See what you can create with each <span class="imaginebuddy-lime">skill.</span>
        </h2>
        <p class="imaginebuddy-subheading mx-auto" style="max-width: 600px; font-size: 1.05rem;">Every image and video you see here was created using this skill pack. Explore the results, choose a skill, and start creating your own.</p>

        <!-- Category Type Toggles (Image / Video) -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3 mt-md-4" id="skills-category-tabs" role="tablist" aria-label="Skill type">
          <a href="{{ url('skills') }}" role="tab" aria-selected="{{ ($activeType ?? 'image') === 'image' ? 'true' : 'false' }}" class="imaginebuddy-tab-pill filter-type-btn text-decoration-none {{ ($activeType ?? 'image') === 'image' ? 'active' : '' }}" data-type="image">
            <i class="bi bi-image me-1"></i> Image Skills
          </a>
          <a href="{{ url('skills?type=video') }}" role="tab" aria-selected="{{ ($activeType ?? 'image') === 'video' ? 'true' : 'false' }}" class="imaginebuddy-tab-pill filter-type-btn text-decoration-none {{ ($activeType ?? 'image') === 'video' ? 'active' : '' }}" data-type="video">
            <i class="bi bi-camera-reels me-1"></i> Video Skills
          </a>
        </div>

      </div>


      <!-- Search & Sorting Filter Bar -->
      @php
        $selectedCatSlug = request('category', 'all');
        $selectedCatObj = ($selectedCatSlug && $selectedCatSlug !== 'all' && $categories->count() > 0)
            ? $categories->firstWhere('slug', $selectedCatSlug)
            : null;
        $selectedCatLabel = $selectedCatObj ? $selectedCatObj->name : 'All Categories';
        $activeCatSlug = $selectedCatObj ? $selectedCatObj->slug : 'all';

        $hasAnyActiveFilter = ($activeCatSlug !== 'all')
            || (request('platform', 'all') !== 'all')
            || (request('sort', 'newest') !== 'newest')
            || request()->filled('q');
      @endphp
      <div class="row g-2 mb-4 align-items-center justify-content-between skill-filter-toolbar">
        <div class="col-12 col-lg-3">
          <div class="input-group">
            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="skill-search-input" class="form-control imaginebuddy-input border-start-0" placeholder="Search by skill name, brand, or tag..." value="{{ request('q') }}">
          </div>
        </div>
        <div class="col-12 col-lg-9 mt-2 mt-lg-0">
          <div class="row g-2 justify-content-lg-end align-items-center">
            @if ($categories->count() > 0)
              <div class="col-6 col-md-auto">
                <div class="skill-cat-dropdown" id="skill-category-dropdown" data-selected="{{ $activeCatSlug }}">
                  <button type="button"
                          id="skill-category-trigger"
                          class="skill-cat-trigger {{ $activeCatSlug !== 'all' ? 'has-selection' : '' }}"
                          aria-haspopup="listbox"
                          aria-expanded="false"
                          aria-controls="skill-category-menu"
                          aria-label="Filter by skill category">
                    <span class="skill-cat-trigger-left">
                      <i class="bi bi-grid skill-cat-trigger-icon" aria-hidden="true"></i>
                      <span class="skill-cat-trigger-label" id="skill-category-label">{{ $selectedCatLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down skill-cat-chevron" aria-hidden="true"></i>
                  </button>
                  <div class="skill-cat-menu" id="skill-category-menu" role="listbox" aria-labelledby="skill-category-trigger" tabindex="-1">
                    <button type="button"
                            role="option"
                            class="skill-cat-option {{ $activeCatSlug === 'all' ? 'is-selected' : '' }}"
                            data-category="all"
                            data-label="All Categories"
                            aria-selected="{{ $activeCatSlug === 'all' ? 'true' : 'false' }}">
                      <span>All Categories</span>
                      <i class="bi bi-check2 skill-cat-check" aria-hidden="true"></i>
                    </button>
                    <div class="skill-cat-divider" role="separator"></div>
                    @foreach ($categories as $cat)
                      <button type="button"
                              role="option"
                              class="skill-cat-option {{ $activeCatSlug === $cat->slug ? 'is-selected' : '' }}"
                              data-category="{{ $cat->slug }}"
                              data-label="{{ $cat->name }}"
                              aria-selected="{{ $activeCatSlug === $cat->slug ? 'true' : 'false' }}">
                        <span>{{ $cat->name }}</span>
                        <i class="bi bi-check2 skill-cat-check" aria-hidden="true"></i>
                      </button>
                    @endforeach
                  </div>
                </div>
              </div>
            @endif

            @php
              $selectedPlatform = request('platform', 'all');
              $activePlatform = ($selectedPlatform && $selectedPlatform !== 'all' && $platforms->contains($selectedPlatform))
                  ? $selectedPlatform
                  : 'all';
              $selectedPlatformLabel = $activePlatform !== 'all' ? $activePlatform : 'All AI Platforms';

              $sortOptions = [
                  'newest' => 'Newest Releases',
                  'popular' => 'Most Viewed',
                  'downloads' => 'Most Downloaded',
                  'title_asc' => 'A to Z',
              ];
              $selectedSort = request('sort', 'newest');
              $activeSort = array_key_exists($selectedSort, $sortOptions) ? $selectedSort : 'newest';
              $selectedSortLabel = $sortOptions[$activeSort];
            @endphp

            <div class="col-6 col-md-auto">
              <div class="skill-cat-dropdown" id="skill-platform-dropdown" data-selected="{{ $activePlatform }}">
                <button type="button"
                        id="skill-platform-trigger"
                        class="skill-cat-trigger {{ $activePlatform !== 'all' ? 'has-selection' : '' }}"
                        aria-haspopup="listbox"
                        aria-expanded="false"
                        aria-controls="skill-platform-menu"
                        aria-label="Filter by AI Platform">
                  <span class="skill-cat-trigger-left">
                    <i class="bi bi-cpu skill-cat-trigger-icon" aria-hidden="true"></i>
                    <span class="skill-cat-trigger-label">{{ $selectedPlatformLabel }}</span>
                  </span>
                  <i class="bi bi-chevron-down skill-cat-chevron" aria-hidden="true"></i>
                </button>
                <div class="skill-cat-menu" id="skill-platform-menu" role="listbox" aria-labelledby="skill-platform-trigger" tabindex="-1">
                  <button type="button"
                          role="option"
                          class="skill-cat-option {{ $activePlatform === 'all' ? 'is-selected' : '' }}"
                          data-value="all"
                          data-label="All AI Platforms"
                          aria-selected="{{ $activePlatform === 'all' ? 'true' : 'false' }}">
                    <span>All AI Platforms</span>
                    <i class="bi bi-check2 skill-cat-check" aria-hidden="true"></i>
                  </button>
                  @if ($platforms->count() > 0)
                    <div class="skill-cat-divider" role="separator"></div>
                    @foreach ($platforms as $plat)
                      <button type="button"
                              role="option"
                              class="skill-cat-option {{ $activePlatform === $plat ? 'is-selected' : '' }}"
                              data-value="{{ $plat }}"
                              data-label="{{ $plat }}"
                              aria-selected="{{ $activePlatform === $plat ? 'true' : 'false' }}">
                        <span>{{ $plat }}</span>
                        <i class="bi bi-check2 skill-cat-check" aria-hidden="true"></i>
                      </button>
                    @endforeach
                  @endif
                </div>
              </div>
            </div>

            <div class="col-6 col-md-auto">
              <div class="skill-cat-dropdown" id="skill-sort-dropdown" data-selected="{{ $activeSort }}">
                <button type="button"
                        id="skill-sort-trigger"
                        class="skill-cat-trigger {{ $activeSort !== 'newest' ? 'has-selection' : '' }}"
                        aria-haspopup="listbox"
                        aria-expanded="false"
                        aria-controls="skill-sort-menu"
                        aria-label="Sort skills">
                  <span class="skill-cat-trigger-left">
                    <i class="bi bi-arrow-down-up skill-cat-trigger-icon" aria-hidden="true"></i>
                    <span class="skill-cat-trigger-label">{{ $selectedSortLabel }}</span>
                  </span>
                  <i class="bi bi-chevron-down skill-cat-chevron" aria-hidden="true"></i>
                </button>
                <div class="skill-cat-menu skill-cat-menu-end" id="skill-sort-menu" role="listbox" aria-labelledby="skill-sort-trigger" tabindex="-1">
                  @foreach ($sortOptions as $sortVal => $sortText)
                    <button type="button"
                            role="option"
                            class="skill-cat-option {{ $activeSort === $sortVal ? 'is-selected' : '' }}"
                            data-value="{{ $sortVal }}"
                            data-label="{{ $sortText }}"
                            aria-selected="{{ $activeSort === $sortVal ? 'true' : 'false' }}">
                      <span>{{ $sortText }}</span>
                      <i class="bi bi-check2 skill-cat-check" aria-hidden="true"></i>
                    </button>
                  @endforeach
                </div>
              </div>
            </div>

            <div class="col-6 col-md-auto">
              <button type="button"
                      id="skill-filter-reset-btn"
                      class="skill-filter-reset-btn w-100"
                      title="Reset all filters"
                      aria-label="Reset all filters"
                      {{ $hasAnyActiveFilter ? '' : 'disabled' }}>
                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                <span>Reset</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Skills Card Grid Container (AJAX Enabled) -->
      <div id="skills-grid-wrapper" class="position-relative">
        <div id="skills-grid-loader" class="position-absolute top-50 start-50 translate-middle d-none z-3 text-center">
          <div class="spinner-border text-success" role="status"></div>
        </div>

        <div id="skills-grid-content">
          @include('default.skills.partials.grid', ['skills' => $skills, 'canDownload' => $canDownload])
        </div>

        <!-- Infinite Scroll Sentinel & Loader Indicator -->
        <div id="skillsInfiniteScrollLoader" class="text-center py-4 my-3 d-none">
          <div class="spinner-border text-success" role="status" style="width: 2.2rem; height: 2.2rem;">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="text-muted small mt-2 mb-0">Loading more skills...</p>
        </div>

        <div id="skillsEndOfResults" class="text-center py-4 my-2 {{ $skills->hasMorePages() ? 'd-none' : '' }}">
          <p class="text-muted small mb-0"><i class="bi bi-check-circle me-1 text-success"></i> You've reached the end of the skills collection</p>
        </div>

        <div id="skillsInfiniteScrollStatus" class="visually-hidden" aria-live="polite" aria-atomic="true"></div>

        <div class="text-center my-2">
          <button type="button" id="skillsInfiniteScrollLoadMore" class="btn btn-outline-secondary btn-sm rounded-pill px-4 visually-hidden-focusable @if(!$skills->hasMorePages()) d-none @endif">
            Load more skills
          </button>
        </div>

        <div id="skillsInfiniteScrollError" class="text-center py-4 my-2 d-none" role="alert">
          <p class="text-muted small mb-2">Unable to load more skills. Please check your connection.</p>
          <button type="button" id="skillsInfiniteScrollRetry" class="btn btn-sm btn-outline-success rounded-pill px-4">
            <i class="bi bi-arrow-clockwise me-1"></i> Try Again
          </button>
        </div>

        <div id="skillsInfiniteScrollSentinel" style="height: 10px; width: 100%; pointer-events: none;" aria-hidden="true"></div>
      </div>

      <!-- In-Page "Hire Us" DFY Strip (Directly Below Skill Grid) -->
      <div class="my-5 p-4 p-lg-5 rounded-4 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #062e24 0%, #064e3b 50%, #022c22 100%); border: 1px solid rgba(16, 185, 129, 0.35);">
        <div class="row align-items-center g-4 text-start">
          <div class="col-lg-8">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4);">
              <i class="bi bi-briefcase-fill" style="color: #34d399;"></i>
              <span class="text-white fw-bold small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.72rem;">Done-For-You Studio</span>
            </div>
            <h3 class="fw-bolder text-white mb-2" style="letter-spacing: -0.5px; font-size: clamp(1.25rem, 4.5vw, 1.65rem);">
              Short on time or don't have paid AI video/image subscriptions?
            </h3>
            <p class="mb-0 text-white-50" style="font-size: 0.95rem; line-height: 1.6;">
              Send us raw smartphone photos of your product—ImagineBuddy Studio will execute these exact commercial workflows and deliver ready-to-launch visuals in 48 hours.
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ url('hire') }}" class="btn btn-lg rounded-pill px-4 py-2 py-md-3 fw-bold shadow w-100 w-lg-auto text-center" style="background: #10b981; color: #ffffff; border: none; font-size: 0.98rem; transition: transform 0.2s, background-color 0.2s;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
              Explore Studio Packages &rarr;
            </a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================================
       3. SECTION: "SET UP ONCE. THEN THE SKILL DOES THE WORK." (7-Step Workflow)
       ========================================================================= -->
  <section class="imaginebuddy-canvas-section py-5">
    <div class="container py-lg-5">
      
      <div class="text-center mb-5">
        <span class="imaginebuddy-section-tag">HOW IT WORKS</span>
        <h2 class="display-5 fw-bold mb-3 imaginebuddy-heading">
          Set up once. <span class="imaginebuddy-lime">Start creating in minutes</span>
        </h2>
        <p class="imaginebuddy-subheading mx-auto" style="max-width: 640px; font-size: 1.05rem;">
          Set up the skill once, then use it whenever you need. Just provide your product photo and let the skill guide AI through the creative process.
        </p>
      </div>

      <!-- Embedded Setup & Workflow Demonstration Video -->
      <div class="mx-auto mb-5 imaginebuddy-showcase-box" style="max-width: 860px;">
        <div class="ratio ratio-16x9 bg-black position-relative">
          <video id="howItWorksSectionVideo"
                 class="w-100 h-100"
                 src="{{ config('filesystems.skills_howto_video_url') ?: asset('public/uploads/skills/How-To-Install.mp4') }}"
                 controls
                 playsinline
                 preload="none"
                 aria-label="How ImagineBuddy AI Skills Work demonstration video"
                 style="object-fit: contain; background: #000;">
            Your browser does not support HTML5 video playback.
          </video>

          <!-- Branded Poster/Play Overlay (visible until user clicks Play; avoids black screen with preload="none") -->
          <button type="button"
                  id="howItWorksSectionPlayOverlay"
                  aria-label="Play How It Works demonstration video"
                  class="position-absolute top-0 start-0 w-100 h-100 border-0 d-flex flex-column align-items-center justify-content-center text-center p-4"
                  style="background: radial-gradient(circle at 50% 35%, rgba(16, 185, 129, 0.24) 0%, rgba(11, 17, 32, 0.94) 68%, #070b14 100%); cursor: pointer; z-index: 2; transition: opacity 0.25s ease;">
            <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(16, 185, 129, 0.16); border: 1px solid rgba(16, 185, 129, 0.38); color: #34d399; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase;">
              <i class="bi bi-camera-video-fill"></i> Step-by-Step Walkthrough
            </span>
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-lg" style="width: 72px; height: 72px; background: linear-gradient(135deg, #059669 0%, #00d690 100%); color: #ffffff; box-shadow: 0 0 0 10px rgba(16, 185, 129, 0.18), 0 12px 30px rgba(0, 214, 144, 0.4);">
              <i class="bi bi-play-fill fs-1" style="margin-left: 4px;"></i>
            </span>
            <span class="fw-bold text-white mb-1" style="font-size: clamp(1.05rem, 2.5vw, 1.35rem);">
              Watch How to Install &amp; Run AI Skills
            </span>
            <span class="small text-white-50">
              Click to play demonstration video
            </span>
          </button>
        </div>
      </div>

      <!-- PART 1: Set up in Claude / ChatGPT (4 Cards) -->
      <div class="mb-5">
        <div class="small fw-bold text-uppercase letter-spacing-1 text-muted mb-3 d-flex align-items-center gap-2">
          <span class="badge bg-secondary bg-opacity-25 text-body">PHASE 1</span>
          <span class="imaginebuddy-subheading">Set up in Claude or ChatGPT or Google Gemini</span>
        </div>

        <div class="row g-4">
          <!-- Step 1 -->
          <div class="col-md-6 col-lg-3">
            <div class="imaginebuddy-step-card">
              <span class="imaginebuddy-step-num">STEP 1</span>
              <h5 class="fw-bold mb-2 imaginebuddy-heading">Download your skill pack</h5>
              <p class="imaginebuddy-subheading small mb-3">Download and unzip the pack. Each skill comes as a separate .zip file, ready to upload. Don't unzip the individual skill files.</p>
              
            </div>
          </div>
          <!-- Step 2 -->
          <div class="col-md-6 col-lg-3">
            <div class="imaginebuddy-step-card">
              <span class="imaginebuddy-step-num">STEP 2</span>
              <h5 class="fw-bold mb-2 imaginebuddy-heading">Enable file creation</h5>
              <p class="imaginebuddy-subheading small mb-3">In Claude, go to Settings → Capabilities and turn on Code execution and file creation. This lets your skills create and deliver finished assets.</p>
              
            </div>
          </div>
          <!-- Step 3 -->
          <div class="col-md-6 col-lg-3">
            <div class="imaginebuddy-step-card">
              <span class="imaginebuddy-step-num">STEP 3</span>
              <h5 class="fw-bold mb-2 imaginebuddy-heading">Upload your skills</h5>
              <p class="imaginebuddy-subheading small mb-3">Make sure every uploaded skill is toggled on. That's it! Your skills are ready to use whenever you need them.</p>
              
            </div>
          </div>
          <!-- Step 4 -->
          <div class="col-md-6 col-lg-3">
            <div class="imaginebuddy-step-card">
              <span class="imaginebuddy-step-num">STEP 4</span>
              <h5 class="fw-bold mb-2 imaginebuddy-heading">Turn on your skills</h5>
              <p class="imaginebuddy-subheading small mb-3">Attach your raw product images, label colors, and creative preferences.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- PART 2: Generate the visual (3 Cards) -->
      <div>
        <div class="small fw-bold text-uppercase letter-spacing-1 text-muted mb-3 d-flex align-items-center gap-2">
          <span class="badge bg-secondary bg-opacity-25 text-body">PHASE 2</span>
          <span class="imaginebuddy-subheading">Create professional ads in just 3 steps. No complicated workflows. No writing prompts from scratch. Just upload, choose what you want, and create.</span>
        </div>

        <div class="row g-4">
          <!-- Step 5 -->
          <div class="col-md-4">
            <div class="imaginebuddy-step-card">
              <span class="imaginebuddy-step-num">STEP 5</span>
              <h5 class="fw-bold mb-2 imaginebuddy-heading">Upload your product photo</h5>
              <p class="imaginebuddy-subheading small mb-3">Start a new chat in Claude, attach your product photo, and tell the skill what you'd like to create.</p>
              <div class="imaginebuddy-step-mockup text-start p-2.5">
                <span class="imaginebuddy-heading">For example: "Create 3 Instagram ads for my jewellery brand" or "Make a 9-post Diwali campaign."</span>
              </div>
            </div>
          </div>
          <!-- Step 6 -->
          <div class="col-md-4">
            <div class="imaginebuddy-step-card">
              <span class="imaginebuddy-step-num">STEP 6</span>
              <h5 class="fw-bold mb-2 imaginebuddy-heading">Get ready-to-use AI prompts</h5>
              <p class="imaginebuddy-subheading small mb-3">The skill analyzes your product, colours, and category, then creates tailored prompts with creative concepts, headlines, and layouts. Simply choose the ad style you like and copy its prompt.</p>
              <div class="imaginebuddy-step-mockup text-start p-2.5">
                <span class="text-success small">Get Ready-to-Use Prompts</span>
              </div>
            </div>
          </div>
          <!-- Step 7 -->
          <div class="col-md-4">
            <div class="imaginebuddy-step-card border-success">
              <span class="imaginebuddy-step-num">STEP 7</span>
              <h5 class="fw-bold mb-2 imaginebuddy-heading">Generate your finished ads</h5>
              <p class="imaginebuddy-subheading small mb-3">Paste the prompt along with your product photo into your preferred AI image or video tool. Generate your creative and get a ready-to-use ad.</p>
              <div class="imaginebuddy-step-mockup text-center">
                <i class="bi bi-stars text-warning fs-4 d-block mb-1"></i>
                <span class="imaginebuddy-heading fw-bold">Works with tools like Nano Banana, GPT Image, Higgsfield, Seedance, Kling, and more.</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================================
       4. SECTION: "NOT JUST ANOTHER PROMPT PACK. WORKING DESIGNERS."
       ========================================================================= -->
  <section class="imaginebuddy-surface-section py-5 border-top">
    <div class="container py-lg-5">
      
      <div class="text-center mb-5">
        <span class="imaginebuddy-section-tag">WHAT'S INSIDE</span>
        <h2 class="display-5 fw-bold mb-3 imaginebuddy-heading">
          More than just another prompt pack. <span class="imaginebuddy-lime">Designed by professionals.</span>
        </h2>
        <p class="imaginebuddy-subheading mx-auto mb-4" style="max-width: 680px; font-size: 1.05rem;">
          Anyone can throw together a Claude skill in five minutes. These are different. Built over months of intentional design, rigorous testing, and continuous refinement, every skill is crafted to deliver agency-quality ads, not the same generic AI-generated visuals everyone else is making.
        </p>

        <!-- Supported Models Pill Cloud -->
        <div class="d-flex flex-wrap justify-content-center gap-2">
          <span class="imaginebuddy-audience-chip"><i class="bi bi-cpu text-success"></i> Claude</span>
          <span class="imaginebuddy-audience-chip"><i class="bi bi-cpu text-info"></i> ChatGPT</span>
          <span class="imaginebuddy-audience-chip"><i class="bi bi-image text-warning"></i>Google Gemini</span>
          <span class="imaginebuddy-audience-chip"><i class="bi bi-camera-reels text-danger"></i> Runway Gen-3</span>
          <span class="imaginebuddy-audience-chip"><i class="bi bi-film text-purple"></i> Kling AI</span>
          <span class="imaginebuddy-audience-chip"><i class="bi bi-palette text-primary"></i> Flux.1 Dev</span>
        </div>
      </div>

      <!-- Side-by-Side Comparison & Anatomy Container -->
      <div class="row g-4 align-items-stretch">
        <!-- Left Column: The Anatomy of a Skill Pack -->
        <div class="col-lg-6">
          <div class="imaginebuddy-anatomy-box h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-2 mb-3">
              <span class="badge bg-success text-dark fw-bold px-2.5 py-1">WHAT YOU GET</span>
              <h4 class="fw-bold mb-0 imaginebuddy-heading">More Than Prompts. Everything You Need to Get Better Results.</h4>
            </div>
            <p class="imaginebuddy-subheading small mb-4">Every IMAGINEBUDDY skill is thoughtfully designed to help you work smarter, produce consistent results, and spend less time figuring things out.</p>

            <div class="d-flex flex-column gap-3 mb-4 flex-grow-1">
              <div class="p-3 rounded-3 imaginebuddy-anatomy-item">
                <div class="fw-bold imaginebuddy-heading mb-1"><i class="bi bi-file-earmark-text text-success me-2"></i> 1. Expert-designed instructions</div>
                <div class="small imaginebuddy-subheading">Built from real workflows, not generic AI-generated prompts.</div>
              </div>

              <div class="p-3 rounded-3 imaginebuddy-anatomy-item">
                <div class="fw-bold imaginebuddy-heading mb-1"><i class="bi bi-file-earmark-code text-warning me-2"></i> 2. Research-backed frameworks</div>
                <div class="small imaginebuddy-subheading">Practical methods, proven strategies, and structured instructions built into every skill.</div>
              </div>

              <div class="p-3 rounded-3 imaginebuddy-anatomy-item">
                <div class="fw-bold imaginebuddy-heading mb-1"><i class="bi bi-file-earmark-pdf text-danger me-2"></i> 3. Tested with real tasks</div>
                <div class="small imaginebuddy-subheading">Every skill is tested and refined to deliver useful, reliable outputs.</div>
              </div>

              <div class="p-3 rounded-3 imaginebuddy-anatomy-item">
                <div class="fw-bold imaginebuddy-heading mb-1"><i class="bi bi-file-earmark-zip text-info me-2"></i> 4. Ready-to-use workflows</div>
                <div class="small imaginebuddy-subheading">No complicated setup. Download your skill, install it, and start using it.</div>
              </div>

              <div class="p-3 rounded-3 imaginebuddy-anatomy-item">
                <div class="fw-bold imaginebuddy-heading mb-1"><i class="bi bi-file-earmark-zip text-info me-2"></i> 5. Made for real-world work</div>
                <div class="small imaginebuddy-subheading">Practical examples, industry-specific context, and instructions designed around actual needs.</div>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2 pt-3 border-top border-secondary border-opacity-25 small imaginebuddy-subheading">
              <span><i class="bi bi-check2 text-success me-1"></i> Tested AI Styles</span>
              <span><i class="bi bi-check2 text-success me-1"></i> Specialized Skill Categories</span>
              <span><i class="bi bi-check2 text-success me-1"></i> Weekly New Skills & Updates</span>
            </div>
          </div>
        </div>

        <!-- Right Column: Ordinary Prompts vs ImagineBuddy Skills -->
        <div class="col-lg-6">
          <div class="imaginebuddy-anatomy-box h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-2 mb-3">
              <span class="badge bg-secondary bg-opacity-50 text-body fw-bold px-2.5 py-1">BENCHMARK</span>
              <h4 class="fw-bold mb-0 imaginebuddy-heading">Why Choose IMAGINEBUDDY Skills?</h4>
            </div>
            <p class="imaginebuddy-subheading small mb-4">You could spend hours building your own Claude, ChatGPT or Google Gemini skills. Or start with skills that are already designed, tested, and ready to use:</p>

            <table class="imaginebuddy-contrast-table mb-4">
              <tbody>
                <tr>
                  <td class="text-danger small fw-semibold"><strong>Building Skills Yourself:</strong></td>
                  <td class="text-success small fw-semibold"><strong>ImagineBuddy:</strong></td>
                </tr>
                <tr>
                  <td class="text-danger small fw-semibold" style="width: 48%;"><i class="bi bi-x-circle me-1"></i> Start with a blank page.</td>
                  <td class="text-success small fw-semibold" style="width: 52%;"><i class="bi bi-check2-circle me-1"></i> Ready-to-use skill templates.</td>
                </tr>
                <tr>
                  <td class="text-danger small fw-semibold"><i class="bi bi-x-circle me-1"></i> Figure out the right instructions.</td>
                  <td class="text-success small fw-semibold"><i class="bi bi-check2-circle me-1"></i> Expert-designed workflows.</td>
                </tr>
                <tr>
                  <td class="text-danger small fw-semibold"><i class="bi bi-x-circle me-1"></i> Research and structure everything.</td>
                  <td class="text-success small fw-semibold"><i class="bi bi-check2-circle me-1"></i> Research-backed frameworks.</td>
                </tr>
                <tr>
                  <td class="text-danger small fw-semibold"><i class="bi bi-x-circle me-1"></i> Test and fix inconsistencies yourself.</td>
                  <td class="text-success small fw-semibold"><i class="bi bi-check2-circle me-1"></i> Tested and refined outputs.</td>
                </tr>
                <tr>
                  <td class="text-danger small fw-semibold"><i class="bi bi-x-circle me-1"></i> Spend hours getting started.</td>
                  <td class="text-success small fw-semibold"><i class="bi bi-check2-circle me-1"></i> Get started in minutes.</td>
                </tr>
                <tr>
                  <td class="text-danger small fw-semibold"><i class="bi bi-x-circle me-1"></i> Maintain everything yourself.</td>
                  <td class="text-success small fw-semibold"><i class="bi bi-check2-circle me-1"></i> Regular improvements and updates.</td>
                </tr>
              </tbody>
            </table>

            <!-- Quote Banner -->
            <div class="p-3 rounded-3 imaginebuddy-quote-banner mt-auto">
              <div class="small fst-italic imaginebuddy-quote-text mb-1">"We regularly improve existing skills, add new workflows, and refine instructions to help you get better results as AI evolves. New skills and improvements every week. Download the latest version whenever you need it."</div>
              <div class="small fw-bold text-success">— Your investment doesn't become outdated after a few weeks.</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================================
       5. SECTION: "MADE FOR PEOPLE WHO SELL WITH VISUALS."
       ========================================================================= -->
  <section class="imaginebuddy-canvas-section py-5">
    <div class="container py-lg-4 text-center">
      <span class="imaginebuddy-section-tag">WHO IT'S FOR</span>
      <h2 class="display-6 fw-bold mb-4 imaginebuddy-heading">
        Made for people who <span class="imaginebuddy-lime">sell with visuals.</span>
      </h2>

      <div class="d-flex flex-wrap justify-content-center gap-3 mx-auto" style="max-width: 900px;">
        <span class="imaginebuddy-audience-chip"><i class="bi bi-shop text-success"></i> D2C Brand Founders</span>
        <span class="imaginebuddy-audience-chip"><i class="bi bi-cart3 text-warning"></i> Amazon &amp; Flipkart Sellers</span>
        <span class="imaginebuddy-audience-chip"><i class="bi bi-briefcase text-primary"></i> Creative Agencies</span>
        <span class="imaginebuddy-audience-chip"><i class="bi bi-palette text-danger"></i> Commercial Art Directors</span>
        <span class="imaginebuddy-audience-chip"><i class="bi bi-bag-check text-info"></i> Shopify Merchants</span>
        <span class="imaginebuddy-audience-chip"><i class="bi bi-share text-purple"></i> Social Media Managers</span>
        <span class="imaginebuddy-audience-chip"><i class="bi bi-camera text-success"></i> Product Photographers</span>
        <span class="imaginebuddy-audience-chip"><i class="bi bi-person-workspace text-warning"></i> Solopreneurs</span>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       6. SECTION: "WHAT BUYERS ARE SAYING." (Reviews & Testimonials)
       ========================================================================= -->
  <section class="imaginebuddy-surface-section py-5 border-top border-bottom">
    <div class="container py-lg-4">
      
      <div class="text-center mb-5">
        <span class="imaginebuddy-section-tag">REVIEWS</span>
        <h2 class="display-5 fw-bold mb-3 imaginebuddy-heading">
          What buyers <span class="imaginebuddy-lime">are saying.</span>
        </h2>
        <p class="imaginebuddy-subheading mx-auto" style="max-width: 600px;">
          Real feedback from founders, art directors, and commercial creators producing campaigns with our skills.
        </p>
      </div>

      <div class="row g-4">
        <!-- Review 1 -->
        <div class="col-lg-4">
          <div class="imaginebuddy-review-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="text-warning small d-flex gap-1">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <span class="imaginebuddy-verified-badge">
                <i class="bi bi-patch-check-fill"></i> Verified Creator
              </span>
            </div>
            <p class="imaginebuddy-review-text mb-4 flex-grow-1" style="line-height: 1.7;">
              "We run an organic skincare brand on Shopify and Amazon. Prior to using the ImagineBuddy Festive skill pack, every prompt we tried distorted our serum dropper bottle. This skill produced 25 clean, consistent festival catalog photos in less than 40 minutes."
            </p>
            <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25">
              <div class="rounded-circle bg-success text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                VK
              </div>
              <div>
                <div class="fw-bold imaginebuddy-heading">Varun K.</div>
                <div class="small imaginebuddy-subheading">Founder, D2C Wellness Brand</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Review 2 -->
        <div class="col-lg-4">
          <div class="imaginebuddy-review-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="text-warning small d-flex gap-1">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <span class="imaginebuddy-verified-badge">
                <i class="bi bi-patch-check-fill"></i> Verified Agency
              </span>
            </div>
            <p class="imaginebuddy-review-text mb-4 flex-grow-1" style="line-height: 1.7;">
              "The Beverage Splash Video Skill is mind-blowing. Running the motion vector instructions in Runway Gen-3 gave us high-speed 120fps water droplets without rent bills for a high-speed Phantom camera. Our beverage client approved the storyboard on first review."
            </p>
            <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25">
              <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                AR
              </div>
              <div>
                <div class="fw-bold imaginebuddy-heading">Ananya R.</div>
                <div class="small imaginebuddy-subheading">Creative Director, Mumbai Studio</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Review 3 -->
        <div class="col-lg-4">
          <div class="imaginebuddy-review-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="text-warning small d-flex gap-1">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <span class="imaginebuddy-verified-badge">
                <i class="bi bi-patch-check-fill"></i> Verified Creator
              </span>
            </div>
            <p class="imaginebuddy-review-text mb-4 flex-grow-1" style="line-height: 1.7;">
              "₹399 per month for this entire library is an absolute steal. Having the exact Claude Project instructions ready to copy-paste saved me weeks of prompt engineering. Highly recommended for any e-commerce seller."
            </p>
            <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25">
              <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                SJ
              </div>
              <div>
                <div class="fw-bold imaginebuddy-heading">Sameer J.</div>
                <div class="small imaginebuddy-subheading">E-commerce Consultant</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================================
       7. SECTION: "ONE PLAN. EVERY PROBLEM-SPECIFIC SKILL UNLOCKED." (Pricing Spotlight Card)
       ========================================================================= -->
  <section class="imaginebuddy-canvas-section py-5" id="skills-pricing">
    <div class="container py-lg-5">
      <div class="row align-items-center g-4 g-lg-5">
        
        <!-- Left Column: Copy & Checklist -->
        <div class="col-lg-7">
          <span class="imaginebuddy-section-tag">ALL-INCLUSIVE PASS</span>
          <h2 class="display-4 fw-bolder mb-3 imaginebuddy-heading">
            One Plan. <span class="imaginebuddy-lime">Every Problem-Specific Skill Unlocked.</span>
          </h2>
          <p class="lead imaginebuddy-subheading mb-4" style="line-height: 1.6;">
            A single, all-inclusive subscription plan. Instant download access to every skill in the library, plus our complete photoshoot prompt collection—with zero per-skill charges.
          </p>

          <div class="d-flex flex-column gap-3 mb-4 imaginebuddy-body-text">
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-check-circle-fill text-success fs-5"></i>
              <span><strong>Unlimited On-Demand Access:</strong> Download individual problem-specific Skill ZIPs anytime.</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-check-circle-fill text-success fs-5"></i>
              <span><strong>Zero Per-Skill Fees:</strong> Every current and new weekly Skill release included.</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-check-circle-fill text-success fs-5"></i>
              <span><strong>All Pro Photography Prompts:</strong> 100 prompt copies/day, 3,000 photo downloads/mo.</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-check-circle-fill text-success fs-5"></i>
              <span><strong>100% Commercial Rights:</strong> Use for client campaigns, social ads, Shopify &amp; Amazon.</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-check-circle-fill text-success fs-5"></i>
              <span><strong>Cancel Anytime:</strong> No contracts. 1-click cancellation directly from your dashboard.</span>
            </div>
          </div>
        </div>

        <!-- Right Column: The Pricing Card -->
        <div class="col-lg-5">
          <div class="imaginebuddy-pricing-card">
            
            <!-- Monthly / Yearly Billing Toggle Switch (Defaulted to Yearly) -->
            <div class="d-flex justify-content-center align-items-center mb-3 p-2 rounded-pill bg-light border">
              <div class="d-flex align-items-center gap-2">
                <span class="small fw-semibold c-pointer text-muted" id="skill-pricing-label-mo" onclick="toggleSkillPlan('month')" style="cursor: pointer; font-size: 0.8rem;">Monthly</span>
                <div class="form-check form-switch m-0 p-0" style="min-height: 0;">
                  <input class="form-check-input m-0" type="checkbox" id="skill-pricing-switch" checked style="cursor: pointer; width: 40px; height: 22px;" onchange="toggleSkillPlan(this.checked ? 'year' : 'month')">
                </div>
                <span class="small fw-bold c-pointer text-dark d-flex align-items-center" id="skill-pricing-label-yr" onclick="toggleSkillPlan('year')" style="cursor: pointer; font-size: 0.8rem;">
                  Yearly
                  <span class="badge bg-success text-white rounded-pill ms-1 px-2 py-0.5" style="font-size: 0.65rem;">
                    SAVE UP TO 48%
                  </span>
                </span>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-dark text-white rounded-pill px-3 py-1.5 fw-bold small">ALL-IN-ONE ACCESS</span>
              <span class="imaginebuddy-verified-badge"><i class="bi bi-stars"></i> BEST VALUE</span>
            </div>

            <h3 class="fw-bold mb-1 text-dark">Pro Photography + AI Skills</h3>
            <p class="text-secondary small mb-3">Unlimited prompts + on-demand problem Skill ZIPs</p>

            <div class="mb-4">
              <!-- Yearly Price Display (Default) -->
              <div id="skill-price-yearly" class="skill-price-block">
                <div class="h1 display-4 fw-bolder mb-0 text-dark">
                  {{ $isIndia ? '₹207' : '$5' }}
                  <span class="fs-6 text-muted fw-normal">/ month {{ $isIndia ? '(Incl. GST)' : 'USD' }}</span>
                </div>
                <div class="small text-success mt-1 fw-bold">
                  <i class="bi bi-arrow-repeat me-1"></i> Billed annually: {{ $isIndia ? '₹2,490/yr (~48% OFF)' : '$59/yr' }}
                </div>
              </div>

              <!-- Monthly Price Display (Hidden by default) -->
              <div id="skill-price-monthly" class="skill-price-block d-none">
                <div class="h1 display-4 fw-bolder mb-0 text-dark">
                  {{ $isIndia ? '₹399' : '$9' }}
                  <span class="fs-6 text-muted fw-normal">/ month {{ $isIndia ? '(Incl. GST)' : 'USD' }}</span>
                </div>
                <div class="small text-muted mt-1 fw-semibold">
                  <i class="bi bi-arrow-repeat me-1"></i> Billed monthly &bull; Cancel anytime
                </div>
              </div>
            </div>

            <ul class="list-unstyled mb-4 small d-flex flex-column gap-2 text-secondary">
              <li><i class="bi bi-check2 text-success me-2 fw-bold"></i> <strong>Unlimited Problem Skill ZIP Downloads</strong></li>
              <li><i class="bi bi-check2 text-success me-2 fw-bold"></i> <strong>Zero Per-Skill Fees</strong> (All New Skills Included)</li>
              <li><i class="bi bi-check2 text-success me-2 fw-bold"></i> All Commercial Photoshoot Prompts (100/day)</li>
              <li><i class="bi bi-check2 text-success me-2 fw-bold"></i> Full Commercial Client Clearance</li>
              <li><i class="bi bi-check2 text-success me-2 fw-bold"></i> Instant Access &bull; Cancel Anytime</li>
            </ul>

            <a id="skill-pricing-cta" href="{{ url('pricing?plan=pro_skills_399&interval=year') }}" class="btn-imaginebuddy-primary w-100 py-3 text-center mb-2">
              Subscribe &amp; Unlock All Skills
            </a>

            <div class="text-center small text-muted">
              <i class="bi bi-shield-lock text-success me-1"></i> 256-Bit SSL Secure Checkout &bull; Instant Download Access
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <script>
    function toggleSkillPlan(mode) {
      const sw = document.getElementById('skill-pricing-switch');
      const yrBlock = document.getElementById('skill-price-yearly');
      const moBlock = document.getElementById('skill-price-monthly');
      const lblYr = document.getElementById('skill-pricing-label-yr');
      const lblMo = document.getElementById('skill-pricing-label-mo');
      const cta = document.getElementById('skill-pricing-cta');

      if (mode === 'year') {
        if (sw) sw.checked = true;
        if (yrBlock) yrBlock.classList.remove('d-none');
        if (moBlock) moBlock.classList.add('d-none');
        if (lblYr) { lblYr.classList.add('fw-bold', 'text-dark'); lblYr.classList.remove('text-muted'); }
        if (lblMo) { lblMo.classList.remove('fw-bold', 'text-dark'); lblMo.classList.add('text-muted'); }
        if (cta) cta.href = "{{ url('pricing?plan=pro_skills_399&interval=year') }}";
      } else {
        if (sw) sw.checked = false;
        if (yrBlock) yrBlock.classList.add('d-none');
        if (moBlock) moBlock.classList.remove('d-none');
        if (lblMo) { lblMo.classList.add('fw-bold', 'text-dark'); lblMo.classList.remove('text-muted'); }
        if (lblYr) { lblYr.classList.remove('fw-bold', 'text-dark'); lblYr.classList.add('text-muted'); }
        if (cta) cta.href = "{{ url('pricing?plan=pro_skills_399&interval=month') }}";
      }
    }
  </script>

  <!-- =========================================================================
       8. SECTION: "BOUGHT THE PACK? TELL US HOW IT WENT." (Feedback Form)
       ========================================================================= -->
  <section class="imaginebuddy-surface-section py-5 border-top">
    <div class="container py-lg-4" style="max-width: 720px;">
      
      <div class="text-center mb-4">
        <span class="imaginebuddy-section-tag">COMMUNITY FEEDBACK</span>
        <h2 class="display-6 fw-bold mb-2 imaginebuddy-heading">
          Bought the pack? <span class="imaginebuddy-lime">Tell us how it went.</span>
        </h2>
        <p class="imaginebuddy-subheading small">
          We update our skills based on creator feedback. Share your results or suggest the next commercial skill.
        </p>
      </div>

      <div class="imaginebuddy-form-box">
        <form id="imaginebuddy-feedback-form">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small imaginebuddy-subheading fw-semibold">Your Name</label>
              <input type="text" name="name" class="form-control imaginebuddy-input" placeholder="e.g. Rahul Sharma" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small imaginebuddy-subheading fw-semibold">Email / Brand</label>
              <input type="email" name="email" class="form-control imaginebuddy-input" placeholder="e.g. rahul@brand.com" required>
            </div>
            <div class="col-12">
              <label class="form-label small imaginebuddy-subheading fw-semibold">Skill You Used / Tested</label>
              <select name="skill_id" class="form-select imaginebuddy-input">
                <option value="General Skills Pack">All Skills / General Feedback</option>
                @foreach ($skills as $s)
                  <option value="{{ $s->title }}">{{ $s->title }} ({{ ucfirst($s->category) }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-12">
              <label class="form-label small imaginebuddy-subheading fw-semibold">Star Rating</label>
              <div class="d-flex gap-2 text-warning fs-4" id="rating-stars">
                <i class="bi bi-star-fill rating-star" data-val="1" style="cursor: pointer;"></i>
                <i class="bi bi-star-fill rating-star" data-val="2" style="cursor: pointer;"></i>
                <i class="bi bi-star-fill rating-star" data-val="3" style="cursor: pointer;"></i>
                <i class="bi bi-star-fill rating-star" data-val="4" style="cursor: pointer;"></i>
                <i class="bi bi-star-fill rating-star" data-val="5" style="cursor: pointer;"></i>
              </div>
              <input type="hidden" name="rating" id="rating-value" value="5">
            </div>
            <div class="col-12">
              <label class="form-label small imaginebuddy-subheading fw-semibold">Your Review / Feedback</label>
              <textarea name="feedback" rows="4" class="form-control imaginebuddy-input" placeholder="How did the skill perform with your product? What worked best? What should we add next?" required></textarea>
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="consentCheck" checked>
                <label class="form-check-label small imaginebuddy-subheading" for="consentCheck">
                  I agree to let ImagineBuddy feature my feedback in community reviews.
                </label>
              </div>
            </div>
            <div class="col-12">
              <button type="submit" class="btn-imaginebuddy-primary w-100 py-3" id="feedback-submit-btn">
                <i class="bi bi-send-fill me-2"></i> Submit Creator Review
              </button>
            </div>
          </div>
          <div id="feedback-alert" class="alert alert-success d-none mt-3 small"></div>
        </form>
      </div>

    </div>
  </section>

  <!-- =========================================================================
       9. SECTION: "BEFORE YOU BUY." (Interactive FAQ Accordion)
       ========================================================================= -->
  <section class="imaginebuddy-canvas-section py-5">
    <div class="container py-lg-4" style="max-width: 820px;">
      
      <div class="text-center mb-5">
        <span class="imaginebuddy-section-tag">FAQ</span>
        <h2 class="display-5 fw-bold mb-3 imaginebuddy-heading">
          Before you <span class="imaginebuddy-lime">buy.</span>
        </h2>
        <p class="imaginebuddy-subheading">
          Frequently asked questions about our AI Skill packs, tool compatibility, and subscription access.
        </p>
      </div>

      <div class="accordion" id="imaginebuddyFaqAccordion">
        
        <!-- FAQ 1 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq1Head">
            <button class="accordion-button imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq1" aria-expanded="true">
              What exactly is a Claude, ChatGPT and Google Gemini skill?
            </button>
          </h2>
          <div id="tfaq1" class="accordion-collapse collapse show" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              Think of it as a specialized creative director plugged directly into Claude. Instead of writing long, complex prompts from scratch every time, a skill is a pre-built workflow that automatically turns a single product photo into a full commercial campaign or shot-by-shot video script whenever you ask.
            </div>
          </div>
        </div>

        <!-- FAQ 2 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq2Head">
            <button class="accordion-button collapsed imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq2">
              Do I need a paid Claude subscription?
            </button>
          </h2>
          <div id="tfaq2" class="accordion-collapse collapse" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              No—you can start immediately using the free version of Claude. Upgrading to Claude Pro is completely optional and only helpful if you are generating massive campaigns and need higher daily message limits.
            </div>
          </div>
        </div>

        <!-- FAQ 3 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq3Head">
            <button class="accordion-button collapsed imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq3">
              What other tools do I need?
            </button>
          </h2>
          <div id="tfaq3" class="accordion-collapse collapse" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              Just your favorite AI image or video generator—such as Nano Banana, Higgsfield, GPT Image, Seedance, or Kling. Our skills do the heavy lifting by writing ready-to-paste, studio-grade prompts tailored specifically for those tools.
            </div>
          </div>
        </div>

        <!-- FAQ 4 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq4Head">
            <button class="accordion-button collapsed imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq4">
              I’m not tech-savvy. Will I be able to set this up?
            </button>
          </h2>
          <div id="tfaq4" class="accordion-collapse collapse" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              100%. There is zero coding involved, and our step-by-step guide gets you up and running in under 5 minutes. If you ever hit a snag, just visit our contact us page, a real person from our team will walk you through it.
            </div>
          </div>
        </div>

        <!-- FAQ 5 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq5Head">
            <button class="accordion-button collapsed imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq5">
              Will my results actually look as good as the examples?
            </button>
          </h2>
          <div id="tfaq5" class="accordion-collapse collapse" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              Yes. Most AI photos look fake because of bad lighting, distorted products, or awkward angles. Our skills engineer professional lighting, camera lenses, and composition while keeping your exact product intact. (Note: Final resolution and rendering depend on the specific image/video generator you use).
            </div>
          </div>
        </div>

        <!-- FAQ 6 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq6Head">
            <button class="accordion-button collapsed imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq6">
              Are future updates included?
            </button>
          </h2>
          <div id="tfaq6" class="accordion-collapse collapse" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              Every active subscriber gets instant, unlimited access to newly published skills and updated versions at no extra charge. Whenever a skill is upgraded (e.g. from v1.0 to v1.2 for new model releases), you can download the latest ZIP pack directly from your library.
            </div>
          </div>
        </div>

        <!-- FAQ 7 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq7Head">
            <button class="accordion-button collapsed imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq7">
              Why not just write my own custom instructions or skills?
            </button>
          </h2>
          <div id="tfaq7" class="accordion-collapse collapse" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              A basic prompt gives you generic, hit-or-miss results. Each ImagineBuddy skill is a complete art-direction system built by senior designers—packed with hundreds of tested layouts, commercial lighting setups, typography rules, and Indian casting/copy nuances refined over months on real brands.
            </div>
          </div>
        </div>

        <!-- FAQ 8 -->
        <div class="imaginebuddy-faq-item">
          <h2 class="accordion-header" id="tfaq8Head">
            <button class="accordion-button collapsed imaginebuddy-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#tfaq8">
              What is your refund policy?
            </button>
          </h2>
          <div id="tfaq8" class="accordion-collapse collapse" data-bs-parent="#imaginebuddyFaqAccordion">
            <div class="accordion-body imaginebuddy-subheading pt-0 pb-4 px-4" style="line-height: 1.7;">
              Because this is an instant-access digital download, all sales are final. Want to be 100% sure it fits your brand before buying? Visit our contact us page with your product details we’ll happily answer any questions first.   
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================================
       10. BOTTOM HERO CTA: "STOP GUESSING. START DIRECTING."
       ========================================================================= -->
  <section class="imaginebuddy-bottom-banner border-top">
    <div class="container py-lg-4">
      <h2 class="display-3 fw-bolder mb-3 imaginebuddy-heading" style="letter-spacing: -1px;">
        Stop guessing. <span class="imaginebuddy-lime">Start directing.</span>
      </h2>
      <p class="lead imaginebuddy-subheading mx-auto mb-4" style="max-width: 620px; font-size: 1.15rem;">
        Turn ordinary product shots into studio-quality campaigns today with ImagineBuddy's engineered commercial AI skills.
      </p>

      <div class="d-flex flex-wrap justify-content-center gap-2 gap-sm-3 mb-3 imaginebuddy-bottom-cta-row">
        <a href="{{ url('pricing?plan=pro_skills_399') }}" class="btn-imaginebuddy-primary">
          <i class="bi bi-unlock-fill me-2"></i> Get Pro + Skills Access ({{ $isIndia ? '₹399' : '$9' }})
        </a>
        <a href="#skills-catalog" class="btn-imaginebuddy-outline">
          <i class="bi bi-arrow-up-circle me-2"></i> Back to Top
        </a>
      </div>
      <div class="small imaginebuddy-subheading">
        Instant activation &bull; Cancel anytime with one click &bull; 256-Bit SSL Protection
      </div>
    </div>
  </section>

</div>

<!-- Quick View Modal Container -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" id="quickViewModalContent">
      <div class="p-5 text-center">
        <div class="spinner-border text-success" role="status"></div>
      </div>
    </div>
  </div>
</div>

<!-- How It Works Video Demonstration Modal -->
<div class="modal fade" id="howItWorksVideoModal" tabindex="-1" aria-labelledby="howItWorksVideoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden bg-dark text-white">
      <div class="modal-header border-bottom border-secondary border-opacity-25 px-3 px-sm-4 py-3">
        <div class="d-flex align-items-center gap-2">
          <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 30px; height: 30px; background: rgba(16, 185, 129, 0.18); color: #34d399;">
            <i class="bi bi-play-fill"></i>
          </span>
          <h5 class="modal-title fw-bold mb-0 fs-6" id="howItWorksVideoModalLabel">How ImagineBuddy AI Skills Work</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close video demonstration"></button>
      </div>
      <div class="modal-body p-0 bg-black position-relative">
        <div class="ratio ratio-16x9">
          <video id="howItWorksVideo"
                 class="w-100 h-100"
                 controls
                 playsinline
                 muted
                 preload="none"
                 data-video-src="{{ config('filesystems.skills_howto_video_url') ?: asset('public/uploads/skills/How-To-Install.mp4') }}"
                 style="object-fit: contain; background: #000;">
            Your browser does not support HTML5 video playback.
          </video>
        </div>
        <div id="howItWorksVideoError" class="d-none position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center p-4 bg-dark bg-opacity-95">
          <i class="bi bi-exclamation-triangle-fill text-warning fs-2 mb-2"></i>
          <p class="fw-semibold mb-1 text-white">Unable to load the demonstration video.</p>
          <p class="small text-secondary mb-3">Please check your connection and try again.</p>
          <button type="button" id="howItWorksVideoRetry" class="btn btn-sm btn-success rounded-pill px-4">
            <i class="bi bi-arrow-clockwise me-1"></i> Retry Video
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const gridContent = document.getElementById('skills-grid-content');
    const loader = document.getElementById('skills-grid-loader');
    const searchInput = document.getElementById('skill-search-input');
    const typeButtons = document.querySelectorAll('.filter-type-btn');
    const modalEl = document.getElementById('quickViewModal');
    let quickViewModal = null;
    if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        quickViewModal = new bootstrap.Modal(modalEl);
    }
    const modalContent = document.getElementById('quickViewModalContent');

    let currentFilters = {
        type: "{{ $activeType ?? 'image' }}",
        category: "{{ request('category', 'all') }}",
        platform: "{{ request('platform', 'all') }}",
        sort: "{{ request('sort', 'newest') }}",
        q: "{{ request('q', '') }}"
    };

    let searchTimer = null;
    let activeFetchController = null;
    let skillsScroller = null;

    // Independent per-tab state cache (preserves loaded DOM nodes & pagination state)
    const tabCache = {
        image: null,
        video: null
    };

    function getFilterKey() {
        return JSON.stringify({
            category: currentFilters.category || 'all',
            platform: currentFilters.platform || 'all',
            sort: currentFilters.sort || 'newest',
            q: currentFilters.q || ''
        });
    }

    function buildSkillsUrl(page, isAppend) {
        const params = new URLSearchParams();
        if (currentFilters.type === 'video') {
            params.set('type', 'video');
        } else if (page || isAppend) {
            params.set('type', currentFilters.type || 'image');
        }
        if (currentFilters.category && currentFilters.category !== 'all') params.set('category', currentFilters.category);
        if (currentFilters.platform && currentFilters.platform !== 'all') params.set('platform', currentFilters.platform);
        if (currentFilters.sort && currentFilters.sort !== 'newest') params.set('sort', currentFilters.sort);
        if (currentFilters.q) params.set('q', currentFilters.q);
        if (page && Number(page) > 1) params.set('page', String(page));
        if (isAppend) params.set('append', '1');
        return window.location.pathname + (params.toString() ? '?' + params.toString() : '');
    }

    function snapshotTabState(tabType) {
        const gridEl = document.getElementById('skillsFlexGrid');
        if (!gridEl || !skillsScroller) return;

        const fragment = document.createDocumentFragment();
        while (gridEl.firstChild) {
            fragment.appendChild(gridEl.firstChild);
        }

        const paginationEl = document.getElementById('skillsPaginationWrapper');
        tabCache[tabType] = {
            fragment: fragment,
            paginationHtml: paginationEl ? paginationEl.innerHTML : '',
            currentPage: skillsScroller.state.currentPage,
            hasMore: skillsScroller.state.hasMore,
            nextPage: skillsScroller.state.nextPage,
            loadedMore: skillsScroller.state.loadedMore,
            filterKey: getFilterKey()
        };
    }

    function restoreTabState(tabType) {
        const cached = tabCache[tabType];
        const gridEl = document.getElementById('skillsFlexGrid');
        if (!cached || !gridEl) return false;

        if (cached.filterKey !== getFilterKey()) {
            tabCache[tabType] = null;
            return false;
        }

        gridEl.innerHTML = '';
        gridEl.appendChild(cached.fragment);
        tabCache[tabType] = null;

        const paginationEl = document.getElementById('skillsPaginationWrapper');
        if (paginationEl) {
            paginationEl.innerHTML = cached.paginationHtml;
        }

        if (skillsScroller) {
            skillsScroller.reset({
                currentPage: cached.currentPage,
                hasMore: cached.hasMore,
                nextPage: cached.nextPage
            });
            skillsScroller.state.loadedMore = Boolean(cached.loadedMore);
            skillsScroller._syncUiState();
        }

        const endResults = document.getElementById('skillsEndOfResults');
        const scrollErr = document.getElementById('skillsInfiniteScrollError');
        if (scrollErr) scrollErr.classList.add('d-none');
        if (endResults) {
            const hasItems = gridEl.querySelectorAll('.skill-card-masonry-item').length > 0;
            endResults.classList.toggle('d-none', cached.hasMore || !hasItems);
        }

        window.history.replaceState(null, '', buildSkillsUrl(null, false));
        bindQuickViewButtons();
        if (typeof window.initSkillCardAspects === 'function') {
            window.initSkillCardAspects(gridEl);
        }
        return true;
    }

    function initSkillsInfiniteScroll() {
        if (!window.ImagineInfiniteScroll || !document.getElementById('skillsFlexGrid')) return;
        if (skillsScroller) {
            skillsScroller.destroy();
        }
        skillsScroller = window.ImagineInfiniteScroll.create({
            containerSelector: '#skillsFlexGrid',
            itemSelector: '.skill-card-masonry-item',
            idAttr: 'data-skill-id',
            paginationSelector: '#skillsPaginationWrapper',
            sentinelSelector: '#skillsInfiniteScrollSentinel',
            loaderSelector: '#skillsInfiniteScrollLoader',
            errorSelector: '#skillsInfiniteScrollError',
            endSelector: '#skillsEndOfResults',
            statusSelector: '#skillsInfiniteScrollStatus',
            loadMoreBtnSelector: '#skillsInfiniteScrollLoadMore',
            retryBtnSelector: '#skillsInfiniteScrollRetry',
            currentPage: {{ $skills->currentPage() }},
            hasMore: {{ $skills->hasMorePages() ? 'true' : 'false' }},
            nextPage: {{ $skills->hasMorePages() ? ($skills->currentPage() + 1) : 'null' }},
            rootMargin: '300px 0px 300px 0px',
            buildUrl: function(page) {
                return buildSkillsUrl(page, true);
            },
            onAfterAppend: function() {
                bindQuickViewButtons();
                if (typeof window.initSkillCardAspects === 'function') {
                    window.initSkillCardAspects(document.getElementById('skillsFlexGrid'));
                }
            }
        });
    }

    initSkillsInfiniteScroll();

    function fetchSkills(options) {
        const opts = options || {};
        updateResetButtonState();
        if (loader) loader.classList.remove('d-none');
        if (gridContent) gridContent.style.opacity = '0.4';

        const endResults = document.getElementById('skillsEndOfResults');
        const scrollErr = document.getElementById('skillsInfiniteScrollError');
        const scrollLoader = document.getElementById('skillsInfiniteScrollLoader');
        if (endResults) endResults.classList.add('d-none');
        if (scrollErr) scrollErr.classList.add('d-none');
        if (scrollLoader) scrollLoader.classList.add('d-none');

        if (skillsScroller) {
            skillsScroller.reset({ currentPage: 1, hasMore: false, nextPage: null });
        }

        if (activeFetchController) {
            activeFetchController.abort();
        }
        activeFetchController = 'AbortController' in window ? new AbortController() : null;

        const historyUrl = buildSkillsUrl(null, false);
        if (!opts.skipHistory) {
            window.history.pushState(null, '', historyUrl);
        }

        const requestUrl = buildSkillsUrl(1, false);

        fetch(requestUrl, {
            signal: activeFetchController ? activeFetchController.signal : undefined,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response not ok');
            return res.json();
        })
        .then(data => {
            if (gridContent) {
                gridContent.innerHTML = data.html;
                gridContent.style.opacity = '1';
            }
            if (skillsScroller && document.getElementById('skillsFlexGrid')) {
                skillsScroller.reset({
                    currentPage: 1,
                    hasMore: Boolean(data.has_more),
                    nextPage: data.next_page || null
                });
            }
            if (loader) loader.classList.add('d-none');
            if (endResults) {
                const hasItems = document.querySelectorAll('#skillsFlexGrid .skill-card-masonry-item').length > 0;
                endResults.classList.toggle('d-none', Boolean(data.has_more) || !hasItems);
            }
            bindQuickViewButtons();
            if (typeof window.initSkillCardAspects === 'function') {
                window.initSkillCardAspects(gridContent || document);
            }
        })
        .catch(err => {
            if (err && err.name === 'AbortError') return;
            if (gridContent) gridContent.style.opacity = '1';
            if (loader) loader.classList.add('d-none');
            console.error('Skills load error:', err);
        });
    }

    // Type Tabs (Image Skills / Video Skills)
    typeButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const nextType = this.dataset.type || 'image';
            if (currentFilters.type === nextType) return;

            const prevType = currentFilters.type;
            snapshotTabState(prevType);

            typeButtons.forEach(b => {
                const isTarget = b === this;
                b.classList.toggle('active', isTarget);
                b.setAttribute('aria-selected', isTarget ? 'true' : 'false');
            });

            currentFilters.type = nextType;
            updateResetButtonState();

            if (!restoreTabState(nextType)) {
                fetchSkills();
            }
        });
    });

    // Unified Custom Filter Dropdowns (Category, AI Platform, Sort)
    const allFilterDropdowns = [];

    function closeAllFilterDropdowns(exceptDropdown) {
        allFilterDropdowns.forEach(item => {
            if (item.dropdown !== exceptDropdown) {
                item.close(false);
            }
        });
    }

    function initFilterDropdown(dropdownId, filterKey, defaultValue, defaultLabel) {
        const dropdown = document.getElementById(dropdownId);
        if (!dropdown) return;

        const trigger = dropdown.querySelector('.skill-cat-trigger');
        const menu = dropdown.querySelector('.skill-cat-menu');
        const labelEl = dropdown.querySelector('.skill-cat-trigger-label');
        const options = Array.from(dropdown.querySelectorAll('.skill-cat-option'));
        if (!trigger || !menu || !options.length) return;

        function open(focusTarget) {
            closeAllFilterDropdowns(dropdown);
            dropdown.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            if (focusTarget === 'selected') {
                const activeOpt = options.find(o => o.classList.contains('is-selected')) || options[0];
                if (activeOpt) activeOpt.focus();
            } else if (focusTarget === 'first') {
                options[0].focus();
            } else if (focusTarget === 'last') {
                options[options.length - 1].focus();
            }
        }

        function close(returnFocus) {
            dropdown.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            if (returnFocus) trigger.focus();
        }

        function applyOptionUI(optionEl) {
            if (!optionEl) return;
            const val = optionEl.dataset.value || optionEl.dataset.category || defaultValue;
            const label = optionEl.dataset.label || defaultLabel;

            options.forEach(opt => {
                const isMatch = opt === optionEl;
                opt.classList.toggle('is-selected', isMatch);
                opt.setAttribute('aria-selected', isMatch ? 'true' : 'false');
            });

            if (labelEl) labelEl.textContent = label;
            trigger.classList.toggle('has-selection', val !== defaultValue);
            dropdown.dataset.selected = val;
            return val;
        }

        function selectOption(optionEl) {
            const val = applyOptionUI(optionEl);
            if (!val) return;

            close(true);

            if (currentFilters[filterKey] !== val) {
                currentFilters[filterKey] = val;
                fetchSkills();
            }
        }

        function reset() {
            const defaultOpt = options.find(o => (o.dataset.value || o.dataset.category) === defaultValue) || options[0];
            applyOptionUI(defaultOpt);
            close(false);
        }

        allFilterDropdowns.push({ dropdown, close, reset });

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            if (dropdown.classList.contains('is-open')) {
                close(false);
            } else {
                open();
            }
        });

        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                open('selected');
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                open('last');
            } else if (e.key === 'Escape') {
                close(false);
            }
        });

        options.forEach((opt, idx) => {
            opt.addEventListener('click', function (e) {
                e.stopPropagation();
                selectOption(this);
            });

            opt.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    options[(idx + 1) % options.length].focus();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    options[(idx - 1 + options.length) % options.length].focus();
                } else if (e.key === 'Home') {
                    e.preventDefault();
                    options[0].focus();
                } else if (e.key === 'End') {
                    e.preventDefault();
                    options[options.length - 1].focus();
                } else if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    selectOption(this);
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    close(true);
                } else if (e.key === 'Tab') {
                    close(false);
                }
            });
        });
    }

    initFilterDropdown('skill-category-dropdown', 'category', 'all', 'All Categories');
    initFilterDropdown('skill-platform-dropdown', 'platform', 'all', 'All AI Platforms');
    initFilterDropdown('skill-sort-dropdown', 'sort', 'newest', 'Newest Releases');

    const resetFiltersBtn = document.getElementById('skill-filter-reset-btn');
    function updateResetButtonState() {
        if (!resetFiltersBtn) return;
        const hasActive = Boolean(
            (currentFilters.category && currentFilters.category !== 'all') ||
            (currentFilters.platform && currentFilters.platform !== 'all') ||
            (currentFilters.sort && currentFilters.sort !== 'newest') ||
            currentFilters.q
        );
        resetFiltersBtn.disabled = !hasActive;
    }
    updateResetButtonState();

    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener('click', function () {
            if (this.disabled) return;
            currentFilters = {
                type: currentFilters.type || 'image',
                category: 'all',
                platform: 'all',
                sort: 'newest',
                q: ''
            };
            tabCache.image = null;
            tabCache.video = null;
            if (searchInput) searchInput.value = '';
            allFilterDropdowns.forEach(item => item.reset());
            updateResetButtonState();
            fetchSkills();
        });
    }

    document.addEventListener('click', function (e) {
        allFilterDropdowns.forEach(item => {
            if (item.dropdown.classList.contains('is-open') && !item.dropdown.contains(e.target)) {
                item.close(false);
            }
        });
    });

    // Search Input
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                currentFilters.q = this.value.trim();
                fetchSkills();
            }, 300);
        });
    }

    // Quick View Modal Handler
    function bindQuickViewButtons() {
        document.querySelectorAll('.quick-view-btn').forEach(btn => {
            if (btn.dataset.qvBound === '1') return;
            btn.dataset.qvBound = '1';
            btn.addEventListener('click', function () {
                const skillId = this.dataset.skillId;
                if (!modalContent) return;
                modalContent.innerHTML = '<div class="p-5 text-center"><div class="spinner-border text-success" role="status"></div></div>';
                if (quickViewModal) {
                    quickViewModal.show();
                } else if (modalEl && typeof $ !== 'undefined') {
                    $(modalEl).modal('show');
                }

                fetch('{{ url("skills/ajax/quick-view") }}/' + skillId, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(res => res.text())
                    .then(html => {
                        modalContent.innerHTML = html;
                        if (typeof window.initQuickViewMedia === 'function') {
                            window.initQuickViewMedia(modalContent);
                        }
                    })
                    .catch(err => {
                        modalContent.innerHTML = '<div class="p-4 text-danger">Failed to load preview. Please try again.</div>';
                    });
            });
        });
    }

    bindQuickViewButtons();
    if (typeof window.initSkillCardAspects === 'function') {
        window.initSkillCardAspects(document);
    }

    // Feedback Rating Stars Interaction
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('rating-value');
    stars.forEach(star => {
        star.addEventListener('click', function () {
            const val = parseInt(this.dataset.val);
            ratingInput.value = val;
            stars.forEach((s, idx) => {
                if (idx < val) {
                    s.classList.remove('bi-star');
                    s.classList.add('bi-star-fill');
                } else {
                    s.classList.remove('bi-star-fill');
                    s.classList.add('bi-star');
                }
            });
        });
    });

    // Feedback Form AJAX Submission
    const feedbackForm = document.getElementById('imaginebuddy-feedback-form');
    const feedbackAlert = document.getElementById('feedback-alert');
    const submitBtn = document.getElementById('feedback-submit-btn');

    if (feedbackForm) {
        feedbackForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting...';

            const formData = new FormData(feedbackForm);

            fetch('{{ route("skills.feedback") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-check2-circle me-2"></i> Review Submitted!';
                feedbackAlert.classList.remove('d-none', 'alert-danger');
                feedbackAlert.classList.add('alert-success');
                feedbackAlert.innerHTML = '<i class="bi bi-check-circle me-2"></i>' + data.message;
                feedbackForm.reset();
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-send-fill me-2"></i> Submit Creator Review';
                feedbackAlert.classList.remove('d-none', 'alert-success');
                feedbackAlert.classList.add('alert-danger');
                feedbackAlert.innerHTML = '<i class="bi bi-exclamation-triangle me-2"></i> Submission failed. Please try again.';
            });
        });
    }

    // ==========================================
    // SKILL CARD INTERACTIVE HANDLERS (Share, Favorite)
    // ==========================================
    // 1. Share Skill Link
    document.addEventListener('click', function (e) {
        const shareBtn = e.target.closest('.btn-skill-share');
        if (!shareBtn) return;
        e.preventDefault();
        e.stopPropagation();

        const url = shareBtn.getAttribute('data-share-url') || window.location.href;
        const title = shareBtn.getAttribute('data-share-title') || document.title;

        function notifyShared() {
            const originalHtml = shareBtn.innerHTML;
            shareBtn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
            setTimeout(() => {
                shareBtn.innerHTML = originalHtml;
            }, 2000);
        }

        if (navigator.share) {
            navigator.share({ title: title, url: url }).catch(() => {});
        } else if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(notifyShared).catch(notifyShared);
        } else {
            notifyShared();
        }
    });

    // 2. Favorite / Like Counter Toggle
    document.addEventListener('click', function (e) {
        const favBadge = e.target.closest('.skill-card-fav-badge');
        if (!favBadge) return;
        e.preventDefault();
        e.stopPropagation();

        const icon = favBadge.querySelector('.fav-icon');
        const countEl = favBadge.querySelector('.fav-count');
        if (!countEl) return;

        let count = parseInt(countEl.textContent.trim() || '0', 10);
        if (icon && icon.classList.contains('bi-suit-heart-fill')) {
            icon.classList.remove('bi-suit-heart-fill');
            icon.classList.add('bi-suit-heart');
            icon.style.color = '#94a3b8';
            count = Math.max(0, count - 1);
        } else if (icon) {
            icon.classList.remove('bi-suit-heart');
            icon.classList.add('bi-suit-heart-fill');
            icon.style.color = '#f43f5e';
            count += 1;
            favBadge.style.transform = 'scale(1.2)';
            setTimeout(() => { favBadge.style.transform = ''; }, 200);
        }
        countEl.textContent = count;
    });

    // 3. "See How It Works" Video Demonstration Modal (lazy load, muted autoplay, stop & reset on close)
    const howItWorksModalEl = document.getElementById('howItWorksVideoModal');
    const howItWorksVideo = document.getElementById('howItWorksVideo');
    const howItWorksError = document.getElementById('howItWorksVideoError');
    const howItWorksRetry = document.getElementById('howItWorksVideoRetry');
    const seeHowItWorksBtn = document.getElementById('seeHowItWorksBtn');

    function loadAndPlayDemoVideo() {
        if (!howItWorksVideo) return;
        if (howItWorksError) howItWorksError.classList.add('d-none');

        const videoSrc = howItWorksVideo.getAttribute('data-video-src');
        if (videoSrc && howItWorksVideo.getAttribute('src') !== videoSrc) {
            howItWorksVideo.setAttribute('src', videoSrc);
            howItWorksVideo.load();
        }

        howItWorksVideo.muted = true;
        const playPromise = howItWorksVideo.play();
        if (playPromise && typeof playPromise.catch === 'function') {
            playPromise.catch(() => {
                // Browser blocked autoplay; native controls remain visible for manual play.
            });
        }
    }

    if (howItWorksModalEl && howItWorksVideo) {
        howItWorksModalEl.addEventListener('show.bs.modal', function () {
            const inlineVideo = document.getElementById('howItWorksSectionVideo');
            if (inlineVideo && !inlineVideo.paused) {
                inlineVideo.pause();
            }
            if (howItWorksError) howItWorksError.classList.add('d-none');
            const videoSrc = howItWorksVideo.getAttribute('data-video-src');
            if (videoSrc && !howItWorksVideo.getAttribute('src')) {
                howItWorksVideo.setAttribute('src', videoSrc);
                howItWorksVideo.load();
            }
        });

        howItWorksModalEl.addEventListener('shown.bs.modal', function () {
            loadAndPlayDemoVideo();
        });

        howItWorksModalEl.addEventListener('hidden.bs.modal', function () {
            howItWorksVideo.pause();
            howItWorksVideo.currentTime = 0;
            howItWorksVideo.removeAttribute('src');
            howItWorksVideo.load();
            if (howItWorksError) howItWorksError.classList.add('d-none');
            if (seeHowItWorksBtn) seeHowItWorksBtn.focus();
        });

        howItWorksVideo.addEventListener('error', function () {
            if (howItWorksVideo.getAttribute('src') && howItWorksError) {
                howItWorksError.classList.remove('d-none');
            }
        });

        if (howItWorksRetry) {
            howItWorksRetry.addEventListener('click', function () {
                howItWorksVideo.removeAttribute('src');
                loadAndPlayDemoVideo();
            });
        }
    }

    // 4. Inline "HOW IT WORKS" Video Play Overlay
    const inlineSectionVideo = document.getElementById('howItWorksSectionVideo');
    const inlinePlayOverlay = document.getElementById('howItWorksSectionPlayOverlay');

    if (inlineSectionVideo && inlinePlayOverlay) {
        function hideInlineOverlay() {
            inlinePlayOverlay.classList.add('d-none');
        }

        inlinePlayOverlay.addEventListener('click', function () {
            hideInlineOverlay();
            const playPromise = inlineSectionVideo.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(() => {});
            }
        });

        inlineSectionVideo.addEventListener('play', hideInlineOverlay);
    }
});
</script>
@endsection
