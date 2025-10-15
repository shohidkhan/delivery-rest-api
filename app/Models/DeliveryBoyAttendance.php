<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryBoyAttendance extends Model
{
    protected $guarded = [];

    public function deliveryBoy()
    {
        return $this->belongsTo(User::class);
    }
}
