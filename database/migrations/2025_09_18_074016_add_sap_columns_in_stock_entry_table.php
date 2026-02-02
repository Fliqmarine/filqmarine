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
        Schema::table('stock_entries', function (Blueprint $table) {
            $table->string('sap_gesco_no')->nullable()->after('eu_reference');
            $table->string('sap_priority')->nullable()->after('sap_gesco_no');
            $table->string('sap_external_ref_no')->nullable()->after('sap_priority');
            $table->string('sap_description')->nullable()->after('sap_external_ref_no');
            $table->string('sap_packing_status')->nullable()->after('sap_description');
            $table->string('sap_current_location')->nullable()->after('sap_packing_status');
            $table->date('sap_stock_date')->nullable()->after('sap_current_location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_entries', function (Blueprint $table) {
            $table->dropColumn([
                'sap_gesco_no',
                'sap_priority',
                'sap_external_ref_no',
                'sap_description',
                'sap_packing_status',
                'sap_current_location',
                'sap_stock_date',
            ]);
        });
    }
};
