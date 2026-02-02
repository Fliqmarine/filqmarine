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
        Schema::table('pre_alert_details', function (Blueprint $table) {
            $table->time('etd_time')->nullable()->after('departure_date');
            $table->time('eta_time')->nullable()->after('transit_eta');
            //
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pre_alert_details', function (Blueprint $table) {
            $table->dropColumn([
                'etd_time',
                'eta_time'
            ]);
        });
    }
};
