<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ge_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_order_number')->nullable();
            $table->string('external_reference')->nullable();
            $table->json('vessel')->nullable();
            $table->string('currency')->nullable();
            $table->decimal('customs_value', 10, 2)->nullable();
            $table->date('expected_delivery_date')->nullable();
            $table->string('priority')->nullable();
            $table->text('description')->nullable();
            $table->json('expected_warehouse')->nullable();
            $table->json('supplier')->nullable();
            $table->string('forwarder_name')->nullable();
            $table->string('timestamp')->nullable();
            $table->string('po_request_number')->nullable();
            $table->string('po_sap_number')->nullable();
            $table->enum('order_status', ['PENDING', 'IN_STOCK', 'IN_TRANSIT', 'DELIVERED'])->nullable();
            $table->text('order_description')->nullable();
            $table->boolean('is_heavy_weight')->default(false);
            $table->string('is_odd_size')->nullable();
            $table->boolean('is_dangerous_goods')->default(false);
            $table->text('weight')->nullable();
            $table->text('dimension')->nullable();
            $table->string('transport_mode')->nullable();
            $table->date('stock_date')->nullable();
            $table->string('pack_status')->nullable();
            $table->string('gesco_order_no')->nullable();
            $table->string('current_location')->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('sync_status')->nullable();
            $table->text('sync_message')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ge_stocks');
    }
};
