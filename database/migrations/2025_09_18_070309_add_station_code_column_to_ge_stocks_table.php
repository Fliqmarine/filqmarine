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
        Schema::table('ge_stocks', function (Blueprint $table) {
            $table->foreignId('station_code')->nullable()->after('delivery_date');
            $table->string('stock_status')->nullable()->after('station_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ge_stocks', function (Blueprint $table) {
            $table->dropColumn(['station_code','stock_status']);
        });
    }
};
