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
        Schema::create('jady_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('stock_id')->nullable();
            $table->foreignId('vessel_id')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('po_no')->nullable();
            $table->string('supplier')->nullable();
            $table->string('cargo_value')->nullable();
            $table->string('cargo_location')->nullable();
            $table->string('mode_of_arrival')->nullable();
            $table->string('transit_id')->nullable();
            $table->date('entry_date')->nullable();
            $table->string('custom_reference')->nullable();
            $table->boolean('is_dg')->default(0)->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jady_stocks');
    }
};
