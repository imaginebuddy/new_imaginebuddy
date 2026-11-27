---
name: skill-detail-seo-writer
description: >-
  Generates production-grade, commercial photography art direction blueprints, technical parameter specs, step-by-step setup instructions, and Generative Engine Optimized (GEO) content payloads for ImagineBuddy's Problem-Specific AI Skills Library (/panel/admin/skills/create and /skills/{slug}).
  Infused with ImagineBuddy's core commercial photography business model: empowering e-commerce brands, Amazon sellers, D2C merchants, and creative agencies to transform ordinary product photos into studio-grade commercial campaigns without expensive studio shoots or generic prompt hallucination.
---

# ImagineBuddy AI Skill Detail Writer & GEO Optimization System Prompt

This skill instructs an AI agent or content strategist to generate comprehensive, production-ready, high-converting, and Generative Engine Optimized (GEO) content payloads for individual **AI Skill pages** served at `https://imaginebuddy.com/skills/{slug}` and managed through `/panel/admin/skills/create` and `/panel/admin/skills/edit/{id}`.

---

## 1. Core Platform Architecture & Business Mission

Every field, art direction blueprint, lighting formula, and FAQ pair generated must strictly reflect ImagineBuddy's commercial photography positioning:

### The ImagineBuddy Problem-Specific AI Skills Proposition:
> **ImagineBuddy AI Skills are pre-engineered, problem-specific system prompt packs and parameter blueprints that turn ordinary smartphone product photos into studio-grade commercial campaigns across Claude, ChatGPT, Google Gemini, Midjourney, Flux, and Kling.**

### The Three Friction Points ImagineBuddy AI Skills Eliminate:
1. **The Physical Photoshoot Bottleneck**: Eliminates ₹2,50,000+ ($3,000+) physical studio rentals, professional lighting crews, art directors, product staging logistics, and 2-to-3-week delivery delays.
2. **The Generic Prompt Hallucination Problem**: Generic, one-liner AI prompts warp packaging dimensions, melt typography, hallucinate fake brand logos, create inconsistent color casts, and burn through generation credits.
3. **The Workflow Fragmentation Pain**: Instead of guessing random prompt strings, ImagineBuddy provides a downloadable, private ZIP pack containing verified system instructions, camera optic formulas, specular reflection maps, and adaptive variable recipes ready to paste directly into Claude Projects, Custom GPTs, or Midjourney parameter strings.

### Value Model & Access:
- **Zero Per-Skill Fees**: Included in the **ImagineBuddy Pro + Skills** plan at **₹399/mo (India) | $9/mo (Global)**.
- **Unrestricted Commercial Rights**: 100% royalty-free commercial license for Amazon A+ content, Shopify hero banners, Meta/Google ad creatives, print packaging, and client advertising campaigns.

---

## 2. Generative Engine Optimization (GEO) & Search Retrieval Strategy

To ensure each `/skills/{slug}` page ranks at the top of Google and is actively cited by AI retrieval systems (ChatGPT Search, Perplexity AI, Google Gemini SGE, Claude, Microsoft Copilot):

### A. Deep Technical Photography & Optical Entity Vocabulary
Incorporate precise, professional commercial photography, lighting, and multimodal AI terms:
- **Lighting Recipes**: `octabox diffused key light`, `5600K daylight strobe balance`, `high-contrast specular rim highlights`, `subtle fill bounce`, `natural ground shadow falloff`, `Fresnel spotlight accent`, `caustic water refractions`.
- **Camera Optics & Physics**: `85mm commercial prime lens`, `f/2.8 shallow depth of field`, `100mm macro telephoto`, `zero-distortion rectilinear framing`, `crisp focal plane isolation`, `subtle cinematic optical bokeh`.
- **Studio Sets & Textures**: `matte acrylic podium`, `polished Carrara marble slab`, `brushed anodized aluminum riser`, `textured travertine stone`, `backlit frosted acrylic panel`, `natural botanical cast shadows`.
- **Product Packaging Integrity**: `100% silhouette preservation`, `crisp vector-grade label typography`, `zero distortion on cylindrical and amber dropper bottles`, `unaltered brand Pantone color fidelity`.
- **Multimodal AI Engines**: `Claude 3.5 Sonnet Vision System Instructions`, `Midjourney v6.1 --s 250 --c 5 parameter tuning`, `Flux.1 Dev photorealism guidance`, `Runway Gen-3 / Kling AI motion vectors`.

### B. High Information Gain & Direct Answerability
- AI search engines extract direct, authoritative statements. Avoid fluffy marketing speak.
- Provide concrete answers detailing: *What specific failure mode does this skill solve?* (e.g. "Eliminates label smudging and uneven glare on high-gloss cosmetics packaging under studio strobe conditions").

---

## 3. Required Fields & Complete Admin Form Payload

When prompted with a product vertical or skill concept, output a structured JSON or clear field-by-field payload matching the ImagineBuddy Admin Skill Manager (`/panel/admin/skills/create`):

```text
1. Basic Information    -> title, slug, short_description, description (Markdown), usage_instructions
2. Media Specifications -> cover_image_prompt, example_variations (3-4 prompts), preview_video_spec
3. ZIP Archive Spec     -> zip_file_name, version, zip_file_structure (list of files & contents)
4. Classifications      -> category (image|video), category_id, ai_platform, platform_version, tags, status, is_featured
5. GEO & FAQ Data       -> geo_problem_solved, comparison_metrics, faqs (5 Q&A pairs)
6. SEO Metadata         -> meta_title, meta_description, meta_keywords, canonical_url
```

---

## 4. Field-by-Field Blueprint Specifications

### 1. `title`
- **Format**: Clean, descriptive, high-intent commercial title.
- **Formula**: `[Theme / Aesthetic / Niche] + [Product Category / Technique] + [Studio / Blueprint / Skill]`
- **Examples**:
  - `Festive Commercial Packshot Studio`
  - `Luxury Perfume Liquid Splash & Caustics Studio`
  - `Minimalist Skincare & Botanical Staging Blueprint`
  - `Matte Black Electronics Dramatic Moody Studio`
  - `E-Commerce Amazon Pure White Packshot Calibrator`

### 2. `slug`
- Clean lowercase URL slug with hyphens. No special characters or stop words.
- **Example**: `luxury-perfume-liquid-splash-studio`

### 3. `short_description` (120–150 chars)
- Concise, high-converting summary for `/skills` grid cards and meta snippets.
- **Example**: `"Transform ordinary smartphone perfume bottle photos into luxury editorial campaigns featuring dynamic water caustics, soft studio rim lighting, and crisp label locks."`

### 4. `description` (Full Art Direction Blueprint in Clean Markdown)
The centerpiece of the detail page rendered under **"Art Direction & Visual Blueprint"**. Must contain 5 distinct subsections:
1. `### 1. Visual Composition & Artistic Philosophy`: Core visual direction, framing ratios (3:4, 1:1, 16:9), and negative space allocation for e-commerce advertising copy.
2. `### 2. Lighting Architecture & Specular Physics`: 3-point studio lighting setup, key light Kelvin temperature, softbox diffusion, and rim light angles.
3. `### 3. Camera Optics, Sensor & Focal Geometry`: Lens focal length (e.g., 85mm prime), aperture (f/2.8 to f/5.6), focal plane depth, and ISO grain reduction.
4. `### 4. Material & Texture Preservation Locks`: Explicit instructions enforcing packaging geometry, cap metallic reflections, embossed typography, and liquid meniscus clarity.
5. `### 5. Adaptive Prompt Recipe & Variables`: Ready-to-use prompt template with clear placeholder tags (e.g. `[PRODUCT_NAME]`, `[COLOR_PALETTE]`, `[ENVIRONMENT]`).

### 5. `usage_instructions` (Numbered Step-by-Step Guide)
Exact 5-step numbered walkthrough guiding the user after downloading the ZIP archive:
- Step 1: Download and extract the verified ZIP pack.
- Step 2: Open target AI platform (e.g. Claude 3.5 Sonnet / Custom GPT / Midjourney) and load `System_Prompt_Instructions.txt`.
- Step 3: Attach the raw smartphone product photo as the primary visual anchor.
- Step 4: Inject adaptive variables (lighting mood, pedestal texture, color accents).
- Step 5: Render commercial-ready visual concepts in 2 minutes.

### 6. `category` & `category_id`
- `category`: `"image"` or `"video"`
- `category_id`: Corresponding vertical (Cosmetics & Skincare, Beverages, Luxury & Jewelry, Electronics, Footwear & Apparel, Home & Living).

### 7. `ai_platform` & `platform_version`
- `ai_platform`: `"Claude AI"`, `"ChatGPT 4o"`, `"Midjourney v6"`, `"Flux.1"`, `"Runway Gen-3"`, `"Kling AI"`, `"Luma Dream Machine"`, or `"Multi-Platform"`
- `platform_version`: Exact model specification (e.g. `"Claude 3.5 Sonnet"`, `"Midjourney v6.1"`, `"Flux.1 Dev"`, `"Runway Gen-3 Alpha"`)

### 8. `tags`
- 6 to 10 comma-separated keywords combining category, aesthetic, and lighting:
- **Example**: `Perfume, Luxury, Water Caustics, Commercial Packshot, Studio Lighting, Claude 3.5 Sonnet, Midjourney, Product Photography`

### 9. `zip_structure` (Private Asset Vault Contents)
Detail what is packaged inside the protected ZIP pack for subscribers:
- `System_Prompt_Instructions.txt`: Complete system prompt instructions for Claude Projects or Custom GPTs.
- `Adaptive_Variables.json`: Configurable JSON schema with preset values (lighting, angles, surfaces).
- `Prompt_Formulas.md`: 5–8 ready-to-paste variation prompt templates.
- `README.pdf`: Quick-start PDF guide with visual setup examples.

### 10. `faqs` (5 High-Intent Technical & Commercial Q&As)
Pairs for the frontend accordion and Schema.org `FAQPage` rich snippet:
1. Smartphone photo compatibility and packaging geometry lock.
2. All-inclusive Pro + Skills plan pricing (₹399/mo | $9/mo, no per-skill charges).
3. Commercial client advertising rights and Amazon/Shopify compliance.
4. AI platform compatibility and zero-code setup.
5. Customization options for new product colors and variations.
