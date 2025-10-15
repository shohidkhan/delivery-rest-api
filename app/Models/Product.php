<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sub_category_id', 'name', 'photo', 'price', 'size', 'measurement_unit', 'description'
    ];
    
    protected $hidden = [
        'created_at',
        'updated_at'
    ];


    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }
}

