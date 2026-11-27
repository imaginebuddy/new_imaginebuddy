<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add skills_download_access to plans table
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'skills_download_access')) {
                $table->tinyInteger('skills_download_access')->default(0)->after('downloadable_content');
            }
        });

        // Seed new plan: Pro Photography + AI Skills Access
        $existingPlan = DB::table('plans')->where('plan_id', 'pro_skills_399')->first();
        if (!$existingPlan) {
            DB::table('plans')->insert([
                'plan_id' => 'pro_skills_399',
                'name' => 'Pro Photography + AI Skills Access',
                'price' => 9.00,
                'price_year' => 89.00,
                'price_inr' => 399.00,
                'price_year_inr' => 3590.00,
                'downloadable_content' => 'images_and_skills',
                'skills_download_access' => 1,
                'downloads_per_month' => 3000,
                'unused_downloads_rollover' => 0,
                'license' => 'regular',
                'download_limits' => 100,
                'popular' => 1,
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('plans')->where('plan_id', 'pro_skills_399')->update([
                'skills_download_access' => 1,
                'price' => 9.00,
                'price_year' => 89.00,
                'price_inr' => 399.00,
                'price_year_inr' => 3590.00,
            ]);
        }

        // 2. Create skill_categories table
        if (!Schema::hasTable('skill_categories')) {
            Schema::create('skill_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('slug', 100)->unique();
                $table->enum('type', ['image', 'video', 'both'])->default('both');
                $table->text('description')->nullable();
                $table->string('icon', 100)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->enum('status', ['0', '1'])->default('1');
                $table->timestamps();
            });

            // Seed default categories
            $now = now();
            DB::table('skill_categories')->insert([
                ['name' => 'Commercial Packshots', 'slug' => 'commercial-packshots', 'type' => 'image', 'sort_order' => 1, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Festive & Culture', 'slug' => 'festive-and-culture', 'type' => 'image', 'sort_order' => 2, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Fashion & Apparel', 'slug' => 'fashion-and-apparel', 'type' => 'both', 'sort_order' => 3, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Food & Beverage', 'slug' => 'food-and-beverage', 'type' => 'both', 'sort_order' => 4, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Tech & Gadgets', 'slug' => 'tech-and-gadgets', 'type' => 'both', 'sort_order' => 5, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Skincare & Cosmetics', 'slug' => 'skincare-and-cosmetics', 'type' => 'image', 'sort_order' => 6, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Cinematic Motion', 'slug' => 'cinematic-motion', 'type' => 'video', 'sort_order' => 7, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Product Video Loops', 'slug' => 'product-video-loops', 'type' => 'video', 'sort_order' => 8, 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 3. Create skills table
        if (!Schema::hasTable('skills')) {
            Schema::create('skills', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('title', 255);
                $table->string('slug', 255)->unique();
                $table->enum('category', ['image', 'video'])->default('image');
                $table->text('short_description');
                $table->longText('description');
                $table->string('ai_platform', 100);
                $table->string('platform_version', 50)->nullable();
                $table->text('tags')->nullable();
                $table->string('cover_image', 255);
                $table->longText('preview_images')->nullable(); // JSON
                $table->string('preview_video_url', 500)->nullable();
                $table->longText('usage_instructions')->nullable();
                $table->string('zip_file_path', 500);
                $table->string('zip_file_name', 255);
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('version', 50)->default('1.0.0');
                $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
                $table->boolean('is_featured')->default(0);
                $table->unsignedInteger('sort_order')->default(0);
                $table->unsignedInteger('views_count')->default(0);
                $table->unsignedInteger('downloads_count')->default(0);
                $table->timestamps();
                $table->softDeletes();

                $table->index('category');
                $table->index('ai_platform');
                $table->index('status');
                $table->index(['is_featured', 'sort_order']);
            });
        }

        // 4. Create skill_downloads table
        if (!Schema::hasTable('skill_downloads')) {
            Schema::create('skill_downloads', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('skill_id');
                $table->unsignedBigInteger('subscription_id')->nullable();
                $table->string('skill_version', 50);
                $table->string('ip_address', 45);
                $table->text('user_agent')->nullable();
                $table->timestamp('downloaded_at')->useCurrent();

                $table->index('user_id');
                $table->index('skill_id');
                $table->index('downloaded_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_downloads');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('skill_categories');

        Schema::table('plans', function (Blueprint $table) {
            if (Schema::hasColumn('plans', 'skills_download_access')) {
                $table->dropColumn('skills_download_access');
            }
        });

        DB::table('plans')->where('plan_id', 'pro_skills_399')->delete();
    }
};
