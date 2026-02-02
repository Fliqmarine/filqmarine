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
        Schema::create('g_l_code_sub_children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gl_code_parent_id')->nullable();
            $table->foreignId('gl_code_child_id')->nullable();
            $table->string('name')->nullable();
            $table->string('code')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_l_code_sub_children');
    }
};
