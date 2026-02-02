<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_id')->nullable();
            $table->foreignId('quote_id')->nullable();
            $table->foreignId('manifest_id')->nullable();
            $table->foreignId('pre_alert_id')->nullable();
            $table->foreignId('consignee_id')->nullable();
            $table->foreignId('client_id')->nullable();
            $table->foreignId('vessel_id')->nullable();
            $table->foreignId('supplier_id')->nullable();
            $table->foreignId('origin_station_id')->nullable();
            $table->foreignId('destination_station_id')->nullable();
            $table->string('vessel_po')->nullable();
            $table->string('mode_of_arrival')->nullable();
            $table->date('arrival_date')->nullable();
            $table->string('transit_no')->nullable();
            $table->string('stock_status')->nullable();
            $table->string('status')->nullable();
            $table->boolean('active')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stocks');
    }
};
