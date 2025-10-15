<?php

namespace App\Http\Controllers\Api\Attendance;

use App\Http\Controllers\Controller;
use App\Models\DeliveryBoyAttendance;
use App\Models\OrderDeliver;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeliveryBoyAttendanceController extends Controller
{
    use ApiResponse;
    public function checkin(Request $request){
        $deliveryBoy = auth()->user();

        // return Carbon::now()->format('H:i:s');
        DeliveryBoyAttendance::create([
            'user_id' => $deliveryBoy->id,
            'in_time' => Carbon::now()->format('H:i:s'),
        ]);

        return $this->success([], 'You Checked in successful',200);
    }
    public function todayAttendanceDetails(Request $request){
        $deliveryBoy = auth()->user();
        // return $deliveryBoy;
        if($deliveryBoy->role != 'delivery_boy'){
            return $this->error([], 'you do not have permission',401);
        }

        $details = DeliveryBoyAttendance::where('user_id', $deliveryBoy->id)
            ->whereDate('created_at', Carbon::today())
            ->first();

        $rawInTime = $details->in_time;
        $rawOutTime = $details->out_time;

        $inTime = Carbon::parse($rawInTime);
        $lastEndTime = $rawOutTime ? Carbon::parse($rawOutTime) : Carbon::now();

        $activeHours = $inTime->diffInHours($lastEndTime);


        // return $deliveryBoy;

        $activeOrders = OrderDeliver::with('order')->where('user_id',$deliveryBoy->id)->whereHas('order',function($quey){
            $quey->where('delivery_status','on the way');
        })->count();
        // return $activeOrders;
        return $this->success([
            'activeHours' => round($activeHours),
            'activeOrders' => $activeOrders
        ], 'Today Attendance Details',200);
    }


}
