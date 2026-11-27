@extends('layouts.app')

@php
  $siteTitle = config('settings.title') ?: config('app.name', 'ImagineBuddy');
  $tags = $skill->tags_array;
  $platformName = $skill->primary_platform ?: $skill->ai_platform;
  $skillTitleFull = $skill->title . ' AI Skill (' . $platformName . ') | ImagineBuddy';
  $skillDescFull = 'Download the ' . $skill->title . ' AI Skill for ' . $platformName . '. ' . Str::limit(strip_tags($skill->short_description), 135) . ' Included in ImagineBuddy Pro + Skills (₹399/mo).';
  $defaultSetupSteps = [
    '<b>Download Skill:</b> Download the verified **' . $skill->title . '** from ImagineBuddy and extract its contents.',
    '<b>Add It to Your AI Assistant:</b> Open Claude, ChatGPT, or Google Gemini. Upload or paste the `SKILL.md` with supporting reference files or complete .zip file into the platform\'s Skill creation or configuration section, following its supported setup process.',
    '<b>Upload Your Product Photo:</b> Start a new chat, upload your product image, and describe what you want to create.',
    '<b>Get Ready-to-Use AI Prompts:</b> Skill analyses your product, colours, category, and visual identity to develop relevant creative concepts and detailed prompts, including advertising headlines, visual direction, and layouts.',
    '<b>Generate Your Creatives:</b> Copy the generated prompt, upload your product photo to your preferred AI image or video generator, and create your visuals.'
  ];

  $setupSteps = [];
  $hasCustomInstructions = !empty(trim($skill->usage_instructions ?? ''));

  // Detect and migrate legacy seeded instructions so all skills display the new standard format
  if ($hasCustomInstructions && (
      str_contains($skill->usage_instructions, 'System_Prompt_Instructions.txt') ||
      str_contains($skill->usage_instructions, 'Input your product details and run the workflow') ||
      str_contains($skill->usage_instructions, 'Amazon A+ Content & Brand Store Visual Architect ZIP file')
  )) {
      $hasCustomInstructions = false;
  }

  if ($hasCustomInstructions) {
      $rawSteps = preg_split('/\r\n|\r|\n/', trim($skill->usage_instructions));
      foreach ($rawSteps as $rawStep) {
          $clean = trim($rawStep);
          if (!empty($clean)) {
              // Dynamically replace **TITLE** placeholder if pasted by admin
              $clean = str_ireplace('**TITLE**', '**' . $skill->title . '**', $clean);
              // Strip redundant leading "Step 1:", "Step 1 -", "1.", "1)", "* ", "- " if present so <ol> numbers it cleanly
              $stripped = preg_replace('/^(?:Step\s*\d+\s*[:\.\-]\s*|\d+[\.\)]\s*|[\*\-]\s*)/i', '', $clean);
              $setupSteps[] = !empty(trim($stripped)) ? trim($stripped) : $clean;
          }
      }
  }

  if (empty($setupSteps)) {
      $setupSteps = $defaultSetupSteps;
  }
@endphp

@section('title', $skillTitleFull)
@section('title_override', $skillTitleFull)
@section('description_override', $skillDescFull)
@section('canonical_override', url('/skills/' . $skill->slug))
@if (!empty($skill->tags))
@section('keywords_custom', $skill->tags . ',')
@endif

@section('css')
@include('default.skills.partials.card_styles')
<style type="text/css">
.skill-hero-media {
    border-radius: 1.25rem;
    overflow: hidden;
    background-color: #0b0f17;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}
.skill-gallery-thumb-item {
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}
.skill-gallery-thumb-item:hover {
    transform: translateY(-2px);
    border-color: #00d690 !important;
}
.skill-gallery-thumb-item.ring-2 {
    border-color: #00d690 !important;
    box-shadow: 0 0 0 2px rgba(0, 214, 144, 0.45);
}
.sidebar-sticky {
    top: 96px;
    z-index: 10;
}
.table-comparison th, .table-comparison td {
    padding: 1rem 0.85rem;
    vertical-align: middle;
}
.prose-skill p {
    margin-bottom: 1rem;
}
.prose-skill ul, .prose-skill ol {
    padding-left: 1.5rem;
    margin-bottom: 1.25rem;
}
.prose-skill li {
    margin-bottom: 0.4rem;
}
.prose-skill h3 {
    margin-top: 1.75rem;
    margin-bottom: 0.75rem;
    font-size: 1.25rem;
    font-weight: 700;
}

/* Dark Theme Enhancements for Skills Detail Page */
[data-bs-theme="dark"] .card.bg-body,
[data-theme="dark"] .card.bg-body,
body.dark-mode .card.bg-body {
    background-color: #0d131f !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .sidebar-sticky .bg-body-secondary,
[data-theme="dark"] .sidebar-sticky .bg-body-secondary,
body.dark-mode .sidebar-sticky .bg-body-secondary {
    background-color: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .table-comparison,
[data-theme="dark"] .table-comparison,
body.dark-mode .table-comparison {
    color: #e2e8f0;
    border-color: rgba(255, 255, 255, 0.1);
}

[data-bs-theme="dark"] .table-comparison thead th,
[data-theme="dark"] .table-comparison thead th,
body.dark-mode .table-comparison thead th {
    background-color: rgba(255, 255, 255, 0.05) !important;
    color: #f8fafc !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}

[data-bs-theme="dark"] .table-comparison tbody td,
[data-theme="dark"] .table-comparison tbody td,
body.dark-mode .table-comparison tbody td {
    border-color: rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .table-comparison .table-success,
[data-theme="dark"] .table-comparison .table-success,
body.dark-mode .table-comparison .table-success {
    background-color: rgba(0, 214, 144, 0.12) !important;
    color: #34d399 !important;
    border-color: rgba(16, 185, 129, 0.25) !important;
}

[data-bs-theme="dark"] .accordion-button,
[data-theme="dark"] .accordion-button,
body.dark-mode .accordion-button {
    background-color: rgba(255, 255, 255, 0.04) !important;
    color: #f8fafc !important;
}

[data-bs-theme="dark"] .accordion-button:not(.collapsed),
[data-theme="dark"] .accordion-button:not(.collapsed),
body.dark-mode .accordion-button:not(.collapsed) {
    background-color: rgba(0, 214, 144, 0.1) !important;
    color: #00d690 !important;
}

[data-bs-theme="dark"] .accordion-item,
[data-theme="dark"] .accordion-item,
body.dark-mode .accordion-item {
    background-color: rgba(255, 255, 255, 0.02) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .accordion-body,
[data-theme="dark"] .accordion-body,
body.dark-mode .accordion-body {
    color: #94a3b8 !important;
}

[data-bs-theme="dark"] .prose-skill,
[data-theme="dark"] .prose-skill,
body.dark-mode .prose-skill {
    color: #cbd5e1;
}

[data-bs-theme="dark"] .prose-skill strong,
[data-theme="dark"] .prose-skill strong,
body.dark-mode .prose-skill strong {
    color: #f8fafc;
}

[data-bs-theme="dark"] .prose-skill h3,
[data-theme="dark"] .prose-skill h3,
body.dark-mode .prose-skill h3 {
    color: #ffffff;
}

[data-bs-theme="dark"] a.badge.bg-body-tertiary,
[data-theme="dark"] a.badge.bg-body-tertiary,
body.dark-mode a.badge.bg-body-tertiary {
    background-color: rgba(255, 255, 255, 0.06) !important;
    color: #94a3b8 !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}

[data-bs-theme="dark"] a.badge.bg-body-tertiary:hover,
[data-theme="dark"] a.badge.bg-body-tertiary:hover,
body.dark-mode a.badge.bg-body-tertiary:hover {
    background-color: rgba(0, 214, 144, 0.15) !important;
    color: #00d690 !important;
    border-color: rgba(0, 214, 144, 0.3) !important;
}

/* Mobile Responsive Optimization for Detail Page */
@media (max-width: 768px) {
    .table-comparison {
        min-width: 560px;
    }
}
</style>

<!-- Structured Data JSON-LD for Search Engines & AI Answer Engines (GEO) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "SoftwareApplication",
      "name": "{{ addslashes($skill->title) }} — ImagineBuddy AI Skill",
      "applicationCategory": "DesignApplication",
      "operatingSystem": "Web, Claude, Google Gemini, Midjourney, Flux, Runway",
      "description": "{{ addslashes(strip_tags($skill->short_description)) }}",
      "publisher": {
        "@type": "Organization",
        "name": "ImagineBuddy",
        "url": "https://imaginebuddy.com"
      },
      "offers": {
        "@type": "Offer",
        "price": "{{ $isIndia ? '399' : '9' }}",
        "priceCurrency": "{{ $curr['code'] }}",
        "availability": "https://schema.org/InStock",
        "url": "{{ url('/pricing') }}"
      }
    },
    {
      "@type": "HowTo",
      "name": "How to Use the {{ addslashes($skill->title) }} AI Skill",
      "step": [
        @foreach($setupSteps as $index => $step)
        {
          "@type": "HowToStep",
          "position": {{ $index + 1 }},
          "text": "{{ addslashes(strip_tags(\Illuminate\Support\Str::inlineMarkdown($step))) }}"
        }@if(!$loop->last),@endif
        @endforeach
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can I use raw smartphone photos of my product with this AI Skill?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes! The {{ addslashes($skill->title) }} AI Skill is specifically calibrated to transform raw, unedited smartphone captures into studio-grade commercial photography while locking your packaging geometry and label typography."
          }
        },
        {
          "@type": "Question",
          "name": "Do I have to pay per individual skill download?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. ImagineBuddy never charges per-skill fees. Under our flat ₹399/mo plan, you unlock unlimited on-demand access to download any problem-specific AI Skill ZIP in our library whenever you need it."
          }
        },
        {
          "@type": "Question",
          "name": "Are commercial client advertising rights included?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. 100% royalty-free commercial rights are included with your ImagineBuddy subscription for use in client campaigns, social media advertisements, Shopify stores, and Amazon A+ content."
          }
        },
        {
          "@type": "Question",
          "name": "What software or tools do I need to run this skill?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "This skill is optimized for {{ addslashes($platformName) }}. The included ZIP contains exact system prompt instructions and parameter recipes that you can paste directly into your project instructions without complex setups."
          }
        }
      ]
    }
  ]
}
</script>
@endsection

@section('content')
<div class="py-4 border-bottom bg-body-tertiary">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-reset">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('skills') }}" class="text-reset">Skills Library</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ url('skills?type=' . $skill->category) }}" class="text-reset">
                        {{ $skill->category === 'video' ? 'Video Skills' : 'Image Skills' }}
                    </a>
                </li>
                <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 320px;">
                    {{ $skill->title }}
                </li>
            </ol>
        </nav>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Left Main Column: Showcase & Guides -->
            <div class="col-lg-8">
                <h1 class="display-6 fw-bold mb-3 title-custom" style="font-size: calc(1.5rem + 1.2vw); letter-spacing: -0.5px;">
                    {{ $skill->title }}
                </h1>

                <!-- Example Media Showcase Gallery -->
                @include('default.skills.partials.media_gallery', ['skill' => $skill, 'mode' => 'detail'])

                <p class="lead text-muted mb-4" style="line-height: 1.6;">
                    {{ $skill->short_description }}
                </p>

                <!-- GEO Section 1: Direct Problem Answer Block -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-body border-start border-4 border-primary">
                    <h2 class="h4 fw-bold mb-3 title-custom">
                        <i class="bi bi-patch-question-fill me-2 text-primary"></i>What Problem Does the {{ $skill->title }} AI Skill Solve?
                    </h2>
                    <p class="mb-0 text-body" style="line-height: 1.8; font-size: 1.05rem;">
                        Generic AI image prompts frequently hallucinate packaging typography, warp delicate logo geometry, and produce noisy or cartoonish lighting reflections. The <strong>{{ $skill->title }} AI Skill</strong> provides a calibrated, multi-stage art direction framework for <strong>{{ $platformName }}</strong> that strictly locks your product's real-world geometry, focal plane, and specular highlights. D2C brands, Amazon sellers, and agencies can now bypass ₹2,50,000+ commercial physical studio shoots and generate consistent, broadcast-ready product campaigns in under 2 minutes.
                    </p>
                </div>

                <!-- GEO Section 2: Art Direction & Visual Blueprint (Clean Markdown Render) -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-body">
                    <h2 class="h4 fw-bold mb-3 title-custom">
                        <i class="bi bi-palette me-2 text-primary"></i>Art Direction &amp; Visual Blueprint
                    </h2>
                    <div class="text-body prose-skill" style="line-height: 1.8; font-size: 1.02rem;">
                        {!! \Illuminate\Support\Str::markdown($skill->description) !!}
                    </div>
                </div>

                <!-- GEO Section 4: Step-by-Step Setup Instructions -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-body">
                    <h2 class="h4 fw-bold mb-3 title-custom">
                        <i class="bi bi-gear-wide-connected me-2 text-success"></i>How to Use This Skill in {{ $platformName }} (Step-by-Step)
                    </h2>
                    <ol class="mb-0 text-body ps-3" style="line-height: 1.9; font-size: 1.02rem;">
                        @foreach ($setupSteps as $step)
                            <li class="mb-2">
                                @if (\Illuminate\Support\Str::contains($step, ['**', '<b>', '<strong>', '`', '<code>']))
                                    {!! \Illuminate\Support\Str::inlineMarkdown($step) !!}
                                @else
                                    <strong>{{ $step }}</strong>
                                @endif
                            </li>
                        @endforeach
                    </ol>

                    <div class="mt-4 pt-3 border-top text-muted small" style="line-height: 1.6;">
                        <i class="bi bi-stars text-primary me-1"></i>
                        Works with tools like Nano Banana, GPT Image, Higgsfield, Seedance, Kling, and other compatible AI models. <strong>One product photo. Endless creative possibilities.</strong>
                    </div>
                </div>

                <!-- GEO Section 5: Comparison Table -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-body">
                    <h2 class="h4 fw-bold mb-3 title-custom">
                        <i class="bi bi-bar-chart-steps me-2 text-primary"></i>Comparison: Physical Studio vs. Generic Prompts vs. ImagineBuddy Skill
                    </h2>
                    <div class="table-responsive">
                        <table class="table table-bordered table-comparison mb-0 text-start align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 25%;">Evaluation Metric</th>
                                    <th scope="col" style="width: 25%;">Physical Studio Shoot</th>
                                    <th scope="col" style="width: 25%;">Generic Web Prompts</th>
                                    <th scope="col" style="width: 25%;" class="table-success text-success fw-bold">ImagineBuddy AI Skill</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <tr>
                                    <td class="fw-bold">Cost per Campaign</td>
                                    <td class="text-muted">₹2,50,000+ (Equipment, studio space &amp; crew)</td>
                                    <td class="text-muted">$20/mo generic AI subscription</td>
                                    <td class="table-success fw-bold text-success">₹399/mo (All Skills Included)</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Turnaround Time</td>
                                    <td class="text-muted">2 to 3 weeks scheduling &amp; editing</td>
                                    <td class="text-muted">15–30 mins trial &amp; error</td>
                                    <td class="table-success fw-bold text-success">2 Minutes Instant Render</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">SKU &amp; Label Consistency</td>
                                    <td class="text-muted">High (Requires reshoots for new SKUs)</td>
                                    <td class="text-muted">Poor (Melted text &amp; warped geometry)</td>
                                    <td class="table-success fw-bold text-success">100% Geometry &amp; Label Lock</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Commercial Ad Readiness</td>
                                    <td class="text-muted">High (Limited output variations)</td>
                                    <td class="text-muted">Low (Artifacts unsuited for ads)</td>
                                    <td class="table-success fw-bold text-success">100% Commercial Ad Ready</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- GEO Section 6: Problem-Specific FAQ Accordion -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 bg-body">
                    <h2 class="h4 fw-bold mb-4 title-custom">
                        <i class="bi bi-question-circle me-2 text-primary"></i>Frequently Asked Questions
                    </h2>
                    <div class="accordion" id="skillFaqAccordion">
                        <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm overflow-hidden">
                            <h3 class="accordion-header" id="faqHeadingOne">
                                <button class="accordion-button fw-bold collapsed bg-body-tertiary" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne" aria-expanded="false" aria-controls="faqCollapseOne">
                                    Can I use raw smartphone photos of my product with this AI Skill?
                                </button>
                            </h3>
                            <div id="faqCollapseOne" class="accordion-collapse collapse" aria-labelledby="faqHeadingOne" data-bs-parent="#skillFaqAccordion">
                                <div class="accordion-body text-muted small" style="line-height: 1.7;">
                                    Yes! The {{ $skill->title }} AI Skill is specifically calibrated to take ordinary smartphone photos taken against simple backgrounds and apply studio lighting recipes, camera depth, and calibrated reflections while locking your packaging geometry.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm overflow-hidden">
                            <h3 class="accordion-header" id="faqHeadingTwo">
                                <button class="accordion-button fw-bold collapsed bg-body-tertiary" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                                    Do I have to pay per individual skill download?
                                </button>
                            </h3>
                            <div id="faqCollapseTwo" class="accordion-collapse collapse" aria-labelledby="faqHeadingTwo" data-bs-parent="#skillFaqAccordion">
                                <div class="accordion-body text-muted small" style="line-height: 1.7;">
                                    No. ImagineBuddy never sells individual skills a-la-carte. Under the Pro Photography + AI Skills Access plan ({{ $isIndia ? '₹399/mo' : '$9/mo' }}), you receive unlimited on-demand access to download any problem-specific AI Skill ZIP in our library.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm overflow-hidden">
                            <h3 class="accordion-header" id="faqHeadingThree">
                                <button class="accordion-button fw-bold collapsed bg-body-tertiary" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree" aria-expanded="false" aria-controls="faqCollapseThree">
                                    Are commercial client advertising rights included?
                                </button>
                            </h3>
                            <div id="faqCollapseThree" class="accordion-collapse collapse" aria-labelledby="faqHeadingThree" data-bs-parent="#skillFaqAccordion">
                                <div class="accordion-body text-muted small" style="line-height: 1.7;">
                                    Yes. 100% royalty-free commercial rights are included with your active ImagineBuddy subscription for use in client campaigns, social media ads, Shopify storefronts, print packaging, and Amazon A+ listings.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 rounded-3 shadow-sm overflow-hidden">
                            <h3 class="accordion-header" id="faqHeadingFour">
                                <button class="accordion-button fw-bold collapsed bg-body-tertiary" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour" aria-expanded="false" aria-controls="faqCollapseFour">
                                    What software or subscriptions do I need to run this skill?
                                </button>
                            </h3>
                            <div id="faqCollapseFour" class="accordion-collapse collapse" aria-labelledby="faqHeadingFour" data-bs-parent="#skillFaqAccordion">
                                <div class="accordion-body text-muted small" style="line-height: 1.7;">
                                    This skill is engineered for {{ $platformName }}. The downloaded ZIP archive provides verified instructions that you can paste into Claude Projects, Custom GPTs, Gemini, or Midjourney parameter strings.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Conversion Stack (Archive Specs, Unlock Card, Native DFY Fallback) -->
            <div class="col-lg-4">
                <div class="position-sticky sidebar-sticky">
                    
                    <!-- 1. Top Box: Skill Pack Archive Metadata -->
                    <div class="card border-0 shadow-custom rounded-4 p-4 mb-4 bg-body text-start border-top border-4 border-success">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">Skill Pack Archive</h5>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 small fw-bold">Verified Studio Pack</span>
                        </div>
                        <p class="text-muted small mb-3">Includes ready-to-paste system instructions, camera parameter syntax, and prompt recipes.</p>

                        <div class="bg-body-secondary p-3 rounded-3 mb-4 small">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Pack Version:</span>
                                <strong>v{{ $skill->version }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Archive Size:</span>
                                <strong>{{ $skill->formatted_file_size }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">License:</span>
                                <strong class="text-success"><i class="bi bi-check2"></i> 100% Commercial Rights</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Format:</span>
                                <strong>Individual Problem ZIP Archive</strong>
                            </div>
                        </div>

                        <!-- 2. Middle Box: Primary SaaS Unlock Card -->
                        @if ($canDownload)
                            <a href="{{ url('skills/' . $skill->slug . '/download') }}" class="btn btn-success btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm d-flex align-items-center justify-content-center">
                                <i class="bi bi-cloud-arrow-down-fill me-2 fs-5"></i> Download Pack ZIP
                            </a>
                            <small class="text-muted text-center d-block mt-2">
                                <i class="bi bi-shield-check text-success me-1"></i> Verified subscriber entitlement.
                            </small>
                        @else
                            <div class="text-center p-4 rounded-3 bg-dark text-white mb-3">
                                <i class="bi bi-lock-fill fs-3 text-warning d-block mb-2"></i>
                                <div class="fw-bold fs-5 mb-1">Pro + Skills Plan Required</div>
                                <div class="text-white-50 small mb-3" style="line-height: 1.5;">
                                    Download this Skill ZIP immediately + unlock unlimited on-demand access to all problem-specific Image &amp; Video Skills. No per-skill charges.
                                </div>
                                <div class="fs-4 fw-bold text-white mb-3">
                                    {{ $isIndia ? '₹399 / month (Incl. GST)' : '$9 / month' }}
                                </div>
                                <a href="{{ url('pricing?upgrade=skills&plan=pro_skills_399') }}" class="btn btn-warning w-100 rounded-pill py-2.5 fw-bold text-dark shadow-sm">
                                    Unlock All Skills — {{ $isIndia ? '₹399/mo' : '$9/mo' }}
                                </a>
                            </div>
                            <small class="text-muted text-center d-block">
                                <i class="bi bi-arrow-repeat me-1 text-success"></i> Cancel anytime with one click.
                            </small>
                        @endif
                    </div>

                    <!-- 3. New Bottom Card: Native "Hire Us" DFY Fallback Card -->
                    <div class="card rounded-4 mb-4 text-start position-relative overflow-hidden shadow-sm" style="padding: 1.75rem !important; background: linear-gradient(145deg, #062e24 0%, #064e3b 100%); border: 1px solid rgba(16, 185, 129, 0.35);">
                        <div class="d-flex align-items-center mb-3">
                            <span class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(16, 185, 129, 0.22); border: 1px solid rgba(16, 185, 129, 0.45); width: fit-content;">
                                <i class="bi bi-briefcase-fill" style="color: #34d399; font-size: 0.78rem;"></i>
                                <span class="text-white fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em; line-height: 1;">DONE-FOR-YOU STUDIO</span>
                            </span>
                        </div>
                        <h5 class="fw-bold text-white mb-2 fs-5">Want Us to Create This For You?</h5>
                        <p class="text-white text-opacity-75 small mb-4" style="line-height: 1.65; font-size: 0.88rem;">
                            Don't have {{ $platformName }} or time to render? Send us 1 product photo—our studio delivers this exact commercial output in 48 hours.
                        </p>
                        <a href="{{ url('hire?skill=' . $skill->slug) }}" class="btn btn-outline-light w-100 rounded-pill py-2.5 fw-bold text-nowrap d-flex align-items-center justify-content-center gap-1 shadow-sm" style="border-color: rgba(255, 255, 255, 0.55); font-size: 0.9rem;">
                            Explore Studio Packages &rarr;
                        </a>
                    </div>

                    <!-- Technical Specifications -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-body">
                        <h6 class="fw-bold mb-3 title-custom"><i class="bi bi-cpu me-2 text-primary"></i>Technical Specifications</h6>
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2.5 small">
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Primary Platform:</span>
                                <strong class="text-body">{{ $platformName }}</strong>
                            </li>
                            @if ($skill->platform_version)
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">Target Model:</span>
                                    <strong class="text-body">{{ $skill->platform_version }}</strong>
                                </li>
                            @endif
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Category:</span>
                                <strong class="text-body">{{ ucfirst($skill->category) }} Skill</strong>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Total Downloads:</span>
                                <strong class="text-body">{{ number_format($skill->downloads_count) }}</strong>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted">Last Updated:</span>
                                <strong class="text-body">{{ $skill->updated_at?->format('M d, Y') }}</strong>
                            </li>
                        </ul>
                    </div>

                    <!-- Tags -->
                    @if (!empty($tags))
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-body">
                            <h6 class="fw-bold mb-3 title-custom"><i class="bi bi-tags me-2 text-primary"></i>Tags &amp; Keywords</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($tags as $t)
                                    <a href="{{ url('skills?tag=' . urlencode($t)) }}" class="badge bg-body-tertiary text-muted border text-decoration-none px-2.5 py-1.5 small">
                                        #{{ $t }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Related Skills -->
        @if ($relatedSkills->count() > 0)
            <div class="pt-5 mt-5 border-top">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0 title-custom">Related AI Skills</h3>
                    <a href="{{ url('skills?type=' . $skill->category) }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                        View All {{ ucfirst($skill->category) }} Skills <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach ($relatedSkills as $rel)
                        @include('default.skills.partials.card', [
                            'skill' => $rel, 
                            'canDownload' => $canDownload,
                            'wrapperClass' => 'col d-flex flex-column'
                        ])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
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
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('quickViewModal');
    let quickViewModal = null;
    if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        quickViewModal = new bootstrap.Modal(modalEl);
    }
    const modalContent = document.getElementById('quickViewModalContent');

    // Quick View Modal
    document.querySelectorAll('.quick-view-btn').forEach(btn => {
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

    // Share Skill Link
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

    // Favorite / Like Counter Toggle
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

    // Initialize uncropped detail gallery media
    if (typeof window.initSkillDetailMedia === 'function') {
        window.initSkillDetailMedia(document);
    }

    // Sync Detail Gallery Carousel when GLightbox closes
    if (window.globalLightbox) {
        window.globalLightbox.on('close', function() {
            var activeIndex = window.globalLightbox.index;
            if (typeof activeIndex === 'number') {
                var thumb = document.querySelector('.skill-detail-gallery .skill-gallery-thumb-item[data-target-index="' + activeIndex + '"]');
                if (thumb && !thumb.classList.contains('active-thumb')) {
                    $(thumb).trigger('click');
                }
            }
        });
    }
});
</script>
@endsection
