<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('contact_lists', function (Blueprint $table) {
            $table->id();

            $table->string('unique_id')->nullable();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('group_id')->nullable();
            $table->string('name')->nullable();
            $table->string('abbreviation_name')->nullable();
            $table->string('station_code')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone_no')->nullable();
            $table->string('fax_no')->nullable();
            $table->string('country')->nullable();
            $table->string('country_code')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('client_pic_name')->nullable();
            $table->string('client_pic_email')->nullable();
            $table->string('client_pic_telephone')->nullable();
            $table->string('client_pic_fax_no')->nullable();
            $table->string('account_pic_name')->nullable();
            $table->string('account_pic_email')->nullable();
            $table->string('account_pic_telephone')->nullable();
            $table->string('account_pic_fax')->nullable();
            $table->string('eori_no')->nullable();
            $table->string('custom_airport')->nullable();
            $table->string('airport_code')->nullable();
            $table->text('billing_address')->nullable();
            $table->string('payment_terms')->nullable();
            $table->foreignId('currency_id')->nullable();
            $table->string('notify_party')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('account_pic_country')->nullable();
            $table->string('account_pic_city')->nullable();
            $table->text('account_pic_instruction')->nullable();
            $table->string('credit_limit')->nullable();
            $table->string('key_pic_name')->nullable();
            $table->string('key_pic_email')->nullable();
            $table->string('key_pic_telephone')->nullable();
            $table->string('key_pic_fax_no')->nullable();
            $table->string('opp_manager_id')->nullable();
            $table->boolean('active')->nullable()->default(1);
            $table->string('lat')->nullable();
            $table->string('lon')->nullable();
            $table->string('formatted_address')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_lists');
    }
};
