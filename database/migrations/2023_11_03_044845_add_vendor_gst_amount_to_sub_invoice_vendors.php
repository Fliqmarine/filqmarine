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
        Schema::table('sub_invoice_vendors', function (Blueprint $table) {
            $table->string('vendor_gst_amount')->default(0)->after('vendor_gst');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sub_invoice_vendors', function (Blueprint $table) {
            $table->dropColumn('vendor_gst_amount');
        });
    }
};
