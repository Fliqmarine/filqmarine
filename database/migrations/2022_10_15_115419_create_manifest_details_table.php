<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('manifest_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('manifest_id')->nullable();
            $table->foreignId('contact_list_id')->nullable();
            $table->foreignId('contact_vessel_id')->nullable();
            $table->foreignId('stock_entry_id')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manifest_details');
    }
};
