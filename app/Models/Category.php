<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'photo'];
    protected $hidden = [
        'created_at',
        'updated_at'
    ];
    
    public function subCategories()
    {
        return $this->hasMany(SubCategory::class);
    }
}
