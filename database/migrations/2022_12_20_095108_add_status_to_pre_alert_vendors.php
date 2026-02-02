<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pre_alert_vendors', function (Blueprint $table) {
            $table->string('vendor_invoice')->nullable()->after('invoice_id');
            $table->date('vendor_invoice_date')->nullable()->after('vendor_invoice');
            $table->string('status')->nullable()->after('vendor_po');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pre_alert_vendors', function (Blueprint $table) {
            $table->dropColumn([
                'vendor_invoice',
                'vendor_invoice_date',
                'status'
            ]);
        });
    }
};
