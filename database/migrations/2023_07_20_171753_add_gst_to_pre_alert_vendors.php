<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pre_alert_vendors', function (Blueprint $table) {
            $table->string('gst')->nullable()->after('purchase_amount');
            $table->string('total_amount')->nullable()->after('gst');
        });
    }

    public function down(): void
    {
        Schema::table('pre_alert_vendors', function (Blueprint $table) {
            $table->dropColumn([
                'gst',
                'total_amount'
            ]);
        });
    }
};
