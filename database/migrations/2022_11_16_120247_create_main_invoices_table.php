<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('main_invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')->nullable();
            $table->foreignId('client_id')->nullable();
            $table->string('vessel_id')->nullable();
            $table->string('invoice_no')->nullable();
            $table->string('customer_ref_no')->nullable();
            $table->string('payment_terms')->nullable();
            $table->date('invoice_date')->nullable();
            $table->date('due_date')->nullable();
            $table->text('recipient')->nullable();
            $table->text('notes')->nullable();
            $table->string('hub_amount')->nullable();
            $table->string('client_amount')->nullable();
            $table->string('invoice_amount')->nullable();
            $table->string('invoice_currency')->nullable();
            $table->string('status')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('main_invoices');
    }
};
