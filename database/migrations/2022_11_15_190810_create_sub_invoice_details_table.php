<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('sub_invoice_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('main_invoice_id')->nullable();
            $table->foreignId('sub_invoice_id')->nullable();
            $table->text('description')->nullable();
            $table->string('currency')->nullable();
            $table->string('total_amount')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('unit_price')->nullable();
            $table->string('total_price')->nullable();
            $table->string('usd_net_value')->nullable();
            $table->string('gst')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sub_invoice_details');
    }
};
