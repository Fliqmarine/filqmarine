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
        Schema::create('ge_stock_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ge_stock_id')->constrained()->onDelete('cascade');
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->string('weight')->nullable();
            $table->string('dimension')->nullable();
            $table->boolean('is_heavy_weight')->default(false);
            $table->boolean('is_odd_size')->default(false);
            $table->boolean('is_dangerous_goods')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ge_stock_details');
    }
};
