<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('manifests', function (Blueprint $table) {
            $table->id();

            $table->string('manifest_code')->nullable();
            $table->foreignId('quote_id')->nullable();
            $table->foreignId('client_id')->nullable();
            $table->string('vessel_id')->nullable();
            $table->foreignId('station_code')->nullable();
            $table->foreignId('consignee_id')->nullable();
            $table->string('consignee_airport_code')->nullable();
            $table->date('activation')->nullable();
            $table->date('deadline')->nullable();
            $table->string('mode_of_arrival')->nullable();
            $table->boolean('is_quote_request')->default(0);
            $table->text('agent_instruction')->nullable();
            $table->string('customer_po_ref')->nullable();
            $table->boolean('is_request_approved')->default(0);
            $table->string('status')->nullable();
            $table->text('notify_party')->nullable();
            $table->text('mail_pdf_token')->nullable();
            $table->boolean('is_remainder_mail_sent')->default('0');
            $table->integer('remainder_count')->default('0');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manifests');
    }
};
