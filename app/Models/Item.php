<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProcurementItem;
use App\Models\Procurement;

class Item extends Model
{
    // Relasi dengan ProcurementItem (Item memiliki banyak ProcurementItem)
    public function procurementItems()
    {
        return $this->hasMany(ProcurementItem::class);
    }

    // Relasi dengan Procurement melalui ProcurementItem (Item memiliki banyak Procurement melalui ProcurementItem)
    public function procurements()
    {
        return $this->hasManyThrough(Procurement::class, ProcurementItem::class, 'item_id', 'id', 'id', 'procurement_id');
    }
}
