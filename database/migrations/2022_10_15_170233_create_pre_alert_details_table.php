<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pre_alert_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pre_alert_id')->nullable();
            $table->string('departure')->nullable();
            $table->string('departure_country')->nullable();
            $table->string('destination')->nullable();
            $table->string('destination_country')->nullable();
            $table->string('reference_no')->nullable();
            $table->date('departure_date')->nullable();
            $table->date('transit_eta')->nullable();
            $table->date('transit_ata')->nullable();
            $table->date('revised_schedule')->nullable();
            $table->text('shipment_delay_remark')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pre_alert_details');
    }
};
