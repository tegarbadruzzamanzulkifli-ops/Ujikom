<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item_category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'division'
        ];

    public function item_stocks()
    {
        return $this->hasMany(Item_stock::class, 'category_id');
    }

}
