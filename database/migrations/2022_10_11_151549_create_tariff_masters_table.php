<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tariff_masters', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->string('amount')->nullable();
            $table->string('calculation_rule')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tariff_masters');
    }
};
