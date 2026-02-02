<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('email_alerts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('manifest_id')->nullable();
            $table->foreignId('pre_alert_id')->nullable();
            $table->foreignId('stock_entry_id')->nullable();
            $table->text('reply_to')->nullable();
            $table->text('send_to')->nullable();
            $table->text('cc_mail')->nullable();
            $table->text('subject')->nullable();
            $table->text('content')->nullable();
            $table->boolean('is_from_manifest')->default('0');
            $table->boolean('is_from_pre_alert')->default('0');
            $table->boolean('is_from_manifest_remainder')->default('0');
            $table->boolean('is_from_stock_remainder')->default('0');
            $table->boolean('is_from_prealert_remainder')->default('0');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('email_alerts');
    }
};
