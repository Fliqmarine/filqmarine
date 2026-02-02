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
        Schema::table('pre_alert_vendors', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('status');
            $table->foreignId('updated_by')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pre_alert_vendors', function (Blueprint $table) {
            $table->dropColumn([
                'created_by',
                'updated_by'
            ]);
        });
    }
};
