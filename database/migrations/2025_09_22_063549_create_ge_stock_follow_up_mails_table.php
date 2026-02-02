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
        Schema::create('ge_stock_follow_up_mails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ge_stock_id')->nullable();
            $table->foreignId('user_id')->nullable();
            $table->string('type')->nullable();
            $table->string('reminder')->nullable();
            $table->date('reminder_date')->nullable();
            $table->text('send_to')->nullable();
            $table->text('cc_mail')->nullable();
            $table->text('subject')->nullable();
            $table->text('content')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ge_stock_follow_up_mails');
    }
};
