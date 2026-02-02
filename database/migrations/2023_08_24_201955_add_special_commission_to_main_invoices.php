<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->string('special_commission')->nullable()->after('invoice_amount');
        });
    }

    public function down(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->dropColumn('special_commission');
        });
    }
};
