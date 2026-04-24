<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('procurements', function (Blueprint $table) {
        $table->unsignedBigInteger('item_id')->nullable(); // Tambahkan kolom item_id
        $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade'); // Relasi dengan tabel items
    });
}

public function down()
{
    Schema::table('procurements', function (Blueprint $table) {
        $table->dropForeign(['item_id']); // Drop foreign key
        $table->dropColumn('item_id'); // Drop kolom item_id
    });
}

};
