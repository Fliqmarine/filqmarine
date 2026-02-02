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
        Schema::table('contact_vessels', function (Blueprint $table) {

            $table->boolean('same_as_address')->default(1)->after('billing_address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contact_vessels', function (Blueprint $table) {
            $table->dropColumn('same_as_address');
        });
    }
};
