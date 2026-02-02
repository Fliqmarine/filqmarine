<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->text('packages')->nullable()->after('services');
            $table->string('total_weight')->nullable()->after('packages');
            $table->string('total_cost')->nullable()->after('total_weight');
            $table->string('total_price')->nullable()->after('total_cost');
            $table->string('total_profit')->nullable()->after('total_price');
        });
    }

    public function down(): void
    {
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'packages',
                'total_weight',
                'total_cost',
                'total_profit',
                'total_price'
            ]);
        });
    }
};
