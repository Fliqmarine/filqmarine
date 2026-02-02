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
        Schema::table('pre_alerts', function (Blueprint $table) {
            $table->time('eta_time')->nullable()->after('pre_alert_eta');
            $table->time('etd_time')->nullable()->after('pre_alert_etd');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pre_alerts', function (Blueprint $table) {
            $table->dropColumn([
                'eta_time',
                'etd_time'
                ]);
        });
    }
};
