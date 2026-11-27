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
        if (!Schema::hasTable('skill_media')) {
            Schema::create('skill_media', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('skill_id')->index();
                $table->enum('media_type', ['image', 'video'])->default('image');
                $table->string('file_path', 500);
                $table->string('thumbnail_path', 500)->nullable();
                $table->string('title', 255)->nullable();
                $table->unsignedInteger('width')->nullable();
                $table->unsignedInteger('height')->nullable();
                $table->string('aspect_ratio', 50)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();

                $table->foreign('skill_id')->references('id')->on('skills')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_media');
    }
};
