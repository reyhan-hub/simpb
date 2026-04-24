<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Procurement extends Model
{
    use HasFactory;

    protected $fillable = ['vendor_id', 'item_id', 'procurement_date', 'status'];

    // Relasi dengan Vendor
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    // Relasi dengan Item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
