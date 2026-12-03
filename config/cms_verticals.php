<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Single Source of Truth: Section Library (Existing + Strategic Additions)
    |--------------------------------------------------------------------------
    | Every section available in the Preset Builder, Page Section Builder,
    | JSON Validator, and Dynamic Gemini Prompt Generator is defined here.
    */
    'section_library' => [
        'hero' => [
            'label' => 'Hero Block',
            'category' => 'Core Structure',
            'required' => true,
            'description' => 'Page header, H1, lead copy, CTAs & Before/After slider',
            'settings_schema' => [
                'root_key' => 'object (optional)',
                'item_fields' => ['before_label (string, optional)', 'after_label (string, optional)'],
                'default_settings' => [],
            ],
        ],
        'trust_indicators' => [
            'label' => 'Trust Indicators & Guarantees',
            'category' => 'Trust & Proof',
            'required' => false,
            'description' => 'Credibility strip with verified guarantees, licensing, and compliance assurances',
            'settings_schema' => [
                'root_key' => 'cards',
                'item_fields' => ['icon (Bootstrap icon class e.g. "bi bi-shield-check")', 'title (string)', 'description (string)'],
                'default_settings' => [
                    'cards' => [
                        ['icon' => 'bi bi-shield-check', 'title' => 'Full Commercial Rights', 'description' => 'Ready for storefronts, marketplaces, and paid ad campaigns.'],
                        ['icon' => 'bi bi-patch-check', 'title' => 'Platform Compliance Ready', 'description' => 'Engineered for RGB 255 white backgrounds and high-res zoom.'],
                        ['icon' => 'bi bi-lightning-charge', 'title' => 'Instant Turnaround', 'description' => 'Generate studio-grade visuals in minutes without sample shipping.'],
                    ],
                ],
            ],
        ],
        'problem_solution' => [
            'label' => 'Problem / Value Cards',
            'category' => 'Conversion & Evaluation',
            'required' => false,
            'description' => '3-column grid highlighting customer pain points solved or core advantages',
            'settings_schema' => [
                'root_key' => 'cards',
                'item_fields' => ['icon (Bootstrap icon class e.g. "bi bi-clock-history")', 'title (string)', 'description (string)'],
                'default_settings' => ['cards' => []],
            ],
        ],
        'process_steps' => [
            'label' => 'How It Works / Process Steps',
            'category' => 'Workflow & Education',
            'required' => false,
            'description' => 'Numbered 3-4 step visual workflow explaining how the process works end-to-end',
            'settings_schema' => [
                'root_key' => 'steps',
                'item_fields' => ['step (string e.g. "01")', 'title (string)', 'description (string)', 'icon (Bootstrap icon class, optional)'],
                'default_settings' => [
                    'steps' => [
                        ['step' => '01', 'title' => 'Upload Raw Product Photo', 'description' => 'Start with a clean smartphone or flat-lay snapshot.', 'icon' => 'bi bi-upload'],
                        ['step' => '02', 'title' => 'Select Adaptive Blueprint', 'description' => 'Choose lighting, surface, and channel aspect ratio.', 'icon' => 'bi bi-sliders'],
                        ['step' => '03', 'title' => 'Generate & Export', 'description' => 'Download high-resolution, commercial-ready visuals.', 'icon' => 'bi bi-stars'],
                    ],
                ],
            ],
        ],
        'alternating_rows' => [
            'label' => 'Alternating Feature Rows',
            'category' => 'Workflow & Education',
            'required' => false,
            'description' => 'Zig-zag image + copy feature and capability blocks with bullet points and CTAs',
            'settings_schema' => [
                'root_key' => 'cards',
                'item_fields' => ['badge (string)', 'title (string)', 'description (string)', 'bullets (array of 3 strings)', 'cta_text (string)', 'cta_url (relative path e.g. "/register")'],
                'default_settings' => ['cards' => []],
            ],
        ],
        'use_cases_grid' => [
            'label' => 'Use Cases & Applications Grid',
            'category' => 'Workflow & Education',
            'required' => false,
            'description' => 'Practical application scenarios showing how brands deploy the workflow across channels',
            'settings_schema' => [
                'root_key' => 'cards',
                'item_fields' => ['tag (uppercase string)', 'title (string)', 'description (string)', 'outcome (string, optional)', 'cta_text (string, optional)', 'cta_url (relative path, optional)'],
                'default_settings' => [
                    'cards' => [
                        ['tag' => 'PDP HERO', 'title' => 'Clean Storefront Packshots', 'description' => 'Consistent lighting and framing across every SKU.', 'outcome' => 'Higher catalog trust', 'cta_text' => 'Try Packshots', 'cta_url' => '/register'],
                    ],
                ],
            ],
        ],
        'role_grid' => [
            'label' => 'Built for Every Role Grid',
            'category' => 'Conversion & Evaluation',
            'required' => false,
            'description' => 'Audience & persona cards with numbered badges and 3-bullet takeaways',
            'settings_schema' => [
                'root_key' => 'cards',
                'item_fields' => ['tag (uppercase string)', 'num (2-digit string e.g. "01")', 'title (string)', 'description (string)', 'bullets (array of 3 short strings)'],
                'default_settings' => ['cards' => []],
            ],
        ],
        'comparison_table' => [
            'label' => 'Comparison Table (AI vs Traditional)',
            'category' => 'Conversion & Evaluation',
            'required' => false,
            'description' => 'Side-by-side evaluation table comparing ImagineBuddy against traditional studio workflows',
            'settings_schema' => [
                'root_key' => 'rows',
                'item_fields' => ['feature (string)', 'traditional (string)', 'imaginebuddy (string)'],
                'default_settings' => [
                    'rows' => [
                        ['feature' => 'Turnaround Time', 'traditional' => '7–14 days (shipping + retouching)', 'imaginebuddy' => 'Under 10 minutes'],
                        ['feature' => 'Cost Per SKU', 'traditional' => 'High studio & photographer retainers', 'imaginebuddy' => 'Up to 80% lower production cost'],
                        ['feature' => 'Catalog Consistency', 'traditional' => 'Varies across shoot dates', 'imaginebuddy' => 'Repeatable lighting & framing presets'],
                    ],
                ],
            ],
        ],
        'specs_table' => [
            'label' => 'Compliance & Specs Table',
            'category' => 'Technical & SEO',
            'required' => false,
            'description' => 'Key/value technical specifications & marketplace compliance matrix',
            'settings_schema' => [
                'root_key' => 'specs',
                'item_fields' => ['key (string)', 'value (string)', 'compliant (boolean)'],
                'default_settings' => ['specs' => []],
            ],
        ],
        'metrics_counter' => [
            'label' => 'Results & Stats Counter',
            'category' => 'Trust & Proof',
            'required' => false,
            'description' => '4-column KPI & ROI impact counters',
            'settings_schema' => [
                'root_key' => 'stats',
                'item_fields' => ['number (string e.g. "10x")', 'value (must match number)', 'label (string)', 'description (string)'],
                'default_settings' => ['stats' => []],
            ],
        ],
        'prompt_grid' => [
            'label' => 'Curated Prompts Showcase',
            'category' => 'Conversion & Evaluation',
            'required' => false,
            'description' => 'Connected prompt library cards & blueprints (populated from attached items)',
            'settings_schema' => [
                'root_key' => 'empty object {}',
                'item_fields' => [],
                'default_settings' => [],
            ],
        ],
        'testimonials' => [
            'label' => 'Client Testimonials',
            'category' => 'Trust & Proof',
            'required' => false,
            'description' => 'Social proof & customer review carousel',
            'settings_schema' => [
                'root_key' => 'empty object {}',
                'item_fields' => [],
                'default_settings' => [],
            ],
        ],
        'service_areas' => [
            'label' => 'Service Areas & GEO Coverage',
            'category' => 'Technical & SEO',
            'required' => false,
            'description' => 'Regional commerce & GEO-targeted market highlights for local/international SEO',
            'settings_schema' => [
                'root_key' => 'areas',
                'item_fields' => ['region (string e.g. "India — Mumbai & Surat")', 'market_focus (string)', 'highlights (array of 2-3 strings)'],
                'default_settings' => [
                    'areas' => [
                        ['region' => 'India D2C & Marketplaces', 'market_focus' => 'Amazon.in, Flipkart, Myntra, Ajio, Blinkit', 'highlights' => ['Ethnic & festive lookbooks', 'Quick-commerce packshots']],
                        ['region' => 'Global E-Commerce (US / UK / EU)', 'market_focus' => 'Amazon, Shopify, Etsy, Meta & TikTok Ads', 'highlights' => ['RGB 255 compliance', 'Multi-ratio ad creatives']],
                    ],
                ],
            ],
        ],
        'rich_text' => [
            'label' => 'Rich Text / Guide Block',
            'category' => 'Technical & SEO',
            'required' => false,
            'description' => 'Formatted HTML guide, checklist, or playbook using <h3>, <p>, <ul>, <li>, <strong>',
            'settings_schema' => [
                'root_key' => 'empty object {}',
                'item_fields' => [],
                'default_settings' => [],
            ],
        ],
        'faq_accordion' => [
            'label' => 'FAQ Accordion',
            'category' => 'Technical & SEO',
            'required' => false,
            'description' => 'Expandable Q&A list with automatic FAQPage JSON-LD schema',
            'settings_schema' => [
                'root_key' => 'faqs',
                'item_fields' => ['question (string)', 'answer (safe HTML <p>...</p>)'],
                'default_settings' => ['faqs' => []],
            ],
        ],
        'related_silo' => [
            'label' => 'Explore More / Related Silo',
            'category' => 'Core Structure',
            'required' => false,
            'description' => 'Cross-linking cards to sibling pages in the same vertical',
            'settings_schema' => [
                'root_key' => 'empty object {}',
                'item_fields' => [],
                'default_settings' => [],
            ],
        ],
        'cta_banner' => [
            'label' => 'Bottom CTA Banner',
            'category' => 'Core Structure',
            'required' => true,
            'description' => 'High-impact dark conversion banner at the bottom of the page',
            'settings_schema' => [
                'root_key' => 'empty object {}',
                'item_fields' => [],
                'default_settings' => [],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Legacy Aliases
    |--------------------------------------------------------------------------
    */
    'section_type_aliases' => [
        'workflow_steps' => 'alternating_rows',
        'explore_more' => 'related_silo',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hub Page Default Sections (when page_type === 'hub')
    |--------------------------------------------------------------------------
    */
    'hub_sections' => [
        [
            'type' => 'hero',
            'badge' => 'VERTICAL DIRECTORY',
            'heading' => null, // Falls back to page title
            'subheading' => null, // Falls back to page excerpt
            'is_active' => true,
        ],
        [
            'type' => 'rich_text',
            'badge' => 'OVERVIEW GUIDE',
            'heading' => 'How to Choose the Right Workflow',
            'subheading' => 'Explore specialized AI photography solutions tailored to your catalog and marketing channels.',
            'content' => '<p>Select any specialized workflow above to view technical specifications, tested prompt blueprints, and step-by-step setup guides.</p>',
            'is_active' => true,
        ],
        [
            'type' => 'faq_accordion',
            'badge' => 'FAQ',
            'heading' => 'Frequently Asked Questions',
            'subheading' => 'Common questions about our AI photography solutions.',
            'settings' => [
                'faqs' => [
                    [
                        'question' => 'How do these AI photography workflows integrate with my store?',
                        'answer' => '<p>Every workflow outputs high-resolution, commercial-ready imagery formatted for your storefront, marketplace listings, and paid social campaigns.</p>',
                    ],
                ],
            ],
            'is_active' => true,
        ],
        [
            'type' => 'cta_banner',
            'badge' => 'GET STARTED',
            'heading' => 'Ready to Scale Your Product Visuals?',
            'subheading' => 'Start generating studio-quality commercial imagery without physical photoshoots.',
            'is_active' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Six Independent Target Vertical Configurations
    |--------------------------------------------------------------------------
    */
    'verticals' => [
        'use-case' => [
            'key' => 'use-case',
            'label' => 'Use Case',
            'plural' => 'Use Cases',
            'url_prefix' => '/use-case',
            'default_schema_type' => 'HowTo',
            'default_header_badge' => 'AI WORKFLOW AUTOMATION',
            'description' => 'Workflow, automation, and ROI-focused layout (Reference: use-case.png).',
            'sections' => [
                [
                    'type' => 'hero',
                    'badge' => 'AI WORKFLOW AUTOMATION',
                    'heading' => null,
                    'subheading' => null,
                    'is_active' => true,
                ],
                [
                    'type' => 'problem_solution',
                    'badge' => 'THE BOTTLENECK',
                    'heading' => 'Why Traditional Product Photography Falls Short',
                    'subheading' => 'Eliminate slow studio turnarounds, sample shipping delays, and inconsistent catalog output.',
                    'settings' => [
                        'cards' => [
                            [
                                'icon' => 'bi bi-clock-history',
                                'title' => 'Multi-Week Studio Turnarounds',
                                'description' => 'Replace weeks of studio booking, shipping samples, and post-production retouching with instant AI generation.',
                            ],
                            [
                                'icon' => 'bi bi-cash-stack',
                                'title' => 'High Per-SKU Production Costs',
                                'description' => 'Cut studio, photographer, and prop expenses by up to 80% while scaling output across your entire catalog.',
                            ],
                            [
                                'icon' => 'bi bi-sliders',
                                'title' => 'Inconsistent Lighting & Framing',
                                'description' => 'Maintain uniform shadows, color accuracy, and aspect ratios across every product variant.',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'alternating_rows',
                    'badge' => 'STEP-BY-STEP WORKFLOW',
                    'heading' => 'How ImagineBuddy Automates Your Workflow',
                    'subheading' => 'Turn a raw product snapshot into campaign-ready commercial visuals in minutes.',
                    'settings' => [
                        'cards' => [
                            [
                                'badge' => 'STEP 01 • SNAPSHOT TO STUDIO',
                                'title' => 'Upload Raw Product Photo & Anchor Geometry',
                                'description' => 'Start with a simple smartphone or flat-lay photo. Structured prompt blueprints preserve exact labels, textures, and proportions.',
                                'bullets' => [
                                    'Zero label or logo distortion',
                                    'True-to-life material and surface fidelity',
                                    'Works across Gemini, ChatGPT, and Midjourney',
                                ],
                                'cta_text' => 'Try Workflow Free',
                                'cta_url' => '/register',
                                'image' => '/public/img/premium-white-oud-perfume-ad-02.webp',
                            ],
                            [
                                'badge' => 'STEP 02 • BATCH & SCALE',
                                'title' => 'Generate Multi-Channel Variations on Demand',
                                'description' => 'Produce clean packshots, lifestyle scenes, and ad-ready compositions from a single repeatable blueprint.',
                                'bullets' => [
                                    'Instant 1:1, 4:5, and 9:16 aspect ratio outputs',
                                    'Consistent brand lighting across SKUs',
                                    'Commercial-ready high-resolution exports',
                                ],
                                'cta_text' => 'Explore Prompts',
                                'cta_url' => '/photoshoots',
                                'image' => '/public/img/White-Oud-Perfume-01.webp',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'rich_text',
                    'badge' => 'IMPLEMENTATION GUIDE',
                    'heading' => 'Workflow Best Practices & Implementation',
                    'subheading' => 'Follow this structured checklist to get consistent, studio-grade results every time.',
                    'content' => '<h3>How to Get the Best Results</h3><p>Capture your product in even, diffused daylight with all key labels facing the camera. Pair the image with an ImagineBuddy adaptive prompt blueprint to lock geometry while customizing lighting, props, and background.</p><ul><li><strong>Keep framing clean:</strong> Leave 15% breathing room around the product edges.</li><li><strong>Match aspect ratios:</strong> Choose 1:1 for listings, 4:5 for feeds, and 9:16 for Reels and Stories.</li></ul>',
                    'is_active' => true,
                ],
                [
                    'type' => 'metrics_counter',
                    'badge' => 'RESULTS THAT MATTER',
                    'heading' => 'Measurable Impact for E-Commerce Teams',
                    'subheading' => 'Faster launches, lower production overhead, and higher conversion rates.',
                    'settings' => [
                        'stats' => [
                            ['number' => '85%', 'value' => '85%', 'label' => 'Cost Reduction', 'description' => 'Lower visual production spend vs. physical shoots'],
                            ['number' => '10x', 'value' => '10x', 'label' => 'Faster Turnaround', 'description' => 'From raw snapshot to live catalog in minutes'],
                            ['number' => '3.4x', 'value' => '3.4x', 'label' => 'Creative Velocity', 'description' => 'More lifestyle and ad variants tested per launch'],
                            ['number' => '99.8%', 'value' => '99.8%', 'label' => 'Catalog Consistency', 'description' => 'Uniform lighting and framing across SKUs'],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'testimonials',
                    'badge' => 'TRUSTED BY BRANDS',
                    'heading' => 'What E-Commerce Teams Are Saying',
                    'subheading' => 'See how D2C brands and agencies scale visual production with ImagineBuddy.',
                    'is_active' => true,
                ],
                [
                    'type' => 'faq_accordion',
                    'badge' => 'FAQ',
                    'heading' => 'Frequently Asked Questions',
                    'subheading' => 'Everything you need to know about automating this photography workflow.',
                    'settings' => [
                        'faqs' => [
                            [
                                'question' => 'How fast can I generate a complete set of product photos?',
                                'answer' => '<p>Most teams go from a single raw product photo to a full set of studio and lifestyle variations in under 10 minutes.</p>',
                            ],
                            [
                                'question' => 'Will my product labels and logos stay accurate?',
                                'answer' => '<p>Yes. Our structured prompt blueprints anchor your original product photo so packaging typography, proportions, and finishes remain intact.</p>',
                            ],
                            [
                                'question' => 'Do I get full commercial rights to the generated images?',
                                'answer' => '<p>Yes, all visuals generated under an active plan include full commercial usage rights for storefronts, marketplaces, and paid ads.</p>',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'related_silo',
                    'badge' => 'EXPLORE MORE',
                    'heading' => 'Explore More Use Cases',
                    'subheading' => 'Discover related AI photography workflows built for modern e-commerce teams.',
                    'is_active' => true,
                ],
                [
                    'type' => 'cta_banner',
                    'badge' => 'GET STARTED TODAY',
                    'heading' => 'Ready to Automate Your Product Photography?',
                    'subheading' => 'Start generating studio-quality visuals for your catalog and campaigns today.',
                    'is_active' => true,
                ],
            ],
        ],

        'industry' => [
            'key' => 'industry',
            'label' => 'Industry',
            'plural' => 'Industries',
            'url_prefix' => '/industry',
            'default_schema_type' => 'Service',
            'default_header_badge' => 'INDUSTRY-SPECIFIC STUDIO',
            'description' => 'Sector-specific visual production layout (Reference: industry.png).',
            'sections' => [
                [
                    'type' => 'hero',
                    'badge' => 'INDUSTRY-SPECIFIC STUDIO',
                    'heading' => null,
                    'subheading' => null,
                    'is_active' => true,
                ],
                [
                    'type' => 'problem_solution',
                    'badge' => 'SECTOR CHALLENGES',
                    'heading' => 'Why Traditional Industry Photography Fails to Scale',
                    'subheading' => 'Overcome complex material reflections, specialized lighting setups, and high studio retainers.',
                    'settings' => [
                        'cards' => [
                            [
                                'icon' => 'bi bi-brightness-high',
                                'title' => 'Complex Material & Surface Lighting',
                                'description' => 'Handle glass reflections, metallic sheen, matte packaging, and fine textures without specialized studio rigs.',
                            ],
                            [
                                'icon' => 'bi bi-collection',
                                'title' => 'Seasonal & SKU Proliferation',
                                'description' => 'Launch new collections and colorways without re-booking photographers or shipping physical inventory.',
                            ],
                            [
                                'icon' => 'bi bi-shield-check',
                                'title' => 'Brand & Category Consistency',
                                'description' => 'Enforce cohesive art direction across every product line, distributor portal, and retail channel.',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'alternating_rows',
                    'badge' => 'STUDIO CAPABILITIES',
                    'heading' => 'AI Studio Built for Sector-Specific Visual Fidelity',
                    'subheading' => 'Precision lighting, realistic contact shadows, and curated environments tailored to your industry.',
                    'settings' => [
                        'cards' => [
                            [
                                'badge' => 'MATERIAL PRECISION',
                                'title' => 'True-to-Life Textures, Reflections & Packaging',
                                'description' => 'Preserve intricate surface details, transparent glass refraction, and crisp brand typography across every render.',
                                'bullets' => [
                                    'Accurate specular highlights and softbox reflections',
                                    'Natural contact shadows and ambient occlusion',
                                    'Zero distortion on product labels and barcodes',
                                ],
                                'cta_text' => 'Explore Studio Blueprints',
                                'cta_url' => '/register',
                                'image' => '/public/img/premium-white-oud-perfume-ad-02.webp',
                            ],
                            [
                                'badge' => 'CURATED ENVIRONMENTS',
                                'title' => 'Category-Matched Lifestyle & Editorial Sets',
                                'description' => 'Place your products in authentic, conversion-focused environments tailored to buyer expectations in your sector.',
                                'bullets' => [
                                    'Studio packshots, lifestyle vignettes, and macro close-ups',
                                    'Consistent color temperature across multi-SKU lines',
                                    'Ready for PDPs, lookbooks, and wholesale catalogs',
                                ],
                                'cta_text' => 'Browse Examples',
                                'cta_url' => '/photoshoots',
                                'image' => '/public/img/White-Oud-Perfume-01.webp',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'role_grid',
                    'badge' => 'BUILT FOR EVERY TEAM',
                    'heading' => 'Built for Every Role in Your Industry',
                    'subheading' => 'Empower founders, merchandisers, and creative teams with repeatable visual production.',
                    'settings' => [
                        'cards' => [
                            [
                                'tag' => 'BRANDS & FOUNDERS',
                                'num' => '01',
                                'title' => 'Category Brands & D2C Founders',
                                'description' => 'Launch new SKUs with flagship-grade photography without waiting on studio schedules.',
                                'bullets' => [
                                    'Create hero PDP and campaign visuals in minutes',
                                    'Test seasonal backdrops before committing budgets',
                                    'Maintain luxury brand standards on every SKU',
                                ],
                            ],
                            [
                                'tag' => 'CATALOG OPS',
                                'num' => '02',
                                'title' => 'E-Commerce & Merchandising Teams',
                                'description' => 'Standardize angles, lighting, and backgrounds across hundreds of category listings.',
                                'bullets' => [
                                    'Uniform framing and color calibration',
                                    'Multi-angle gallery generation from one photo',
                                    'Instant export for PIM and storefront uploads',
                                ],
                            ],
                            [
                                'tag' => 'AGENCIES',
                                'num' => '03',
                                'title' => 'Creative Studios & Agencies',
                                'description' => 'Pitch and deliver sector-specific visual campaigns 10x faster with full commercial rights.',
                                'bullets' => [
                                    'Rapid concepting for client approvals',
                                    'Scalable production without added overhead',
                                    'Consistent quality across diverse client verticals',
                                ],
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'metrics_counter',
                    'badge' => 'PROVEN IMPACT',
                    'heading' => 'Results That Matter',
                    'subheading' => 'Measurable efficiency, cost savings, and conversion lift across industry catalogs.',
                    'settings' => [
                        'stats' => [
                            ['number' => '10x', 'value' => '10x', 'label' => 'Faster Launch Speed', 'description' => 'Ship new product lines in hours instead of weeks'],
                            ['number' => '80%', 'value' => '80%', 'label' => 'Lower Shoot Costs', 'description' => 'Save on studio rentals, sets, and retouching'],
                            ['number' => '3.2x', 'value' => '3.2x', 'label' => 'More Visual Variants', 'description' => 'Test more angles and lifestyle contexts per SKU'],
                            ['number' => '99.5%', 'value' => '99.5%', 'label' => 'Brand Consistency', 'description' => 'Cohesive lighting and color across collections'],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'testimonials',
                    'badge' => 'COMMUNITY TRUST',
                    'heading' => 'Trusted by Industry Brands & Teams',
                    'subheading' => 'Discover how leading teams streamline commercial photography with ImagineBuddy.',
                    'is_active' => true,
                ],
                [
                    'type' => 'specs_table',
                    'badge' => 'PRODUCTION STANDARDS',
                    'heading' => 'Industry Output & Quality Specifications',
                    'subheading' => 'Engineered to meet retail, wholesale, and digital storefront standards.',
                    'settings' => [
                        'specs' => [
                            ['key' => 'Resolution & Detail', 'value' => 'Up to 4000 x 4000 px Ultra HD', 'compliant' => true],
                            ['key' => 'Color Profile', 'value' => 'Calibrated sRGB for web and print accuracy', 'compliant' => true],
                            ['key' => 'Aspect Ratios', 'value' => '1:1, 4:5, 9:16, 16:9 multi-channel ready', 'compliant' => true],
                            ['key' => 'Commercial Licensing', 'value' => '100% Full Commercial Usage Rights Included', 'compliant' => true],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'faq_accordion',
                    'badge' => 'FAQ',
                    'heading' => 'Frequently Asked Questions',
                    'subheading' => 'Answers to common questions about industry-specific AI photography.',
                    'settings' => [
                        'faqs' => [
                            [
                                'question' => 'Can ImagineBuddy handle reflective or transparent products?',
                                'answer' => '<p>Yes. Our sector-specific prompt blueprints control light direction, specular highlights, and contact shadows for glass, metal, and glossy packaging.</p>',
                            ],
                            [
                                'question' => 'Can we maintain a consistent look across 100+ SKUs?',
                                'answer' => '<p>Yes. Reusing the same prompt blueprint structure locks lighting style, camera angle, and background tone across your entire catalog.</p>',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'related_silo',
                    'badge' => 'EXPLORE MORE',
                    'heading' => 'Explore More Industry Solutions',
                    'subheading' => 'Browse tailored AI photography workflows for other e-commerce sectors.',
                    'is_active' => true,
                ],
                [
                    'type' => 'cta_banner',
                    'badge' => 'GET STARTED',
                    'heading' => 'Ready to Upgrade Your Industry Visuals?',
                    'subheading' => 'Generate studio-grade product imagery tailored to your sector in minutes.',
                    'is_active' => true,
                ],
            ],
        ],

        'product' => [
            'key' => 'product',
            'label' => 'Product Content',
            'plural' => 'Product Deliverables',
            'url_prefix' => '/product',
            'default_schema_type' => 'Product',
            'default_header_badge' => 'DELIVERABLE & FORMAT ASSETS',
            'description' => 'Deliverable and format-specific asset configuration (Reference: use-case.png).',
            'sections' => [
                [
                    'type' => 'hero',
                    'badge' => 'DELIVERABLE & FORMAT ASSETS',
                    'heading' => null,
                    'subheading' => null,
                    'is_active' => true,
                ],
                [
                    'type' => 'specs_table',
                    'badge' => 'DELIVERABLE SPECS',
                    'heading' => 'Format & Channel Export Specifications',
                    'subheading' => 'Pre-configured dimensions, safe zones, and resolution standards for every placement.',
                    'settings' => [
                        'specs' => [
                            ['key' => 'Aspect Ratios', 'value' => '1:1 Square, 4:5 Portrait, 9:16 Vertical, 16:9 Banner', 'compliant' => true],
                            ['key' => 'Negative Space / Safe Zones', 'value' => 'Engineered clean zones for headlines, badges & pricing', 'compliant' => true],
                            ['key' => 'Output Resolution', 'value' => 'High-DPI Web & Print Ready (JPG, PNG, WEBP)', 'compliant' => true],
                            ['key' => 'Channel Compatibility', 'value' => 'PDPs, Carousel Ads, Social Feeds & Landing Heroes', 'compliant' => true],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'problem_solution',
                    'badge' => 'CREATIVE ADVANTAGES',
                    'heading' => 'Why Format-Specific AI Assets Convert Better',
                    'subheading' => 'Stop cropping one photo into five awkward placements. Generate purpose-built deliverables.',
                    'settings' => [
                        'cards' => [
                            [
                                'icon' => 'bi bi-aspect-ratio',
                                'title' => 'Native Framing for Every Placement',
                                'description' => 'Compose visuals natively for carousels, hero banners, or infographics without awkward edge cropping.',
                            ],
                            [
                                'icon' => 'bi bi-layout-text-sidebar-reverse',
                                'title' => 'Built-In Copy & Badge Safe Zones',
                                'description' => 'Reserve clean negative space so headlines, callouts, and UI overlays remain crisp and legible.',
                            ],
                            [
                                'icon' => 'bi bi-lightning-charge',
                                'title' => 'Rapid Multi-Format Iteration',
                                'description' => 'Produce a full campaign deliverable pack from a single product reference photo.',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'alternating_rows',
                    'badge' => 'DELIVERABLE WORKFLOW',
                    'heading' => 'From Raw Product Photo to Ready-to-Publish Deliverables',
                    'subheading' => 'Structured creative production for storefronts, social packs, and promotional banners.',
                    'settings' => [
                        'cards' => [
                            [
                                'badge' => 'COMPOSITION & SAFE ZONES',
                                'title' => 'Purpose-Built Framing for Ads, PDPs & Banners',
                                'description' => 'Direct camera distance, product placement, and background contrast so every deliverable fits its exact slot.',
                                'bullets' => [
                                    'Left/right negative space for copy overlays',
                                    'Balanced depth of field for product focus',
                                    'Consistent visual language across formats',
                                ],
                                'cta_text' => 'Create Deliverables',
                                'cta_url' => '/register',
                                'image' => '/public/img/premium-white-oud-perfume-ad-02.webp',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'metrics_counter',
                    'badge' => 'DELIVERABLE IMPACT',
                    'heading' => 'Performance Built Into Every Format',
                    'subheading' => 'Higher engagement and faster creative turnaround across all product content.',
                    'settings' => [
                        'stats' => [
                            ['number' => '5x', 'value' => '5x', 'label' => 'More Formats Per SKU', 'description' => 'Generate PDPs, banners, and social packs together'],
                            ['number' => '80%', 'value' => '80%', 'label' => 'Design Time Saved', 'description' => 'Skip manual resizing and background extensions'],
                            ['number' => '2.8x', 'value' => '2.8x', 'label' => 'Higher Engagement', 'description' => 'With placement-native compositions'],
                            ['number' => '100%', 'value' => '100%', 'label' => 'Brand Consistency', 'description' => 'Unified lighting and palette across channels'],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'prompt_grid',
                    'badge' => 'PROMPT BLUEPRINTS',
                    'heading' => 'Tested Deliverable Prompt Recipes',
                    'subheading' => 'Deploy proven prompt structures for high-converting product deliverables.',
                    'is_active' => true,
                ],
                [
                    'type' => 'rich_text',
                    'badge' => 'DEPLOYMENT PLAYBOOK',
                    'heading' => 'Creative Brief & Deployment Playbook',
                    'subheading' => 'How to deploy your generated product assets for maximum conversion.',
                    'content' => '<h3>Where to Deploy These Assets</h3><p>Use clean studio packshots as your primary PDP image, pair lifestyle scenes in secondary gallery slots, and deploy negative-space compositions for paid social and homepage hero banners.</p>',
                    'is_active' => true,
                ],
                [
                    'type' => 'faq_accordion',
                    'badge' => 'FAQ',
                    'heading' => 'Frequently Asked Questions',
                    'subheading' => 'Common questions about product content deliverables and formats.',
                    'settings' => [
                        'faqs' => [
                            [
                                'question' => 'Can I generate multiple aspect ratios for the same product?',
                                'answer' => '<p>Yes. You can adapt the same prompt blueprint for 1:1 square, 4:5 portrait, 9:16 vertical, and 16:9 wide banners.</p>',
                            ],
                            [
                                'question' => 'Are the exported files ready for Shopify and WooCommerce?',
                                'answer' => '<p>Yes. All exports are delivered in web-optimized, high-resolution JPG, PNG, or WEBP formats.</p>',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'related_silo',
                    'badge' => 'EXPLORE MORE',
                    'heading' => 'Explore More Product Deliverables',
                    'subheading' => 'Discover additional format-optimized product photography assets.',
                    'is_active' => true,
                ],
                [
                    'type' => 'cta_banner',
                    'badge' => 'START CREATING',
                    'heading' => 'Ready to Generate Your Product Deliverables?',
                    'subheading' => 'Turn a single product photo into a complete multi-format asset library.',
                    'is_active' => true,
                ],
            ],
        ],

        'garment' => [
            'key' => 'garment',
            'label' => 'Garment & Apparel',
            'plural' => 'Garments & Apparel',
            'url_prefix' => '/garment',
            'default_schema_type' => 'Service',
            'default_header_badge' => 'FABRIC & DRAPE FIDELITY',
            'description' => 'Apparel and on-model lookbook configuration (Reference: industry.png).',
            'sections' => [
                [
                    'type' => 'hero',
                    'badge' => 'FABRIC & DRAPE FIDELITY',
                    'heading' => null,
                    'subheading' => null,
                    'is_active' => true,
                ],
                [
                    'type' => 'problem_solution',
                    'badge' => 'APPAREL CHALLENGES',
                    'heading' => 'Why Traditional Fashion & Apparel Shoots Slow You Down',
                    'subheading' => 'Skip model casting, studio bookings, and garment steaming while preserving every weave and stitch.',
                    'settings' => [
                        'cards' => [
                            [
                                'icon' => 'bi bi-person-bounding-box',
                                'title' => 'Model Casting & Location Overhead',
                                'description' => 'Transform flat-lays and ghost mannequins into on-model lookbooks without booking talent or venues.',
                            ],
                            [
                                'icon' => 'bi bi-grid-3x3',
                                'title' => 'Preserving Delicate Weaves & Prints',
                                'description' => 'Retain silk sheen, embroidery, lace edges, and fabric patterns accurately on virtual models.',
                            ],
                            [
                                'icon' => 'bi bi-globe',
                                'title' => 'Diverse Styling & Regional Lookbooks',
                                'description' => 'Showcase garments across diverse body types, poses, and cultural or editorial settings.',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'alternating_rows',
                    'badge' => 'APPAREL WORKFLOWS',
                    'heading' => 'Studio-Grade On-Model Garment Photography',
                    'subheading' => 'Built for ethnic wear, western wear, streetwear, and high-volume fashion catalogs.',
                    'settings' => [
                        'cards' => [
                            [
                                'badge' => 'DRAPE & TEXTURE',
                                'title' => 'Natural Gravity, Fold & Embroidery Retention',
                                'description' => 'Convert flat-lay or mannequin shots into realistic on-model drapes that respect fabric weight and texture.',
                                'bullets' => [
                                    'True-to-garment weave, zari, and print fidelity',
                                    'Realistic body-contour folds and shadows',
                                    'Zero hallucinated neckline or sleeve changes',
                                ],
                                'cta_text' => 'Try Apparel Prompts',
                                'cta_url' => '/register',
                                'image' => '/public/uploads/preview/bridal-kundan-chandelier-earrings-on-model-lifestyle-prompt-11793629573zfgomjgeuo.jpg',
                            ],
                            [
                                'badge' => 'LOOKBOOK DIVERSITY',
                                'title' => 'Virtual Model Diversity & Destination Sets',
                                'description' => 'Switch effortlessly between clean e-commerce studio backdrops and editorial destination lookbooks.',
                                'bullets' => [
                                    'Front, 45-degree, and full-length pose consistency',
                                    'Studio cyclorama or outdoor editorial lighting',
                                    'Ready for Myntra, Ajio, Shopify, and Instagram',
                                ],
                                'cta_text' => 'Explore Fashion Sets',
                                'cta_url' => '/photoshoots',
                                'image' => '/public/img/premium-white-oud-perfume-ad-02.webp',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'specs_table',
                    'badge' => 'FIDELITY MATRIX',
                    'heading' => 'Apparel & Drape Fidelity Specifications',
                    'subheading' => 'Precision controls designed for fashion marketplaces and D2C lookbooks.',
                    'settings' => [
                        'specs' => [
                            ['key' => 'Weave & Print Accuracy', 'value' => 'Sub-pixel retention of embroidery, stripes & textures', 'compliant' => true],
                            ['key' => 'Natural Drape & Fit', 'value' => 'Physics-aware fabric folds and realistic silhouette', 'compliant' => true],
                            ['key' => 'Model & Pose Controls', 'value' => 'Diverse demographics, studio & editorial poses', 'compliant' => true],
                            ['key' => 'Marketplace Aspect Ratios', 'value' => '3:4, 4:5, 1:1 & 9:16 fashion-ready crops', 'compliant' => true],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'role_grid',
                    'badge' => 'FASHION TEAMS',
                    'heading' => 'Built for Every Apparel & Fashion Role',
                    'subheading' => 'From boutique ethnic labels to enterprise fashion marketplaces.',
                    'settings' => [
                        'cards' => [
                            [
                                'tag' => 'D2C FASHION',
                                'num' => '01',
                                'title' => 'Apparel & Ethnic Wear Brands',
                                'description' => 'Launch seasonal lookbooks in days instead of coordinating multi-day model shoots.',
                                'bullets' => [
                                    'Showcase sarees, kurtas, and dresses on-model',
                                    'Maintain consistent collection aesthetics',
                                    'Cut lookbook costs by up to 80%',
                                ],
                            ],
                            [
                                'tag' => 'MARKETPLACE SELLERS',
                                'num' => '02',
                                'title' => 'Myntra, Ajio & Amazon Fashion Sellers',
                                'description' => 'Meet strict apparel catalog guidelines with clean studio lighting and full-length framing.',
                                'bullets' => [
                                    'Multi-angle catalog consistency',
                                    'Color-accurate garment presentation',
                                    'High-zoom fabric detail clarity',
                                ],
                            ],
                            [
                                'tag' => 'CREATIVE STUDIOS',
                                'num' => '03',
                                'title' => 'Fashion Agencies & Stylists',
                                'description' => 'Produce editorial campaign concepts and social reels at scale.',
                                'bullets' => [
                                    'Rapid moodboard-to-campaign execution',
                                    'Full commercial rights on all outputs',
                                    'Endless backdrop and styling variations',
                                ],
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'prompt_grid',
                    'badge' => 'APPAREL PROMPTS',
                    'heading' => 'Tested Garment & Lookbook Prompts',
                    'subheading' => 'Curated prompt blueprints engineered for realistic fashion photography.',
                    'is_active' => true,
                ],
                [
                    'type' => 'testimonials',
                    'badge' => 'FASHION BRANDS',
                    'heading' => 'Trusted by Apparel Brands & Studios',
                    'subheading' => 'See how fashion labels scale on-model photography with ImagineBuddy.',
                    'is_active' => true,
                ],
                [
                    'type' => 'faq_accordion',
                    'badge' => 'FAQ',
                    'heading' => 'Frequently Asked Questions',
                    'subheading' => 'Common questions about AI garment photography and model rights.',
                    'settings' => [
                        'faqs' => [
                            [
                                'question' => 'Can I convert a flat-lay or ghost mannequin photo into an on-model shot?',
                                'answer' => '<p>Yes. Upload your flat-lay or mannequin image and use our garment prompt blueprints to render natural on-model drape while keeping the garment details intact.</p>',
                            ],
                            [
                                'question' => 'Does it preserve embroidery, silk sheen, and complex prints?',
                                'answer' => '<p>Yes. Our structured prompts explicitly anchor fabric patterns, borders, and surface textures so intricate details are retained.</p>',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'related_silo',
                    'badge' => 'EXPLORE MORE',
                    'heading' => 'Explore More Garment Solutions',
                    'subheading' => 'Browse more AI apparel and fashion photography workflows.',
                    'is_active' => true,
                ],
                [
                    'type' => 'cta_banner',
                    'badge' => 'CREATE LOOKBOOKS',
                    'heading' => 'Ready to Transform Your Apparel Lookbooks?',
                    'subheading' => 'Turn flat-lays into studio-quality on-model fashion photography in minutes.',
                    'is_active' => true,
                ],
            ],
        ],

        'marketplace' => [
            'key' => 'marketplace',
            'label' => 'Marketplace',
            'plural' => 'Marketplace Listings',
            'url_prefix' => '/marketplace',
            'default_schema_type' => 'Service',
            'default_header_badge' => 'COMPLIANCE GUARANTEED',
            'description' => 'Marketplace listing, compliance, and conversion layout (Reference: marketplace.png).',
            'sections' => [
                [
                    'type' => 'hero',
                    'badge' => 'COMPLIANCE GUARANTEED',
                    'heading' => null,
                    'subheading' => null,
                    'is_active' => true,
                ],
                [
                    'type' => 'problem_solution',
                    'badge' => 'WHY IMAGINEBUDDY',
                    'heading' => 'Why Marketplace Sellers Choose ImagineBuddy',
                    'subheading' => 'Eliminate catalog suppressions, expensive studio shoots, and slow listing launches.',
                    'settings' => [
                        'cards' => [
                            [
                                'icon' => 'bi bi-patch-check-fill',
                                'title' => 'Zero Catalog Suppressions',
                                'description' => 'Meet strict RGB 255 pure white background and 85%+ frame fill requirements on the first upload.',
                            ],
                            [
                                'icon' => 'bi bi-images',
                                'title' => 'Complete 7-Image Listing Stacks',
                                'description' => 'Generate main packshots, infographic bases, lifestyle scenes, and scale references from one photo.',
                            ],
                            [
                                'icon' => 'bi bi-zoom-in',
                                'title' => 'High-Resolution Zoom Clarity',
                                'description' => 'Deliver crisp 2000px+ details that pass marketplace zoom checks and build buyer trust.',
                            ],
                            [
                                'icon' => 'bi bi-clock-history',
                                'title' => 'Launch SKUs 10x Faster',
                                'description' => 'Go from warehouse snapshot to live marketplace gallery in minutes instead of weeks.',
                            ],
                            [
                                'icon' => 'bi bi-cash-coin',
                                'title' => 'Up to 85% Lower Cost Per SKU',
                                'description' => 'Replace recurring studio retainers with repeatable AI prompt blueprints.',
                            ],
                            [
                                'icon' => 'bi bi-shield-check',
                                'title' => 'Full Commercial Rights',
                                'description' => 'Publish confidently across Amazon, Flipkart, Blinkit, Myntra, Ajio, and Etsy.',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'role_grid',
                    'badge' => 'ENGINEERED FOR SELLERS',
                    'heading' => 'Engineered for Every Marketplace & Seller Category',
                    'subheading' => 'Tailored visual workflows for main images, A+ content, and quick-commerce catalogs.',
                    'settings' => [
                        'cards' => [
                            [
                                'tag' => 'MAIN PACKSHOTS',
                                'num' => '01',
                                'title' => 'Pure White RGB 255 Main Images',
                                'description' => 'Clean, shadow-balanced hero packshots engineered to pass automated marketplace bots.',
                                'bullets' => [
                                    'True RGB (255, 255, 255) pure white background',
                                    '85%+ product frame coverage',
                                    'Natural subtle contact shadow grounding',
                                ],
                            ],
                            [
                                'tag' => 'INFOGRAPHIC BASES',
                                'num' => '02',
                                'title' => 'Negative-Space Callout Layouts',
                                'description' => 'Frame products with clean side or top space for feature callouts and dimensions.',
                                'bullets' => [
                                    'Dedicated space for benefit icons & text',
                                    'High contrast for mobile thumbnail legibility',
                                    'Ready for Canva or Figma text overlays',
                                ],
                            ],
                            [
                                'tag' => 'LIFESTYLE & A+',
                                'num' => '03',
                                'title' => 'In-Context Lifestyle & A+ Modules',
                                'description' => 'Show products in real-world rooms, kitchens, or studio sets to boost conversion rate.',
                                'bullets' => [
                                    'Authentic scale and environment context',
                                    'Cohesive aesthetic across A+ banners',
                                    'Higher click-through and lower return rates',
                                ],
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'alternating_rows',
                    'badge' => 'LISTING ARCHITECTURE',
                    'heading' => 'The Marketplace Listing Visual Architecture',
                    'subheading' => 'Every image slot in your marketplace gallery engineered for compliance and clicks.',
                    'settings' => [
                        'cards' => [
                            [
                                'badge' => 'COMPLIANCE PACKSHOT',
                                'title' => 'Pure White Background & Frame-Fill Precision',
                                'description' => 'Transform cluttered table snapshots into compliant, high-contrast main listing images.',
                                'bullets' => [
                                    'Exact RGB 255 white background compliance',
                                    'Crisp edge separation and true label text',
                                    'Optimized for mobile search results',
                                ],
                                'cta_text' => 'Generate Main Image',
                                'cta_url' => '/register',
                                'image' => '/public/img/White-Oud-Perfume-01.webp',
                            ],
                            [
                                'badge' => 'CONVERSION GALLERY',
                                'title' => 'Lifestyle Scenes & A+ Content Visuals',
                                'description' => 'Build trust with realistic lifestyle scenes and multi-angle product views without physical props.',
                                'bullets' => [
                                    'Contextual environments tailored to your buyer',
                                    'Consistent lighting across your 7-image stack',
                                    'Ready for Amazon A+, Blinkit, and Etsy',
                                ],
                                'cta_text' => 'Explore Gallery Prompts',
                                'cta_url' => '/photoshoots',
                                'image' => '/public/img/premium-white-oud-perfume-ad-02.webp',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'metrics_counter',
                    'badge' => 'MARKETPLACE RESULTS',
                    'heading' => 'Results That Matter for Marketplace Sellers',
                    'subheading' => 'Higher search CTR, faster catalog onboarding, and zero image rejections.',
                    'settings' => [
                        'stats' => [
                            ['number' => '10x', 'value' => '10x', 'label' => 'Faster SKU Onboarding', 'description' => 'Publish compliant galleries in minutes'],
                            ['number' => '85%', 'value' => '85%', 'label' => 'Cost Savings', 'description' => 'Compared to traditional studio packshots'],
                            ['number' => '3.4x', 'value' => '3.4x', 'label' => 'Higher Listing CTR', 'description' => 'With high-contrast main and lifestyle visuals'],
                            ['number' => '100%', 'value' => '100%', 'label' => 'Compliance Ready', 'description' => 'Built for RGB 255 & 85% frame fill rules'],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'prompt_grid',
                    'badge' => 'TESTED PROMPTS',
                    'heading' => 'Tested Marketplace Prompts & Visuals',
                    'subheading' => 'Copy and deploy proven marketplace photography blueprints.',
                    'is_active' => true,
                ],
                [
                    'type' => 'specs_table',
                    'badge' => 'COMPLIANCE MATRIX',
                    'heading' => 'Marketplace Technical & Compliance Matrix',
                    'subheading' => 'Verified output standards to prevent listing suppressions.',
                    'settings' => [
                        'specs' => [
                            ['key' => 'Main Image Background', 'value' => 'Pure White RGB (255, 255, 255)', 'compliant' => true],
                            ['key' => 'Frame Fill Ratio', 'value' => '85%+ Product Coverage', 'compliant' => true],
                            ['key' => 'Minimum Zoom Resolution', 'value' => '2000 x 2000 px to 4000 x 4000 px', 'compliant' => true],
                            ['key' => 'Color Space & Format', 'value' => 'sRGB JPG / PNG / WEBP', 'compliant' => true],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'testimonials',
                    'badge' => 'SELLER REVIEWS',
                    'heading' => 'What Marketplace Sellers Are Saying',
                    'subheading' => 'Trusted by high-volume sellers across global and regional marketplaces.',
                    'is_active' => true,
                ],
                [
                    'type' => 'faq_accordion',
                    'badge' => 'FAQ',
                    'heading' => 'Frequently Asked Questions',
                    'subheading' => 'Everything you need to know about marketplace compliance and listing images.',
                    'settings' => [
                        'faqs' => [
                            [
                                'question' => 'Do these prompts meet Amazon RGB 255 white background rules?',
                                'answer' => '<p>Yes. Our main packshot blueprints are engineered specifically for pure white RGB (255, 255, 255) backgrounds and 85%+ frame fill ratios.</p>',
                            ],
                            [
                                'question' => 'Can I create both main images and A+ lifestyle images?',
                                'answer' => '<p>Yes. You can generate compliant white-background packshots, negative-space infographic bases, and rich lifestyle scenes for A+ modules.</p>',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'related_silo',
                    'badge' => 'EXPLORE MORE',
                    'heading' => 'Explore More Marketplace Solutions',
                    'subheading' => 'Discover specialized listing photography guides for top e-commerce marketplaces.',
                    'is_active' => true,
                ],
                [
                    'type' => 'cta_banner',
                    'badge' => 'LAUNCH COMPLIANT LISTINGS',
                    'heading' => 'Ready to Upgrade Your Marketplace Listings?',
                    'subheading' => 'Generate compliant packshots and high-converting A+ visuals today.',
                    'is_active' => true,
                ],
            ],
        ],

        'platform-ai-ads' => [
            'key' => 'platform-ai-ads',
            'label' => 'Platform AI Ads',
            'plural' => 'Ad Creatives',
            'url_prefix' => '/platform-ai-ads',
            'default_schema_type' => 'Service',
            'default_header_badge' => 'ROAS & CTR OPTIMIZATION',
            'description' => 'Paid media and ad creative production configuration (Reference: industry.png).',
            'sections' => [
                [
                    'type' => 'hero',
                    'badge' => 'ROAS & CTR OPTIMIZATION',
                    'heading' => null,
                    'subheading' => null,
                    'is_active' => true,
                ],
                [
                    'type' => 'problem_solution',
                    'badge' => 'SOLVE AD FATIGUE',
                    'heading' => 'Why Generic Product Shots Underperform in Paid Media',
                    'subheading' => 'Fight rising CPAs and creative fatigue with scroll-stopping, placement-native ad visuals.',
                    'settings' => [
                        'cards' => [
                            [
                                'icon' => 'bi bi-graph-up-arrow',
                                'title' => 'Beat Creative Ad Fatigue Fast',
                                'description' => 'Spin up fresh visual hooks, backdrops, and seasonal angles every week without waiting on new shoots.',
                            ],
                            [
                                'icon' => 'bi bi-phone',
                                'title' => 'Respect Platform UI Safe Zones',
                                'description' => 'Keep products clear of Reels/TikTok captions, CTA buttons, and Story overlays.',
                            ],
                            [
                                'icon' => 'bi bi-bullseye',
                                'title' => 'Match Audience & Geo Context',
                                'description' => 'Localize environments and lighting cues to resonate with distinct buyer segments.',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'specs_table',
                    'badge' => 'AD PLATFORM SPECS',
                    'heading' => 'Ad Platform Format & Safe-Zone Matrix',
                    'subheading' => 'Engineered dimensions and framing for Meta, TikTok, Google Display, and Pinterest.',
                    'settings' => [
                        'specs' => [
                            ['key' => 'Feed & Carousel Ads', 'value' => '1:1 (1080x1080) & 4:5 (1080x1350) Portrait', 'compliant' => true],
                            ['key' => 'Stories, Reels & TikTok', 'value' => '9:16 (1080x1920) with Top/Bottom UI Safe Zones', 'compliant' => true],
                            ['key' => 'Google PMax & Display', 'value' => '1.91:1 Landscape & 1:1 Square Asset Packs', 'compliant' => true],
                            ['key' => 'Overlay Negative Space', 'value' => 'Clean contrast zones for headlines & offer badges', 'compliant' => true],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'alternating_rows',
                    'badge' => 'AD CREATIVE FRAMEWORKS',
                    'heading' => 'High-Converting Ad Creative Production Pipeline',
                    'subheading' => 'Turn one product photo into dozens of testable paid social and display variations.',
                    'settings' => [
                        'cards' => [
                            [
                                'badge' => 'SCROLL-STOPPING HOOKS',
                                'title' => 'Bold Lighting, Texture & Offer-Ready Framing',
                                'description' => 'Direct dynamic studio lighting, splash/prop accents, and clean negative space built for thumb-stopping feeds.',
                                'bullets' => [
                                    'Designed for 1:1, 4:5, and 9:16 paid placements',
                                    'Clean zones for price, discount, and CTA copy',
                                    'Preserves exact product packaging and branding',
                                ],
                                'cta_text' => 'Generate Ad Creatives',
                                'cta_url' => '/register',
                                'image' => '/public/img/premium-white-oud-perfume-ad-02.webp',
                            ],
                            [
                                'badge' => 'A/B TESTING AT SCALE',
                                'title' => 'Rapid Audience & Seasonal Concept Variations',
                                'description' => 'Test multiple environments, color palettes, and lifestyle angles to find winning ROAS concepts faster.',
                                'bullets' => [
                                    'Launch 10+ creative angles per campaign',
                                    'Lower cost per creative test by 80%',
                                    'Consistent brand identity across ad sets',
                                ],
                                'cta_text' => 'Browse Ad Prompts',
                                'cta_url' => '/photoshoots',
                                'image' => '/public/img/White-Oud-Perfume-01.webp',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'role_grid',
                    'badge' => 'GROWTH & MEDIA TEAMS',
                    'heading' => 'Built for Performance Marketers & Creative Strategists',
                    'subheading' => 'Accelerate creative testing velocity across every paid acquisition channel.',
                    'settings' => [
                        'cards' => [
                            [
                                'tag' => 'MEDIA BUYERS',
                                'num' => '01',
                                'title' => 'Performance Marketers & Growth Leads',
                                'description' => 'Ship fresh ad variations weekly to sustain ROAS and combat audience saturation.',
                                'bullets' => [
                                    'Rapidly test new visual hooks and backdrops',
                                    'Export native 4:5 and 9:16 ad placements',
                                    'Cut creative production bottlenecks',
                                ],
                            ],
                            [
                                'tag' => 'CREATIVE STRATEGISTS',
                                'num' => '02',
                                'title' => 'D2C Creative & Brand Teams',
                                'description' => 'Translate winning ad angles into studio-quality visuals without reshoots.',
                                'bullets' => [
                                    'Keep brand aesthetics consistent across ads',
                                    'Reserve clean negative space for copywriters',
                                    'Iterate on winning concepts in minutes',
                                ],
                            ],
                            [
                                'tag' => 'AGENCIES',
                                'num' => '03',
                                'title' => 'Paid Social & Creative Agencies',
                                'description' => 'Deliver high-volume client ad creatives with full commercial licensing.',
                                'bullets' => [
                                    'Scale creative output across client accounts',
                                    'Pitch new campaign directions visually',
                                    'Zero studio or talent scheduling delays',
                                ],
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'metrics_counter',
                    'badge' => 'AD PERFORMANCE',
                    'heading' => 'Creative Velocity That Drives Lower CAC',
                    'subheading' => 'More testable ad variations in less time at a fraction of traditional creative costs.',
                    'settings' => [
                        'stats' => [
                            ['number' => '10x', 'value' => '10x', 'label' => 'Creative Testing Speed', 'description' => 'Launch new ad hooks in minutes, not weeks'],
                            ['number' => '80%', 'value' => '80%', 'label' => 'Lower Creative Cost', 'description' => 'Eliminate recurring ad shoot retainers'],
                            ['number' => '3.4x', 'value' => '3.4x', 'label' => 'Higher Ad CTR', 'description' => 'With scroll-stopping lifestyle & studio hooks'],
                            ['number' => '4', 'value' => '4', 'label' => 'Native Ad Ratios', 'description' => '1:1, 4:5, 9:16, and 1.91:1 ready'],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'prompt_grid',
                    'badge' => 'AD PROMPT RECIPES',
                    'heading' => 'Tested Ad Creative Prompts',
                    'subheading' => 'Deploy structured ad creative blueprints across Meta, TikTok, and Google.',
                    'is_active' => true,
                ],
                [
                    'type' => 'testimonials',
                    'badge' => 'MARKETER TRUST',
                    'heading' => 'Trusted by Growth Teams & Agencies',
                    'subheading' => 'See how performance marketers scale winning ad creatives with ImagineBuddy.',
                    'is_active' => true,
                ],
                [
                    'type' => 'faq_accordion',
                    'badge' => 'FAQ',
                    'heading' => 'Frequently Asked Questions',
                    'subheading' => 'Common questions about AI ad creatives, aspect ratios, and ad policies.',
                    'settings' => [
                        'faqs' => [
                            [
                                'question' => 'Are the generated ad creatives sized for Meta Reels and TikTok?',
                                'answer' => '<p>Yes. Our platform-specific blueprints support 9:16 vertical, 4:5 portrait, and 1:1 square formats with built-in UI safe zones.</p>',
                            ],
                            [
                                'question' => 'Can I add headlines and discount badges cleanly?',
                                'answer' => '<p>Yes. Prompts are structured to leave clean negative space so your design team can overlay headlines, pricing, and CTAs cleanly.</p>',
                            ],
                        ],
                    ],
                    'is_active' => true,
                ],
                [
                    'type' => 'related_silo',
                    'badge' => 'EXPLORE MORE',
                    'heading' => 'Explore More Platform Ad Solutions',
                    'subheading' => 'Browse AI ad creative workflows for every paid acquisition channel.',
                    'is_active' => true,
                ],
                [
                    'type' => 'cta_banner',
                    'badge' => 'SCALE YOUR ADS',
                    'heading' => 'Ready to Scale Your Paid Media Creatives?',
                    'subheading' => 'Generate scroll-stopping ad visuals for your campaigns in minutes.',
                    'is_active' => true,
                ],
            ],
        ],
    ],
];
