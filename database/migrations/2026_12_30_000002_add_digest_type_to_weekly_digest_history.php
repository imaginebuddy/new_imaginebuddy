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
        if (!Schema::hasTable('weekly_digest_history')) {
            return;
        }

        Schema::table('weekly_digest_history', function (Blueprint $table) {
            if (!Schema::hasColumn('weekly_digest_history', 'digest_type')) {
                $table->string('digest_type', 32)->default('photoshoot')->after('campaign_id')->index();
            }
        });

        // Ensure status is a flexible VARCHAR(32) so both photoshoot and skills statuses work cleanly
        DB::statement("ALTER TABLE `weekly_digest_history` MODIFY COLUMN `status` VARCHAR(32) NOT NULL DEFAULT 'dispatched'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('weekly_digest_history')) {
            return;
        }

        Schema::table('weekly_digest_history', function (Blueprint $table) {
            if (Schema::hasColumn('weekly_digest_history', 'digest_type')) {
                $table->dropIndex(['digest_type']);
                $table->dropColumn('digest_type');
            }
        });
    }
};
