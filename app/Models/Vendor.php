<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    // Menambahkan kolom yang boleh diubah melalui mass assignment
    protected $fillable = [
        'name', // nama vendor
        'description', // deskripsi vendor
        'address',
        'contact',
        'status',
    ];

    // Relasi kebalikannya jika Anda ingin mendapatkan procurement milik vendor
    public function procurements()
    {
        return $this->hasMany(Procurement::class);
    }
}
