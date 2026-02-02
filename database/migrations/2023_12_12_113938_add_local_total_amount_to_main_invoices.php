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
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->string('billing_currency_total_amount')->nullable()->after('invoice_amount');
            $table->string('billing_currency')->nullable()->after('billing_currency_total_amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->dropColumn(['billing_currency_total_amount','billing_currency']);
        });
    }
};
