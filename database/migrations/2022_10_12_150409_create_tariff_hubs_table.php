<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tariff_hubs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('station_id')->nullable();
            $table->foreignId('tariff_template_id')->nullable();
            $table->foreignId('tariff_id')->nullable();
            $table->string('rate')->nullable();
            $table->string('amount')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tariff_hubs');
    }
};
