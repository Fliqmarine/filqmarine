<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('invoice_split_ups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')->nullable();
            $table->foreignId('main_invoice_id')->nullable();
            $table->string('sub_invoice')->nullable();
            $table->string('invoice_no')->nullable();
            $table->date('invoice_date')->nullable();
            $table->string('amount')->nullable();
            $table->string('status')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoice_split_ups');
    }
};
