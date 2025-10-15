<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'base_charge',
        'per_km_rate',
    ];
}
