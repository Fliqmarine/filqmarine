<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->string('vessel_id')->change();
        });
    }

    public function down(): void
    {
        Schema::table('sub_invoices', function (Blueprint $table) {
            $table->foreignId('vessel_id')->change();
        });
    }
};
