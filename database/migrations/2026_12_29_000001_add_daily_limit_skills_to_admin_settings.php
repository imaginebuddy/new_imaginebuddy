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
        if (Schema::hasTable('admin_settings') && !Schema::hasColumn('admin_settings', 'daily_limit_skills')) {
            Schema::table('admin_settings', function (Blueprint $table) {
                $table->unsignedInteger('daily_limit_skills')->default(5)->after('daily_limit_prompts');
            });
        }

        if (Schema::hasTable('skill_downloads')) {
            Schema::table('skill_downloads', function (Blueprint $table) {
                $table->index(['user_id', 'downloaded_at'], 'skill_downloads_user_downloaded_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('skill_downloads')) {
            Schema::table('skill_downloads', function (Blueprint $table) {
                $table->dropIndex('skill_downloads_user_downloaded_idx');
            });
        }

        if (Schema::hasTable('admin_settings') && Schema::hasColumn('admin_settings', 'daily_limit_skills')) {
            Schema::table('admin_settings', function (Blueprint $table) {
                $table->dropColumn('daily_limit_skills');
            });
        }
    }
};
