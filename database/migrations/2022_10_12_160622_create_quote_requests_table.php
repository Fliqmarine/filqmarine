<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();

            $table->string('quote_ref')->nullable();
            $table->string('link_ref_no');
            $table->string('vendor_name')->nullable();
            $table->string('currency')->nullable();
            $table->string('purchase_amount')->nullable();
            $table->string('usd_amount')->nullable();
            $table->string('vendor_po')->nullable();
            $table->date('request_date')->default(now())->nullable();
            $table->foreignId('client_id')->nullable();
            $table->string('vessel_id')->nullable();
            $table->foreignId('station_id')->nullable();
            $table->string('tariff_template_id')->nullable();
            $table->string('origin_country')->nullable();
            $table->string('origin_airport_code')->nullable();
            $table->string('destination_country')->nullable();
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
        Schema::dropIfExists('quote_requests');
    }
};
