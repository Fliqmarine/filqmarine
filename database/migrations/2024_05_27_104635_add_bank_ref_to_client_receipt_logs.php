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
        Schema::table('client_receipt_logs', function (Blueprint $table) {
            $table->string('bank_ref')->nullable()->after('description');
            $table->string('client_bank_ref')->nullable()->after('bank_ref');
            $table->string('sale_model_id')->nullable()->after('model_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('client_receipt_logs', function (Blueprint $table) {
            $table->dropColumn([
                'bank_ref',
                'client_bank_ref',
                'sale_model_id',
            ]);
        });
    }
};
