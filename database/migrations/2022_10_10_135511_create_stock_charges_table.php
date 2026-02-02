<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('stock_charges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_entry_id')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('agent')->nullable();
            $table->string('invoice')->nullable();
            $table->string('charges')->nullable();
            $table->string('currency')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_charges');
    }
};
