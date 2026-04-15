<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item_stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'item_name',
        'total_stock',
        'total_repaired',
        'total_borrowed'
    ];

    public function category() {
        return $this->belongsTo(Item_category::class, 'category_id');
    }

    public function borrowed_items() {
        return $this->hasMany(Borrowed_item::class, 'item_id');
    }
    
}
