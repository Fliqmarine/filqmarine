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
            $table->string('previous_stage')->nullable()->after('stage_status');
            $table->boolean('is_new')->default(0)->after('previous_stage');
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
                'previous_stage',
                'is_new',
            ]);
        });
    }
};
