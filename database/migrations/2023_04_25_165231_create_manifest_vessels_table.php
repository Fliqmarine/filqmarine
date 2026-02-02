<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('manifest_vessels', function (Blueprint $table) {
            $table->id();
            $table->string('temp_invoice_no')->nullable();
            $table->foreignId('manifest_id')->nullable();
            $table->string('manifest_no')->nullable();
            $table->foreignId('vessel_id')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manifest_vessels');
    }
};
