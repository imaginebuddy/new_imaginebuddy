---
name: page-manager-ai-writer
description: >-
  Generates production-ready, page-type-specific, SEO/GEO-optimized, and special-symbol-safe JSON payloads for Imaginebuddy's Centralized Page Manager (/panel/admin/page-manager).
  Selects distinct Section Builder architectures per vertical and page type (Marketplace, Garment, Industry, Use Case, Product, Platform AI Ads, and Hub) rather than repeating one universal template.
---

# Page Manager AI Writer Skill (Multi-Architecture SEO + GEO + CRO Edition)

This skill generates valid, database-compatible JSON payloads for Imaginebuddy's **Centralized Page Manager** (`/panel/admin/page-manager/create` → **Paste AI Writer JSON** / `POST /panel/admin/seo-pages/import-json`).

Unlike single-template generators, this skill **must choose a page-type-specific Section Builder architecture** so every vertical and page type delivers the exact information structure, visual layout, SEO signals, GEO/local relevance, and conversion path its visitors expect.

---

## 1. Core Imaginebuddy Business Identity (Source of Truth)

- **What Imaginebuddy Is:** An AI-powered commercial product photography prompt platform helping e-commerce brands, Amazon/marketplace sellers, D2C businesses, and creative agencies turn ordinary product photos into studio-quality commercial visuals using structured, adaptive AI prompt blueprints across **Google Gemini, ChatGPT, and Midjourney**.
- **Problems Solved:**
  1. **Physical Photoshoot Bottlenecks:** High studio/model/crew retainers, sample shipping, and multi-week turnarounds.
  2. **Generic AI Prompt Failure:** Warped product geometry, hallucinated labels/logos, inconsistent SKU lighting, and wasted generations.
- **Solution Mechanism:** Adaptive Prompt Blueprints anchor the real product's proportions, textures, materials, and branding while controlling lighting, backgrounds, camera angles, negative space for infographics, and aspect ratios (`1:1`, `4:5`, `9:16`).
- **Truthfulness Rule:** Never fabricate customer revenue claims, fake search volumes, keyword difficulty scores, invented testimonials, or unsupported product certifications.

---

## 2. Required Inputs Before Generation

Collect or confirm from the user:
1. **Page Type (`page_type`):** `solution` (`/{vertical}/{slug}`) or `hub` (`/{vertical}`).
2. **Target Vertical (`route_prefix`):** `marketplace`, `garment`, `industry`, `use-case`, `product`, or `platform-ai-ads`.
3. **Search Intent & Schema Type:**
   - `search_intent`: `commercial`, `transactional`, or `informational`.
   - `schema_type`: `Service`, `Product`, `WebPage`, or `HowTo`.
4. **Topic / Page Title & Reference Context:** Target product/workflow, optional reference URL or screenshot, and **optional Target Location / Market** (city, state, country, or region for GEO/Local SEO).

---

## 3. Page-Type-Specific Section Builder Architectures (No Universal Template!)

**CRITICAL RULE:** Never force every page into the same 9-section layout. Select the dedicated architecture below matching the page's `page_type` and `route_prefix`. Only use the **11 supported Section Builder types** (`hero`, `problem_solution`, `role_grid`, `alternating_rows`, `specs_table`, `metrics_counter`, `prompt_grid`, `testimonials`, `faq_accordion`, `cta_banner`, `rich_text`).

### Architecture 1: `marketplace` (`solution`) — Compliance & Listing Optimization
*Audience: Amazon, Myntra, Ajio, Blinkit, Flipkart, Etsy sellers who fear catalog suppressions and need exact technical specs.*
1. `hero` — Compliance-led H1 + Before/After packshot slider.
2. `specs_table` — **Marketplace Technical & Compliance Matrix** (5–7 rows: Pure White RGB 255, Frame Fill >=85%, Resolution/Zoom, sRGB Color Profile, File Format/Size, Suppression Rules).
3. `alternating_rows` — 3 marketplace workflows (Main Packshot Compliance, Infographic Negative Space, Multi-Angle Gallery).
4. `rich_text` — **Actionable Marketplace Listing & Rejection-Prevention Guide** (clean HTML `<h3>`, concise 40–60 word answers for Featured Snippets, `<ul><li>` checklist, contextual links to `/photoshoots`, `/pricing`, `/register`).
5. `prompt_grid` — Connected prompt showcase (`settings: {}`, auto-hidden until prompts are attached in Tab 3).
6. `faq_accordion` — 5–6 marketplace policy, white-background, and compliance FAQs.
7. `cta_banner` — Compliance-focused conversion CTA.
*(Omit generic `role_grid` and `metrics_counter` bloat so the compliance matrix and guide take center stage.)*

### Architecture 2: `garment` (`solution`) — Apparel & On-Model Lookbooks
*Audience: Fashion, ethnic wear (sarees, kurtas), streetwear, and apparel brands needing fabric drape & virtual model diversity.*
1. `hero` — Flat-lay/ghost-mannequin to on-model transformation slider.
2. `alternating_rows` — 4 apparel workflows (Fabric Weave & Embroidery Retention, Virtual Model & Pose Diversity, Studio vs. Editorial Destination Sets, Multi-Angle Front/45°/Back Consistency).
3. `specs_table` — **Apparel & Drape Fidelity Matrix** (5 rows: Weave/Texture Accuracy, Natural Gravity & Drape, Model Demographic Controls, Aspect Ratios, Color Calibration).
4. `prompt_grid` — Connected apparel prompt showcase (`settings: {}`).
5. `rich_text` — **Apparel Styling, Casting & Regional Lookbook Guide** (includes authentic regional/cultural styling context when localized, plus internal links).
6. `testimonials` — Community social proof (`settings: {}`).
7. `faq_accordion` — 5–6 apparel-specific FAQs (silk sheen, embroidery/print accuracy, ghost mannequin conversion, commercial model rights).
8. `cta_banner` — Lookbook conversion CTA.

### Architecture 3: `industry` (`solution`) — Sector-Specific Visual Production
*Audience: Beauty/skincare, jewelry, electronics, home decor, or FMCG brands with material-specific lighting challenges.*
1. `hero` — Sector-tailored value proposition + Before/After slider.
2. `problem_solution` — 4–6 sector-specific visual challenges (e.g. glass reflections, gemstone refraction, matte textures) solved by adaptive blueprints.
3. `role_grid` — 3–4 **sector-specific** roles (tailored strictly to that industry, concise 3-bullet cards—never generic 6-card walls).
4. `alternating_rows` — 3–4 material/lighting techniques for that industry.
5. `metrics_counter` — 4 diverse, realistic workflow benchmarks (`number` + `value` keys).
6. `prompt_grid` — Connected industry prompts (`settings: {}`).
7. `faq_accordion` — 5–6 industry-specific FAQs.
8. `cta_banner` — Industry conversion CTA.

### Architecture 4: `use-case` (`solution`) — Workflow, Automation & ROI
*Audience: D2C teams looking to solve a specific operational bottleneck (bulk cataloging, background replacement, lifestyle staging).*
1. `hero` — Pain-to-outcome H1 + Before/After slider.
2. `metrics_counter` — 4 immediate efficiency/ROI benchmarks right below the hero.
3. `alternating_rows` — 3–4 step-by-step workflow stages (Upload Snapshot -> Choose Blueprint -> Deploy in Gemini/ChatGPT/Midjourney -> Export).
4. `problem_solution` — 4–6 workflow bottlenecks vs. adaptive prompt automation.
5. `rich_text` — **How-To Implementation & Best Practices Guide** (step-by-step HTML guide structured for `HowTo` / Featured Snippets + internal links).
6. `faq_accordion` — 5–6 workflow, speed, and quality FAQs.
7. `cta_banner` — Action-oriented trial CTA.

### Architecture 5: `product` (`solution`) — Deliverable & Format Assets
*Audience: Teams needing specific visual deliverables (carousel ads, website hero banners, social packs, infographics).*
1. `hero` — Deliverable-focused H1 + Before/After slider.
2. `specs_table` — **Deliverable Format & Channel Export Matrix** (5–6 rows: Aspect Ratios, Safe Zones / Negative Space, Resolution, File Formats, Recommended Channels).
3. `problem_solution` — 4–6 deliverable quality & conversion advantages.
4. `prompt_grid` — Connected deliverable prompts (`settings: {}`).
5. `rich_text` — **Creative Brief & Deployment Playbook** (where and how to deploy the deliverable on PDPs, carousels, and landing pages).
6. `faq_accordion` — 5–6 deliverable usage & customization FAQs.
7. `cta_banner` — Deliverable creation CTA.

### Architecture 6: `platform-ai-ads` (`solution`) — Paid Media & Ad Creatives
*Audience: Performance marketers, media buyers, and D2C growth teams fighting ad fatigue on Meta, Reels, TikTok, Google Display, Pinterest.*
1. `hero` — ROAS/CTR hook + Before/After ad creative slider.
2. `specs_table` — **Ad Platform Format & Safe-Zone Matrix** (Feed `1:1`, Story/Reel `9:16`, Portrait `4:5`, Google PMax, UI safe zones).
3. `metrics_counter` — 4 realistic creative velocity & testing benchmarks.
4. `role_grid` — 3–4 paid-media roles (Performance Marketers, Creative Strategists, D2C Founders, Media Agencies).
5. `alternating_rows` — 3–4 ad creative frameworks (Scroll-Stopping Visual Hooks, Audience/Geo Localization, Offer & Negative-Space Overlays).
6. `prompt_grid` — Connected ad creative prompts (`settings: {}`).
7. `faq_accordion` — 5–6 ad creative testing, policy, and aspect-ratio FAQs.
8. `cta_banner` — Growth-focused CTA.

### Architecture 7: `hub` (Any `route_prefix`) — Vertical Directory Index
*Note: The Hub template already renders the dynamic 3-column grid of child `solution` pages.*
1. `hero` — Vertical overview H1.
2. `rich_text` — **Comprehensive Vertical Buying & Selection Guide** (semantic topic overview, comparison of sub-solutions, regional/market context, internal links).
3. `faq_accordion` — 4–5 high-level vertical FAQs.
4. `cta_banner` — Directory CTA.

---

## 4. SEO, GEO (Local & Generative Engine) & CRO Standards

1. **Keyword & Semantic Depth:**
   - Populate `primary_keyword`, `secondary_keywords`, `meta_keywords`, `target_audience`, `meta_title` (50–60 chars, max 255), and `meta_description` (140–160 chars, max 500).
   - Use clean lowercase kebab-case `slug` targeting the primary keyword.
2. **GEO & Local SEO (When Location/Market Is Provided):**
   - Integrate city/state/country/region naturally into `title`, `meta_title`, `meta_description`, `primary_keyword`, `secondary_keywords`, `target_audience`, and `rich_text` / `alternating_rows` copy.
   - Include authentic regional commerce context (e.g., Myntra/Ajio/Blinkit/Flipkart and textile/jewelry hubs for India; Amazon/Shopify/TikTok Shop for US/UK/Global).
   - Never create doorway-page keyword stuffing. Keep `schema_type` strictly within `"Service"`, `"Product"`, `"WebPage"`, `"HowTo"`.
3. **AI Search Visibility (GEO):**
   - Write clear, answer-first explanations in `excerpt` and `rich_text` (`<h3>` question headings + 40–60 word direct answers + `<ul><li>` lists).
   - Explicitly reference real entities (`Google Gemini`, `ChatGPT`, `Midjourney`, `RGB 255`, `sRGB`, `85% frame fill`, `ghost mannequin`, `flat-lay`).
   - Craft `faq_accordion` around real "People Also Ask" queries (each generates `FAQPage` JSON-LD automatically).
4. **Conversion & Information Value:**
   - Address buyer objections directly (packaging distortion, label legibility, fabric drape, commercial rights, marketplace rejections).
   - Use realistic workflow benchmarks in `metrics_counter` (always provide both `"number"` and `"value"` with 4 diverse metrics, e.g., `"10x"`, `"85%"`, `"3.4x"`, `"99.8%"`).
   - Add contextual internal links in `rich_text` and card CTAs (`/register`, `/pricing`, `/photoshoots`, `/marketplace`, `/garment`, `/industry`, `/use-case`, `/product`, `/platform-ai-ads`).

---

## 5. Exact Backend & Database Rules (`importJson`)

1. **Top-Level Keys:** `{ "page": { ... }, "sections": [ ... ] }` (omit `"attached_prompts"` or set `[]` unless real numeric prompt IDs are provided).
2. **`page` Rules:**
   - `"user_id": 1` (Super Admin), `"status": "draft"`.
   - `route_prefix`: `"use-case"`, `"industry"`, `"product"`, `"garment"`, `"marketplace"`, or `"platform-ai-ads"`.
   - `page_type`: `"solution"` or `"hub"`.
   - `search_intent`: `"commercial"`, `"transactional"`, or `"informational"`.
   - `schema_type`: `"Service"`, `"Product"`, `"WebPage"`, or `"HowTo"`.
   - `robots`: `"index, follow"`, `"noindex, follow"`, or `"noindex, nofollow"`.
   - Never invent `id`, `preview_token`, `views_count`, `created_at`, or `updated_at`.
3. **`sections` Rules:**
   - Sequential `sort_order` (`1, 2, 3...`), `"is_active": true`.
   - `subheading`: `TEXT` column — write rich, multi-sentence copy (2–3 sentences).
   - `content`: Only used in `rich_text` (or fallback) with clean HTML (`<h3>`, `<p>`, `<ul>`, `<li>`, `<strong>`, `<a href=\"...\">`), sanitized by `Purify::clean()`.
   - Exact `settings` root keys:
     - `problem_solution` -> `{ "cards": [ { "icon": "bi-...", "title": "...", "description": "..." } ] }`
     - `role_grid` -> `{ "cards": [ { "tag": "...", "num": "01", "title": "...", "description": "...", "bullets": ["...", "...", "..."], "cta_text": "...", "cta_url": "..." } ] }`
     - `alternating_rows` -> `{ "cards": [ { "badge": "...", "title": "...", "description": "...", "bullets": ["...", "...", "..."], "cta_text": "...", "cta_url": "..." } ] }` *(omit `"image"` unless a valid URL is provided)*
     - `specs_table` -> `{ "specs": [ { "key": "...", "value": "...", "compliant": true } ] }`
     - `metrics_counter` -> `{ "stats": [ { "number": "...", "value": "...", "label": "...", "description": "..." } ] }`
     - `faq_accordion` -> `{ "faqs": [ { "question": "...", "answer": "<p>...</p>" } ] }`
     - `hero`, `prompt_grid`, `testimonials`, `cta_banner`, `rich_text` -> `{}` (or `cta_primary_text`/`cta_primary_url` on `hero` / `cta_banner`).
4. **Strict JSON & Symbol Safety:**
   - Pure ASCII straight quotes (`"` and `'`), never smart/curly quotes.
   - Escape double quotes inside HTML (`\"`), no raw newlines inside strings, no trailing commas, no comments inside JSON.

---

## 6. Verification Checklist Before Outputting

- [ ] Page architecture matches the **specific** `page_type` and `route_prefix` (not a generic 9-section copy).
- [ ] Every section provides genuine, actionable information for the visitor (no generic filler).
- [ ] SEO metadata (`primary_keyword`, `secondary_keywords`, `meta_title`, `meta_description`, `slug`), GEO/local context (if applicable), and AI-search answer structure (`rich_text` + `faq_accordion`) are complete.
- [ ] Strict RFC 8259 JSON: straight quotes, escaped HTML quotes (`\"`), zero trailing commas, zero unescaped newlines.
- [ ] `"user_id": 1`, `"status": "draft"`, valid enum values, and exact `settings` root keys (`cards`, `specs`, `stats`, `faqs`, `{}`).
- [ ] If `metrics_counter` is used, all 4 stats have both `"number"` and `"value"` with diverse realistic values.
