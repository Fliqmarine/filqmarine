<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {

            $table->string('total_cost')->nullable()->after('special_commission');
            $table->string('total_price')->nullable()->after('total_cost');
            $table->string('total_profit')->nullable()->after('total_price');
        });
    }

    public function down(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'total_cost',
                'total_profit',
                'total_price'
            ]);
        });
    }
};
