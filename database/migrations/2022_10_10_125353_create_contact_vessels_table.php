<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('contact_vessels', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contact_list_id');
            $table->string('vessel_code')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('slug')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('imo_no')->nullable();
            $table->string('ship_id')->nullable();
            $table->string('ship_label')->nullable();
            $table->string('ship_desc')->nullable();
            $table->string('vessel_flag')->nullable();
            $table->integer('vessel_type')->nullable();
            $table->string('built_year')->nullable();
            $table->text('budget')->nullable();
            $table->foreignId('currency_id')->nullable();
            $table->string('frequency')->nullable();
            $table->string('client_pic_name')->nullable();
            $table->string('client_pic_email')->nullable();
            $table->string('client_pic_telephone')->nullable();
            $table->string('supt_name')->nullable();
            $table->string('supt_email')->nullable();
            $table->string('supt_telephone')->nullable();
            $table->string('renamed_vessel_name')->nullable();
            $table->text('billing_address')->nullable();
            $table->boolean('active')->nullable()->default(1);
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_vessels');
    }
};
