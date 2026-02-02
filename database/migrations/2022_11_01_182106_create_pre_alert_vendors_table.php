<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pre_alert_vendors', function (Blueprint $table) {
            $table->id();

            $table->string('temp_inv_no')->nullable();
            $table->foreignId('invoice_id')->nullable();
            $table->foreignId('pre_alert_id')->nullable();
            $table->string('vendor_name')->nullable();
            $table->string('currency')->nullable();
            $table->string('purchase_amount')->nullable();
            $table->string('usd_amount')->nullable();
            $table->string('final_amount')->nullable();
            $table->string('vendor_po')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pre_alert_vendors');
    }
};
