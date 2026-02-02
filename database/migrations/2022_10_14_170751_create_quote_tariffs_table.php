<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('quote_tariffs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quote_id');
            $table->foreignId('tariff_id')->nullable();
            $table->string('tariff_name')->nullable();
            $table->string('piece')->nullable();
            $table->string('quantity')->nullable();
            $table->foreignId('quote_tariff_charge_id')->nullable();
            $table->string('hub_rate')->nullable();
            $table->string('hub_amount')->nullable();
            $table->string('client_rate')->nullable();
            $table->string('client_amount')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quote_tariffs');
    }
};
