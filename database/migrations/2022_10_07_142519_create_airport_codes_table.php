<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('airport_codes', function (Blueprint $table) {
            $table->id();

            $table->string('city_name')->nullable();
            $table->string('airport_code')->nullable();
            $table->string('airport_name')->nullable();
            $table->string('country_name')->nullable();
            $table->string('country_abbreviation')->nullable();
            $table->string('world_area_code')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('airport_codes');
    }
};
