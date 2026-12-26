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
        Schema::table('skills', function (Blueprint $table) {
            if (!Schema::hasColumn('skills', 'meta_title')) {
                $table->string('meta_title', 255)->nullable()->after('tags');
            }
            if (!Schema::hasColumn('skills', 'meta_description')) {
                $table->string('meta_description', 320)->nullable()->after('meta_title');
            }
            if (!Schema::hasColumn('skills', 'faqs')) {
                $table->longText('faqs')->nullable()->after('usage_instructions');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            if (Schema::hasColumn('skills', 'faqs')) {
                $table->dropColumn('faqs');
            }
            if (Schema::hasColumn('skills', 'meta_description')) {
                $table->dropColumn('meta_description');
            }
            if (Schema::hasColumn('skills', 'meta_title')) {
                $table->dropColumn('meta_title');
            }
        });
    }
};
