<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('ad_hoc_quote_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ad_hoc_quote_id')->nullable();
            $table->foreignId('vessel_id')->nullable();
            $table->foreignId('client_id')->nullable();
            $table->string('length')->nullable();
            $table->string('width')->nullable();
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('pieces')->nullable();
            $table->string('dg')->nullable();
            $table->string('medicine')->nullable();
            $table->string('package_type')->nullable();
            $table->string('repacking_status')->nullable();
            $table->string('cw_air')->nullable();
            $table->string('cw_courier')->nullable();
            $table->string('cbm')->nullable();
            $table->string('chargeable_weight')->nullable();
            $table->string('cargo_type')->nullable();
            $table->boolean('status')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ad_hoc_quote_details');
    }
};
