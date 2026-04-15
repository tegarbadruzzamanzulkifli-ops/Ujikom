<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Returned_item extends Model
{
    use HasFactory;

    protected $table = 'returned__items';

    protected $fillable = [
        "staff_id",
        "borrowed_item_id",
        "return_date",
        "notes"
    ];

    public function user() {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function borrowed_item(){
        return $this->belongsTo(Borrowed_item::class, 'borrowed_item_id');
    }
}
