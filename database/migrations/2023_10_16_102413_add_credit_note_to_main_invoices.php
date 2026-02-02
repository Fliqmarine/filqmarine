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
            $table->string('credit_invoice_no')->nullable()->after('main_invoice_no');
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
            $table->dropColumn('credit_invoice_no');
        });
    }
};
