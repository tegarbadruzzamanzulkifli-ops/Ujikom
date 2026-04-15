<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowed_item extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'item_id',
        'total_item',
        'name_of_borrower',
        'date',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function item_stock() {
        return $this->belongsTo(Item_stock::class, 'item_id');
    }

    public function returned_items() {
        return $this->hasMany(Returned_item::class, 'borrowed_item_id');
    }
    
}
