<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'lazy_load' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
