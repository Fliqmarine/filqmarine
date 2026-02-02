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
        Schema::create('a_p_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable();
            $table->string('vendor_inv_no')->nullable();
            $table->date('vendor_inv_date')->nullable();
            $table->date('vendor_due_date')->nullable();
            $table->string('invoice_amount')->nullable();
            $table->string('invoice_amount_usd')->nullable();
            $table->foreignId('currency_id')->nullable();
            $table->foreignId('gl_code_parent_id')->nullable();
            $table->foreignId('gl_code_child_id')->nullable();
            $table->foreignId('gl_code_sub_child_id')->nullable();
            $table->string('outstanding_amount')->nullable();
            $table->text('description')->nullable();
            $table->boolean('prepaid')->default(false);
            $table->boolean('soa_match')->default(false);
            $table->boolean('reopen_task')->default(0);
            $table->string('payment_status')->nullable();
            $table->string('status')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('a_p_expenses');
    }
};
