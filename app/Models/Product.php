<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['store_id', 'name', 'unit_price', 'bulk_price', 'bulk_threshold'];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
