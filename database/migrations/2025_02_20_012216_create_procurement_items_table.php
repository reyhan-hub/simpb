<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // migration file: 2025_02_20_012216_create_procurement_items_table.php
public function up()
{
    Schema::create('procurement_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('procurement_id')->constrained()->onDelete('cascade'); // Relasi dengan procurement
        $table->foreignId('item_id')->constrained()->onDelete('cascade'); // Relasi dengan item
        $table->integer('quantity'); // Jumlah barang
        $table->decimal('price', 10, 2); // Harga barang
        $table->timestamps();
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_items');
    }
};
