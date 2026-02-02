<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('quote_tariff_charges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quote_id')->nullable();
            $table->string('hub_total_kg')->nullable();
            $table->string('hub_no_of_orders')->nullable();
            $table->string('client_total_kg')->nullable();
            $table->string('client_no_of_orders')->nullable();
            $table->string('total_hub_rate')->nullable();
            $table->string('total_hub_price')->nullable();
            $table->string('total_client_rate')->nullable();
            $table->string('total_client_price')->nullable();
            $table->string('currency')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quote_tariff_charges');
    }
};
