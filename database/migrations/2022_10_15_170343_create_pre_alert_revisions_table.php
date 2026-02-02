<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pre_alert_revisions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pre_alert_id')->nullable();
            $table->string('revision')->nullable();
            $table->text('comment')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pre_alert_revisions');
    }
};
