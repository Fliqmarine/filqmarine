<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('stock_entries', function (Blueprint $table) {
            $table->id();

            $table->string('stock_entry_no')->nullable();
            $table->foreignId('station_code')->nullable();
            $table->dateTime('arrival_date')->nullable();
            $table->dateTime('entry_date')->nullable();
            $table->string('vessel')->nullable();
            $table->string('client')->nullable();
            $table->foreignId('supplier')->nullable();
            $table->text('vessel_po_no')->nullable();
            $table->foreignId('cargo')->nullable();
            $table->string('cargo_hsn')->nullable();
            $table->string('country')->nullable();
            $table->string('transit_no')->nullable();
            $table->string('package_type')->nullable();
            $table->string('status')->nullable();
            $table->string('repacking_status')->nullable();
            $table->text('repacking_status_remarks')->nullable();
            $table->string('fumigation_status')->nullable();
            $table->string('no_of_pieces')->nullable();
            $table->string('total_weight')->nullable();
            $table->string('currency')->nullable();
            $table->string('cargo_value')->nullable();
            $table->string('cargo_charges')->nullable();
            $table->string('mode_of_arrival')->nullable();
            $table->string('pickup_status')->nullable();
            $table->string('storage_type')->nullable();
            $table->text('comments')->nullable();
            $table->string('eu_reference')->nullable();
            $table->date('t1_validity_date')->nullable();
            $table->date('exa_validity_date')->nullable();
            $table->boolean('is_approved')->default('0');
            $table->boolean('is_remainder_mail_sent')->default('0');
            $table->integer('remainder_count')->default('0');
            $table->boolean('active')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_entries');
    }
};
