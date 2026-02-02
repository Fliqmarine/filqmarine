<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tariff_templates', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->string('mode_of_transport')->nullable();
            $table->string('currency')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tariff_templates');
    }
};
