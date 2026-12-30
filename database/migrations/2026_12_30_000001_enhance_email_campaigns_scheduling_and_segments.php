<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('email_campaigns')) {
            return;
        }

        // Convert enum columns to flexible VARCHARs so 'scheduled' status and new growth segments work cleanly
        DB::statement("ALTER TABLE `email_campaigns` MODIFY COLUMN `status` VARCHAR(32) NOT NULL DEFAULT 'draft'");
        DB::statement("ALTER TABLE `email_campaigns` MODIFY COLUMN `target_segment` VARCHAR(64) NOT NULL DEFAULT 'all_verified'");

        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->index(['status', 'scheduled_at'], 'email_campaigns_status_scheduled_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('email_campaigns')) {
            return;
        }

        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->dropIndex('email_campaigns_status_scheduled_at_index');
        });
    }
};
