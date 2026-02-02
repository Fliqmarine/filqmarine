<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->string('main_invoice_no')->nullable()->after('invoice_no');
        });
    }

    public function down(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->dropColumn('main_invoice_no');
        });
    }
};
