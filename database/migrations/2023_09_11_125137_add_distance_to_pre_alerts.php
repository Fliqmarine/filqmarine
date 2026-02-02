<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pre_alerts', function (Blueprint $table) {
            $table->string('distance')->nullable()->after('pre_alert_eta');
            $table->string('weight')->nullable()->after('distance');
            $table->string('pieces')->nullable()->after('weight');
            $table->string('co2_emission')->nullable()->after('pieces');
            $table->string('freight')->nullable()->after('co2_emission');
        });
    }

    public function down(): void
    {
        Schema::table('pre_alerts', function (Blueprint $table) {
            $table->dropColumn([
                'distance',
                'weight',
                'pieces',
                'co2_emission',
                'freight',
            ]);
        });
    }
};
