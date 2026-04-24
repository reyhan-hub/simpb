<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcurementItem extends Model
{
    // Menentukan nama tabel yang digunakan oleh model ini
    protected $table = 'procurement_items';

    // Kolom yang dapat diisi (fillable)
    protected $fillable = ['procurement_id', 'item_id', 'quantity', 'price'];

    // Relasi dengan Procurement (Many-to-One)
    public function procurement()
    {
        // Menunjukkan bahwa setiap ProcurementItem terkait dengan satu Procurement
        return $this->belongsTo(Procurement::class);
    }

    // Relasi dengan Item (Many-to-One)
    public function item()
    {
        // Menunjukkan bahwa setiap ProcurementItem terkait dengan satu Item
        return $this->belongsTo(Item::class);
    }
}
