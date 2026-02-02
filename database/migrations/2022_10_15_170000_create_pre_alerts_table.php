<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pre_alerts', function (Blueprint $table) {
            $table->id();

            $table->string('pre_alert_code')->nullable();
            $table->foreignId('manifest_id')->nullable();
            $table->foreignId('quote_id')->nullable();
            $table->string('temp_inv_no')->nullable();
            $table->foreignId('client_id')->nullable();
            $table->string('vessel_id')->nullable();
            $table->string('pre_alert_number')->nullable();
            $table->string('pre_alert_name')->nullable();
            $table->date('pre_alert_etd')->nullable();
            $table->date('pre_alert_eta')->nullable();
            $table->string('status')->nullable();
            $table->string('stage_status')->nullable();
            $table->string('comment')->nullable();
            $table->foreignId('parent_id')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pre_alerts');
    }
};
