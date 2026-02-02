<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->string('invoice_type')->default('main')->after('main_invoice_no');
            $table->foreignId('created_by')->nullable()->after('status');
            $table->foreignId('updated_by')->nullable()->after('created_by');
        });
    }

    public function down(): void
    {
        Schema::table('main_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_type',
                'created_by',
                'updated_by'
            ]);
        });
    }
};
