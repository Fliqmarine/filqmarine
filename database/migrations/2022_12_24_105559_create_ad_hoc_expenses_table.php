<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('ad_hoc_expenses', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date')->nullable();
            $table->string('vendor_name')->nullable();
            $table->foreignId('currency_id')->nullable();
            $table->string('amount')->nullable();
            $table->string('purchase')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ad_hoc_expenses');
    }
};
