<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use ZipArchive;

class SkillsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $storageDir = storage_path('app/private/skills_zips');
        if (!File::exists($storageDir)) {
            File::makeDirectory($storageDir, 0755, true);
        }

        $coversDir = public_path('uploads/skills/covers');
        if (!File::exists($coversDir)) {
            File::makeDirectory($coversDir, 0755, true);
        }

        // Helper to generate a standardized ZIP file
        $createZip = function ($slug, $title, $platform, $systemPrompt, $recipes) use ($storageDir) {
            $uuid = (string) Str::uuid();
            $zipPath = $storageDir . '/' . $uuid . '.zip';
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                $zip->addFromString('System_Prompt_Instructions.txt', "ImagineBuddy AI Skill: {$title}\nPlatform: {$platform}\n\nInstall this system prompt in Claude Project Instructions, Custom GPTs, or Gemini System Instructions:\n\n{$systemPrompt}\n\nStrict Commercial Directives:\n- Preserve exact user product packaging, label typography, and aspect ratios.\n- Execute 3-stage lighting geometry (Key, Fill, Rim).\n- Calibrate surface reflections and shadows realistically.\n- Deliver 100% commercial-ready assets without watermarks or artifacts.");
                $zip->addFromString('Camera_And_Lighting_Recipes.json', json_encode($recipes, JSON_PRETTY_PRINT));
                $zip->close();
            }
            return [
                'path' => 'private/skills_zips/' . $uuid . '.zip',
                'name' => 'imaginebuddy-skill-' . $slug . '-v1.0.zip',
                'size' => File::exists($zipPath) ? filesize($zipPath) : 1024,
            ];
        };

        $now = now();

        $skillsData = [
            [
                'category_id' => 1, // Commercial Packshots
                'title' => 'High-End Jewelry & Gemstone Macro',
                'slug' => 'high-end-jewelry-gemstone-macro',
                'category' => 'image',
                'short_description' => 'Capture microscopic diamond facets, 22K gold luster, and refractive light refractions without camera lens distortion. Perfect for luxury rings, polki necklaces, and watches.',
                'description' => "Generic AI image models struggle with metallic reflections, producing blurry gold textures or warped gemstone prongs. The ImagineBuddy Jewelry Macro Skill uses a calibrated focal-plane workflow that replicates a high-end commercial photo studio with zero facet melting.\n\n### Art Direction & Visual Blueprint\n- **Micro-Facet Refraction:** Replicates 100mm macro f/8 focal lock with cross-polarized ring lighting.\n- **True-to-Life Metal Sheen:** Balances specular highlights on 22K yellow gold, platinum, and rose gold.\n- **Zero Prisms Artifacts:** Maintains diamond clarity and pavé symmetry across every render variation.\n- **Indian Commercial Localization:** Eliminates the need for a ₹2,50,000+ physical commercial macro studio setup with focus-stacking rails.",
                'ai_platform' => 'Midjourney v6.1',
                'platform_version' => 'Midjourney v6.1 / Claude 3.5 Sonnet',
                'tags' => 'Jewelry, Gold, Diamond, Gemstone, Macro, Luxury, Studio Lighting, Commercial',
                'cover_image' => 'handcrafted-22k-gold-polki-chandelier-earrings-display-stand-prompt-11793629575kmimkan2ay.jpg',
                'media' => [
                    'uploads/preview/handcrafted-22k-gold-polki-chandelier-earrings-display-stand-prompt-11793629575kmimkan2ay.jpg',
                    'uploads/preview/heritage-royal-jadau-chandelier-earring-studio-banner-prompt-11793629569i93emijyck.jpg',
                    'uploads/preview/high-jewelry-ornate-chandelier-earring-technical-specifications-infographic-prompt-11793629578nv9dhxah6o.jpg',
                    'uploads/preview/royal-heritage-meenakari-earrings-features-and-craftsmanship-infographic-prompt-11793629581r1116hyoq8.jpg',
                ],
                'prompt' => "You are a master commercial jewelry photographer. Strictly lock subject geometry, 100mm f/8 macro lens depth of field, micro facet caustic reflections, polarized studio softbox highlights, and clean black acrylic podium.",
                'recipes' => [
                    'midjourney' => 'Commercial luxury jewelry macro photography of [PRODUCT_NAME], resting on dark polished obsidian with soft golden edge lighting, 100mm macro f/8 lens, crystalline gemstone refraction --ar 3:4 --v 6.1 --style raw',
                    'claude_params' => ['gemstone_cut' => 'faceted', 'metal_type' => '22k_yellow_gold', 'lighting_mood' => 'dramatic_rim']
                ],
            ],
            [
                'category_id' => 3, // Fashion & Apparel
                'title' => 'Indian Ethnic & Saree Drape Studio',
                'slug' => 'indian-ethnic-saree-drape-studio',
                'category' => 'image',
                'short_description' => 'Produce royal heritage silk saree and lehenga fashion campaigns with authentic zari borders, fabric fall physics, and palace architectural backdrops.',
                'description' => "Transform flat-lay garments or mannequin apparel photos into magazine-cover Indian ethnic fashion campaigns.\n\n### Art Direction & Visual Blueprint\n- **Fabric Fall & Pleat Physics:** Simulates natural gravity and drape curvature on Kanjivaram, Banarasi, and Chanderi silks.\n- **Zari Metallic Weave Fidelity:** Keeps intricate gold and silver thread borders sharp without digital blur.\n- **Heritage Ambient Lighting:** Soft golden-hour sunlight streaming through Jodhpur jharokha latticework.\n- **Commercial Cost Efficiency:** Delivers full catalog-ready lookbooks without hiring model crews or booking heritage forts.",
                'ai_platform' => 'Flux.1 Dev',
                'platform_version' => 'Flux.1 Dev / Claude 3.5',
                'tags' => 'Ethnic, Saree, Drape, Fashion, Silk, Heritage, Indian, Apparel',
                'cover_image' => 'bridal-kundan-chandelier-earrings-on-model-lifestyle-prompt-11793629573zfgomjgeuo.jpg',
                'media' => [
                    'uploads/preview/bridal-kundan-chandelier-earrings-on-model-lifestyle-prompt-11793629573zfgomjgeuo.jpg',
                    'uploads/preview/heritage-royal-jadau-chandelier-earring-studio-banner-prompt-11793629569i93emijyck.jpg',
                    'uploads/preview/handcrafted-22k-gold-polki-chandelier-earrings-display-stand-prompt-11793629575kmimkan2ay.jpg',
                    'uploads/preview/beauty-model-holding-cleanser-with-gel-swatch-11787919776igzb3wvkvc.jpeg',
                ],
                'prompt' => "You are a lead fashion art director for premium Indian ethnic wear. Model garment with accurate drape physics, authentic pleats, regal heritage archways, and warm ambient sunlight.",
                'recipes' => [
                    'flux_dev' => 'Editorial fashion photography, Indian model wearing [GARMENT_TYPE], intricate zari embroidery, heritage stone palace courtyard, soft afternoon sunlight, shot on Hasselblad H6D-100c --ar 3:4',
                    'variables' => ['fabric' => 'pure_silk', 'backdrop' => 'heritage_courtyard', 'mood' => 'royal_festive']
                ],
            ],
            [
                'category_id' => 6, // Skincare & Cosmetics
                'title' => 'Skincare & Cosmetics Liquid Texture Studio',
                'slug' => 'skincare-cosmetics-liquid-texture',
                'category' => 'image',
                'short_description' => 'Highlight translucent serum droplets, creamy foam swirls, and clean botanical podiums for D2C skincare brands.',
                'description' => "Capture the sensory texture of cosmetic creams, serums, and cleansers with microscopic droplet caustics and clean cosmetic studio lighting.\n\n### Art Direction & Visual Blueprint\n- **Viscosity Shaders:** Accurately renders lightweight hyaluronic serum drops, thick whipped creams, and micro-gel bubbles.\n- **Backlit Liquid Caustics:** Uses dual diffused edge-lighting to illuminate liquid bottles from within.\n- **Botanical Podiums:** Smooth pastel ceramic pedestals accented with fresh dew drops and natural ingredients.\n- **Brand Label Integrity:** Keeps packaging borders, pump nozzles, and brand typography pixel-precise.",
                'ai_platform' => 'Google Gemini',
                'platform_version' => 'Google Gemini Imagen 3 / Midjourney v6.1',
                'tags' => 'Skincare, Cosmetics, Serum, Droplets, Texture, Beauty, Commercial, D2C',
                'cover_image' => 'beauty-model-holding-cleanser-with-gel-swatch-11787919776igzb3wvkvc.jpeg',
                'media' => [
                    'uploads/preview/beauty-model-holding-cleanser-with-gel-swatch-11787919776igzb3wvkvc.jpeg',
                    'uploads/preview/facial-cleanser-top-down-shot-with-gel-swatch-11787919058pc2e1voiqm.jpeg',
                    'uploads/preview/skincare-cleanser-bottle-in-hand-studio-shot-11787919474a04ozx7hbe.jpeg',
                    'uploads/preview/facial-cleanser-shot-on-yellow-podium-with-foam-11787918393fq1eu7knec.jpeg',
                ],
                'prompt' => "Commercial cosmetic photoshoot expert. Render high-viscosity liquid textures, translucent glass bottles, pristine surface caustics, and pastel studio lighting.",
                'recipes' => [
                    'gemini' => 'Clean commercial beauty packshot of [PRODUCT_NAME], resting on a smooth cream travertine pedestal with glossy serum droplets and fresh water caustics, diffused softbox lighting --ar 3:4',
                    'variables' => ['texture' => 'hydrating_gel', 'pedestal' => 'travertine', 'finish' => 'dewy_gloss']
                ],
            ],
            [
                'category_id' => 7, // Cinematic Motion
                'title' => 'Dynamic Beverage Splash & Macro Loop',
                'slug' => 'dynamic-beverage-splash-macro-loop',
                'category' => 'video',
                'short_description' => 'Produce 120fps high-speed commercial beverage advertisements with explosive liquid splashes, ice condensation, and smooth camera rotations for Runway Gen-3 and Kling AI.',
                'description' => "Create broadcast-ready slow-motion beverage commercials without a ₹2,50,000+ high-speed commercial studio shoot.\n\n### Video Art Direction Blueprint\nProducing fluid simulations with AI video generators requires precise motion-brush and camera velocity descriptors. This skill provides verified prompt structures that isolate your can or bottle while animating ultra-crisp liquid splash coronas and condensation droplets in 120fps slow motion.\n\n- **Motion Vector Coordinates:** Calibrated pan, zoom, and tilt parameters for Runway Gen-3 Alpha and Kling 1.5.\n- **Condensation Shaders:** Hyper-detailed water beading and frost shaders tailored for cold beverages, perfumes, and luxury spirits.\n- **Commercial Consistency:** Delivers high-conversion social video loops and hero ad banners effortlessly.",
                'ai_platform' => 'Runway Gen-3',
                'platform_version' => 'Runway Gen-3 Alpha / Kling AI 1.5',
                'tags' => 'Video, Beverage, Slow Motion, Splash, Runway, Kling, 120fps, High Speed',
                'cover_image' => 'beverage-cans-floating-shot-with-squeezed-berry-dripping-11788002282gwrmgomf9c.jpeg',
                'media' => [
                    'uploads/preview/beverage-cans-floating-shot-with-squeezed-berry-dripping-11788002282gwrmgomf9c.jpeg',
                    'uploads/preview/beverage-can-close-up-with-model-on-tennis-court-11788002284fme7txpqn6.jpeg',
                    'uploads/preview/beverage-can-in-hand-over-blackberry-fruit-flat-lay-11788002285n10ny1dznc.jpeg',
                    'uploads/preview/chilled-soda-can-in-ice-chest-with-hand-and-blackberries-11788002283ajckkxxuwe.jpeg',
                ],
                'prompt' => "Ultra slow-motion 120fps commercial beverage camera operator. Lock can geometry, animate crystal liquid splash coronas, ice cube bounces, and smooth 360 rotation.",
                'recipes' => [
                    'runway' => 'Slow motion 120fps product commercial of cold [PRODUCT_NAME], water splash crown exploding in mid-air with condensation beads, dynamic studio rim lighting',
                    'variables' => ['liquid' => 'sparkling_berry', 'camera' => 'orbital_zoom', 'framerate' => '120fps']
                ],
            ],
            [
                'category_id' => 1, // Commercial Packshots
                'title' => 'Amazon A+ Infographic & Feature Callout Studio',
                'slug' => 'amazon-a-plus-infographic-callout',
                'category' => 'image',
                'short_description' => 'Generate high-converting Amazon EBC & A+ Content modules with structured ingredient callouts, exploded component views, and clean white-podium dimensions.',
                'description' => "Stop losing Amazon conversions to cluttered product infographics. This skill generates standardized, conversion-tested Amazon A+ content modules that communicate key product benefits with maximum readability.\n\n### Art Direction & Visual Blueprint\n- **Conversion-Optimized Hierarchy:** Clear headline zones, 3-point feature callouts, and clean dimension lines.\n- **Exploded Component Visualization:** Shows inner botanical extracts, capsule layers, or mechanical parts.\n- **Amazon Compliance Guaranteed:** Pure 255-white background anchors and high-DPI crisp typography layout.\n- **Zero External Agency Delay:** Create an entire 7-image Amazon listing gallery in under 30 minutes.",
                'ai_platform' => 'Claude AI',
                'platform_version' => 'Claude 3.5 Sonnet / Midjourney v6.1',
                'tags' => 'Amazon, A+ Content, Infographic, EBC, E-commerce, Marketplace, Features',
                'cover_image' => 'high-jewelry-ornate-chandelier-earring-technical-specifications-infographic-prompt-11793629578nv9dhxah6o.jpg',
                'media' => [
                    'uploads/preview/high-jewelry-ornate-chandelier-earring-technical-specifications-infographic-prompt-11793629578nv9dhxah6o.jpg',
                    'uploads/preview/royal-heritage-meenakari-earrings-features-and-craftsmanship-infographic-prompt-11793629581r1116hyoq8.jpg',
                    'uploads/preview/effervescent-supplement-tube-flat-lay-with-fresh-slices-11787989316bco04ypoov.jpeg',
                    'uploads/preview/effervescent-supplement-tube-balancing-on-glass-bottles-117879893189uu1hpn9ma.jpeg',
                ],
                'prompt' => "You are an Amazon marketplace visual conversion expert. Produce clean A+ infographic layouts with ingredient callouts, technical dimensions, and clear benefit hierarchy.",
                'recipes' => [
                    'infographic' => 'Amazon A+ commercial product infographic for [PRODUCT_NAME], exploded view showing natural active ingredients, sleek callout pointers, minimalist white studio background --ar 3:4 --v 6.1',
                    'variables' => ['feature_1' => 'ingredient_purity', 'feature_2' => 'absorption_rate', 'feature_3' => 'clinically_proven']
                ],
            ],
            [
                'category_id' => 2, // Festive & Culture
                'title' => 'Festive Commercial Packshot Studio',
                'slug' => 'festive-commercial-packshot-studio',
                'category' => 'image',
                'short_description' => 'Transform ordinary product packshots into rich festive campaign visuals with brass lamps, marigolds, and warm golden rim lighting. Preserves exact product label integrity.',
                'description' => "Turn basic e-commerce product photos into lavish festive advertisements with authentic cultural elegance.\n\n### Art Direction & Visual Blueprint\nGeneric AI image prompts fail when tasked with festive commercial visuals: they hallucinate random shapes, mutate brand logos, and produce exaggerated cartoons. This AI Skill utilizes an engineered 3-stage prompt pipeline developed by commercial art directors:\n\n1. **Subject Geometry Anchor:** Strictly locks the bounding box, label typography, and aspect ratio of your uploaded bottle, container, or garment.\n2. **Studio Softbox & Rim Lighting:** Simulates dual Profoto softboxes with a warm tungsten back-rim to highlight product edges against rich decorative backdrops.\n3. **Authentic Cultural Accents:** Balanced Indian cultural elements—marigold petals, brass deepams, raw silk fabrics, and festive bokeh without cluttering the primary subject.\n4. **Commercial Cost Savings:** Replaces ₹2,50,000+ festival studio bookings with an automated 2-minute workflow.",
                'ai_platform' => 'Claude AI',
                'platform_version' => 'Claude 3.5 Sonnet / Midjourney v6.1',
                'tags' => 'Festive, Commercial, Diwali, Packshot, Studio Lighting, Luxury, Tea, Skincare',
                'cover_image' => 'festive-commercial-packshot.jpg',
                'media' => [
                    'uploads/skills/covers/festive-commercial-packshot.jpg',
                    'uploads/preview/bridal-kundan-chandelier-earrings-on-model-lifestyle-prompt-11793629573zfgomjgeuo.jpg',
                    'uploads/preview/beauty-model-holding-cleanser-with-gel-swatch-11787919776igzb3wvkvc.jpeg',
                    'uploads/preview/multivitamin-lifestyle-portrait-with-smiling-woman-11788272233zxmdxnio7u.jpeg',
                ],
                'prompt' => "Senior commercial lighting director for festival marketing campaigns. Transform raw product photos into studio-grade advertising visuals without distorting label geometry or branding.",
                'recipes' => [
                    'midjourney' => 'Commercial studio packshot of [PRODUCT_NAME], resting on dark teakwood surrounded by warm brass oil lamps and marigold garlands, dramatic warm rim lighting, soft depth of field --ar 3:4 --v 6.1',
                    'variables' => ['props' => 'brass_diyas', 'florals' => 'orange_marigold', 'lighting' => 'golden_hour_tungsten']
                ],
            ],
            [
                'category_id' => 3, // Fashion & Apparel
                'title' => 'Footwear Dynamic Action & Terrain Studio',
                'slug' => 'footwear-dynamic-action-terrain',
                'category' => 'image',
                'short_description' => 'Elevate sneakers, running shoes, and leather boots with dynamic motion particles, rocky outdoor terrains, and high-impact sports advertising angles.',
                'description' => "Capture the explosive energy of athletic sneakers and rugged outdoor boots with hyper-dynamic lighting, splashing mud, and airborne dust particles.\n\n### Art Direction & Visual Blueprint\n- **Motion Physics & Particle Explosions:** Generates realistic gravel kick-ups, water puddles, and smoke trails that frame the shoe.\n- **Sole Grip & Texture Lock:** Highlights tread patterns, carbon fiber plates, and stitching details with precision edge-lighting.\n- **Dynamic Low-Angle Perspectives:** Low-angle 24mm wide-angle hero shots that make footwear feel powerful and athletic.\n- **High-Converting Ad Ready:** Perfect for Instagram Story ads, Nike/Adidas-style campaign banners, and D2C landing pages.",
                'ai_platform' => 'Flux.1 Dev',
                'platform_version' => 'Flux.1 Dev / Midjourney v6.1',
                'tags' => 'Footwear, Sneakers, Action, Sports, Terrain, Dynamic, Commercial, Shoes',
                'cover_image' => 'athlete-protein-powder-hero-portrait-with-fitness-model-117879872614khv8xs8vy.jpeg',
                'media' => [
                    'uploads/preview/athlete-protein-powder-hero-portrait-with-fitness-model-117879872614khv8xs8vy.jpeg',
                    'uploads/preview/fitness-lifestyle-scene-with-model-and-gear-11788010020q4sv4gmjaw.jpeg',
                    'uploads/preview/fitness-model-holding-supplement-and-mat-11788010019la7aa42o7b.jpeg',
                    'uploads/preview/fitness-model-kissing-protein-powder-tub-studio-shot-11787987262swnlpkdtfo.jpeg',
                ],
                'prompt' => "Sports advertising art director. Render athletic footwear in dynamic action suspension, dirt particles kicking off tread, dramatic hard side-lighting, and high-speed shutter feel.",
                'recipes' => [
                    'flux' => 'Commercial sports advertisement hero shot of [SHOE_MODEL], suspended mid-air over wet rocky trail terrain, water droplets splashing off rubber outsole, dramatic high-contrast side lighting --ar 3:4',
                    'variables' => ['terrain' => 'wet_rocky_trail', 'lighting' => 'dramatic_hard_rim', 'particle_fx' => 'water_splash']
                ],
            ],
            [
                'category_id' => 1, // Commercial Packshots
                'title' => 'Luxury Watch Reflection & Bezel Studio',
                'slug' => 'luxury-watch-reflection-bezel-studio',
                'category' => 'image',
                'short_description' => 'Produce horology-grade luxury watch photography with glare-controlled sapphire crystal reflections, brushed steel textures, and gradient cyclorama backdrops.',
                'description' => "Photographing luxury timepieces requires mastering specular highlights on reflective metal bezels and curved sapphire crystals. This skill delivers Swiss horology catalog precision.\n\n### Art Direction & Visual Blueprint\n- **Anti-Reflective Sapphire Crystal Physics:** Allows dial indicators, date windows, and hands to remain crisp without blinding flare.\n- **Brushed Steel & Ceramic Luster:** Separates satin-brushed case finishes from mirror-polished chamfers with directional strip softboxes.\n- **The Iconic 10:10 Dial Standard:** Automatically configures watch hands to the timeless aesthetic harmony standard.\n- **Commercial Studio Substitute:** Eliminates ₹2,50,000+ specialized watch photography gear rentals and multi-exposure focus stacking.",
                'ai_platform' => 'Midjourney v6.1',
                'platform_version' => 'Midjourney v6.1 / Claude 3.5 Sonnet',
                'tags' => 'Watch, Horology, Luxury, Swiss, Bezel, Reflections, Timepiece, Commercial',
                'cover_image' => 'effervescent-supplement-tube-on-clear-pedestal-with-drink-117879893168y02p8ivlv.jpeg',
                'media' => [
                    'uploads/preview/effervescent-supplement-tube-on-clear-pedestal-with-drink-117879893168y02p8ivlv.jpeg',
                    'uploads/preview/creative-torn-paper-beverage-can-shot-with-fruit-core-11788002286i8hqcgxkxn.jpeg',
                    'uploads/preview/conditioner-bottle-on-pool-float-with-water-caustics-11790755762ncsxn97ubh.jpeg',
                    'uploads/preview/effervescent-supplement-tube-balancing-on-glass-bottles-117879893189uu1hpn9ma.jpeg',
                ],
                'prompt' => "Swiss horology commercial photographer. Precision lighting on luxury watch dial, perfectly angled hands at 10:10, crisp sapphire reflections, and brushed metal contrast.",
                'recipes' => [
                    'midjourney' => 'Horology catalog commercial photography of luxury [WATCH_MODEL], brushed stainless steel case resting on dark brushed slate, dual strip softbox reflections, 100mm f/11 studio shot --ar 3:4 --v 6.1 --style raw',
                    'variables' => ['bezel' => 'ceramic_black', 'dial' => 'sunburst_blue', 'lighting' => 'dual_strip_softbox']
                ],
            ],
        ];

        foreach ($skillsData as $index => $item) {
            $zipInfo = $createZip($item['slug'], $item['title'], $item['ai_platform'], $item['prompt'], $item['recipes']);

            // Upsert skill record
            $existing = DB::table('skills')->where('slug', $item['slug'])->first();

            $skillFields = [
                'category_id' => $item['category_id'],
                'title' => $item['title'],
                'slug' => $item['slug'],
                'category' => $item['category'],
                'short_description' => $item['short_description'],
                'description' => $item['description'],
                'ai_platform' => $item['ai_platform'],
                'platform_version' => $item['platform_version'],
                'tags' => $item['tags'],
                'cover_image' => $item['cover_image'],
                'preview_images' => json_encode([]),
                'preview_video_url' => $item['category'] === 'video' ? 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4' : null,
                'usage_instructions' => "1. Download and extract `{$zipInfo['name']}`.\n2. Open your preferred AI platform ({$item['ai_platform']}).\n3. Copy the system prompt instructions from `System_Prompt_Instructions.txt`.\n4. Input your product details and run the workflow.\n5. Download high-resolution commercial assets directly.",
                'zip_file_path' => $zipInfo['path'],
                'zip_file_name' => $zipInfo['name'],
                'file_size' => $zipInfo['size'],
                'version' => '1.0.0',
                'status' => 'published',
                'is_featured' => 1,
                'sort_order' => $index + 1,
                'views_count' => rand(120, 480),
                'downloads_count' => rand(30, 95),
                'updated_at' => $now,
            ];

            if ($existing) {
                DB::table('skills')->where('id', $existing->id)->update($skillFields);
                $skillId = $existing->id;
            } else {
                $skillFields['created_at'] = $now;
                $skillId = DB::table('skills')->insertGetId($skillFields);
            }

            // Sync Skill Media items
            DB::table('skill_media')->where('skill_id', $skillId)->delete();

            foreach ($item['media'] as $sortIdx => $mediaPath) {
                $isVid = str_ends_with($mediaPath, '.mp4');
                DB::table('skill_media')->insert([
                    'skill_id' => $skillId,
                    'media_type' => $isVid ? 'video' : 'image',
                    'file_path' => $mediaPath,
                    'thumbnail_path' => $isVid ? null : $mediaPath,
                    'title' => $item['title'] . ' - Angle #' . ($sortIdx + 1),
                    'sort_order' => $sortIdx,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
