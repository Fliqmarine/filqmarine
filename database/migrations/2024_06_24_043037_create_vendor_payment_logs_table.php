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
        Schema::create('vendor_payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_payment_id')->nullable();
            $table->foreignId('prealert_vendor_id')->nullable();
            $table->foreignId('model_id')->nullable();
            $table->string('vendor_model_id')->nullable();
            $table->text('description')->nullable();
            $table->string('bank_ref')->nullable();
            $table->string('vendor_bank_ref')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->foreignId('deleted_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vendor_payment_logs');
    }
};
