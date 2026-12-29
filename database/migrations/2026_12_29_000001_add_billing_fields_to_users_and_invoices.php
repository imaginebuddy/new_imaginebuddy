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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'company')) {
                $table->string('company', 150)->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address', 255)->nullable()->after('countries_id');
            }
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city', 100)->nullable()->after('address');
            }
            if (!Schema::hasColumn('users', 'zip')) {
                $table->string('zip', 30)->nullable()->after('city');
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'payment_gateway')) {
                $table->string('payment_gateway', 50)->nullable()->after('currency');
            }
            if (!Schema::hasColumn('invoices', 'gateway_txn_id')) {
                $table->string('gateway_txn_id', 191)->nullable()->after('payment_gateway');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['company', 'address', 'city', 'zip'], fn ($col) => Schema::hasColumn('users', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            $cols = array_filter(['payment_gateway', 'gateway_txn_id'], fn ($col) => Schema::hasColumn('invoices', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
