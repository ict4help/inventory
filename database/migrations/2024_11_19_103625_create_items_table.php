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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_name', 45);
            $table->string('item_code', 45)->unique();
            $table->string('item_serial', 45)->unique();
            $table->string('item_description', 255);
            $table->string('item_producer', 255);
            $table->decimal('price', 15, 2);
            $table->string('unit_id', 4);
            $table->string('group_id', 4);
            $table->string('location_id', 4);
            $table->string('warranty', 3)->nullable();
            $table->string('warranty_lifetime', 3)->nullable();
            $table->string('warranty_expires', 20)->nullable();
            $table->string('warranty_details', 255)->nullable();
            $table->string('item_sold_to', 3)->nullable();
            $table->string('item_sold_date', 20)->nullable();
            $table->decimal('item_sold_price', 15, 2)->nullable();
            $table->string('unit_measure_id', 4);
            $table->decimal('item_lenght', 5, 2)->nullable();
            $table->decimal('item_height', 5, 2)->nullable();
            $table->decimal('item_width', 5, 2)->nullable();
            $table->decimal('item_weight', 5, 2)->nullable();
            $table->decimal('item_per_unit', 10, 2)->nullable();
            $table->decimal('item_reservation', 10, 2)->nullable();
            $table->decimal('item_requirement', 10, 2)->nullable();
            $table->decimal('stock_alert', 10, 2)->nullable();
            $table->string('item_note', 255)->nullable();
            $table->string('status', 8);
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
