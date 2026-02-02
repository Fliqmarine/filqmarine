<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('sub_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('main_invoice_id')->nullable();
            $table->string('sub_invoice_no')->nullable();
            $table->foreignId('vessel_id')->nullable();
            $table->string('shipment_no')->nullable();
            $table->string('customer_ref_no')->nullable();
            $table->string('payment_terms')->nullable();
            $table->date('invoice_date')->nullable();
            $table->date('due_date')->nullable();
            $table->text('recipient')->nullable();
            $table->text('notes')->nullable();
            $table->string('chargeable_weight')->nullable();
            $table->string('invoice_amount')->nullable();
            $table->string('invoice_currency')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sub_invoices');
    }
};
