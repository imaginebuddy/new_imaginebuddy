<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('skill_hero_cards')) {
            Schema::create('skill_hero_cards', function (Blueprint $table) {
                $table->id();
                $table->unsignedTinyInteger('position')->default(1)->comment('1 to 9 matching the curved fan layout');
                $table->string('title')->nullable()->comment('Card label or prompt concept name');
                $table->string('image_path')->comment('Public path or URL to high-res showcase image');
                $table->string('alt_text')->nullable();
                $table->unsignedBigInteger('skill_id')->nullable()->comment('Optional linked skill');
                $table->string('custom_url')->nullable()->comment('Optional destination URL');
                $table->unsignedInteger('width')->nullable();
                $table->unsignedInteger('height')->nullable();
                $table->string('aspect_ratio', 20)->nullable();
                $table->unsignedTinyInteger('sort_order')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
                $table->index('position');
                $table->foreign('skill_id')->references('id')->on('skills')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_hero_cards');
    }
};
