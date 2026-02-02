<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->foreignId('manifest_id')->nullable()->after('shipment_no');
            $table->date('eta')->nullable()->after('invoice_date');
            $table->date('etd')->nullable()->after('eta');
            $table->string('origin_port')->nullable()->after('etd');
            $table->string('destination_port')->nullable()->after('origin_port');
            $table->string('transport_doc_ref')->nullable()->after('destination_port');
            $table->string('services')->nullable()->after('transport_doc_ref');
            $table->date('job_completion_date')->nullable()->after('services');
        });
    }

    public function down(): void
    {
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'manifest_id',
                'etd',
                'eta',
                'destination_port',
                'services',
                'origin_port',
                'transport_doc_ref',
                'job_completion_date'
            ]);
        });
    }
};
