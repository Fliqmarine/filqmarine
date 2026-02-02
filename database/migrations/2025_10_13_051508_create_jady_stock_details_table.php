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
        Schema::create('jady_stock_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jady_stock_id')->nullable();
            $table->string('pieces')->nullable();
            $table->string('length')->nullable();
            $table->string('width')->nullable();
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('cw_air')->nullable();
            $table->string('cw_courier')->nullable();
            $table->string('cbm')->nullable();
            $table->string('cargo_description')->nullable();
            $table->string('cargo_type')->nullable();
            $table->string('unit_price')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jady_stock_details');
    }
};
