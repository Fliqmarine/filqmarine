<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sub_invoice_vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_invoice_id')->nullable();
            $table->integer('vendor_id')->nullable();
            $table->string('vendor_invoice')->nullable();
            $table->string('vendor_purchase_amount')->nullable();
            $table->string('vendor_currency')->nullable();
            $table->string('vendor_gst')->nullable();
            $table->string('vendor_total_amount')->nullable();
            $table->string('vendor_final_amount')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_invoice_vendors');
    }
};
