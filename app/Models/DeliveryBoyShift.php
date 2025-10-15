<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryBoyShift extends Model
{
    use HasFactory;

    protected $fillable = ['delivery_boy_id', 'shift_id'];

    public function deliveryBoy()
    {
        return $this->belongsTo(User::class, 'delivery_boy_id');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}
