<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateProcurementsTable extends Migration
{
    public function up()
    {
        Schema::table('procurements', function (Blueprint $table) {
            // Menambahkan kolom baru atau mengubah kolom yang ada
            $table->unsignedBigInteger('vendor_id')->after('id'); // kolom vendor_id
            $table->date('procurement_date')->after('vendor_id'); // kolom procurement_date
            $table->string('status')->default('pending')->after('procurement_date'); // kolom status
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade'); // Menambahkan relasi ke tabel vendors
        });
    }

    public function down()
    {
        Schema::table('procurements', function (Blueprint $table) {
            // Hapus kolom yang ditambahkan saat rollback
            $table->dropForeign(['vendor_id']);
            $table->dropColumn(['vendor_id', 'procurement_date', 'status']);
        });
    }
}
