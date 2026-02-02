<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('pre_alerts', function (Blueprint $table) {
            $table->string('pre_alert_number_2')->nullable()->after('pre_alert_number');
        });
    }

    public function down()
    {
        Schema::table('pre_alerts', function (Blueprint $table) {
            $table->dropColumn([
                'pre_alert_number_2'
            ]);
        });
    }
};
