<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vendor_payments', function (Blueprint $table) {
            $table->foreignId('media_id')->nullable()->after('vendor_id');
            $table->foreignId('additional_media_id')->nullable()->after('media_id');
            $table->string('vendor_bank_ref')->nullable()->after('bank_ref_no');
            $table->string('status')->nullable()->after('balance_amount');
            $table->string('batch_no')->nullable()->after('vendor_bank_ref');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vendor_payments', function (Blueprint $table) {
            $table->dropColumn([
                'media_id',
                'additional_media_id',
                'vendor_bank_ref',
                'status',
                'batch_no',
            ]);
        });
    }
};
