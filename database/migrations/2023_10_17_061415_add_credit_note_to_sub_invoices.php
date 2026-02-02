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
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->boolean('credit_note')->default(0)->after('invoice_currency');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->dropColumn('credit_note');
        });
    }
};
