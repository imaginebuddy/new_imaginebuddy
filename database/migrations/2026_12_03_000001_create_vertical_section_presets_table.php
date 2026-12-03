<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('vertical_section_presets')) {
            Schema::create('vertical_section_presets', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('identifier', 100)->unique();
                $table->string('route_prefix', 50)->index();
                $table->text('description')->nullable();
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->json('sections_config')->nullable();
                $table->unsignedInteger('version')->default(1);
                $table->json('previous_config')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        // Seed the 6 initial vertical presets from config/cms_verticals.php
        $verticals = config('cms_verticals.verticals', []);
        $now = now();

        foreach ($verticals as $key => $cfg) {
            $exists = DB::table('vertical_section_presets')
                ->where('identifier', $key)
                ->exists();

            if (!$exists) {
                DB::table('vertical_section_presets')->insert([
                    'name' => $cfg['label'] ?? ucwords(str_replace('-', ' ', $key)),
                    'identifier' => $key,
                    'route_prefix' => $key,
                    'description' => $cfg['description'] ?? null,
                    'notes' => 'Initial system preset seeded from cms_verticals config.',
                    'is_active' => true,
                    'sections_config' => json_encode($cfg['sections'] ?? []),
                    'version' => 1,
                    'previous_config' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vertical_section_presets');
    }
};
