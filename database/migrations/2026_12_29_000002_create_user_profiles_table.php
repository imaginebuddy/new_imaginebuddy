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
        if (!Schema::hasTable('user_profiles')) {
            Schema::create('user_profiles', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('user_id')->unique();
                $table->string('phone', 30)->nullable();
                $table->string('job_role', 100)->nullable()->index();
                $table->string('industry', 100)->nullable()->index();
                $table->string('primary_purpose', 100)->nullable()->index();
                $table->string('team_size', 50)->nullable();
                $table->unsignedTinyInteger('completion_percentage')->default(0);
                $table->timestamp('profile_completed_at')->nullable()->index();
                $table->timestamp('prompt_dismissed_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
