<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('ad_hoc_quotes', function (Blueprint $table) {
            $table->id();

            $table->string('quote_ref')->nullable();
            $table->string('link_ref_no')->nullable();
            $table->date('request_date')->default(now())->nullable();
            $table->foreignId('client_id')->nullable();
            $table->string('vessel_id')->nullable();
            $table->foreignId('station_id')->nullable();
            $table->string('origin_airport_code')->nullable();
            $table->string('destination_airport_code')->nullable();
            $table->date('vessel_eta')->nullable();
            $table->date('vessel_etd')->nullable();
            $table->string('service_required')->nullable();
            $table->text('comment')->nullable();
            $table->boolean('status')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ad_hoc_quotes');
    }
};
