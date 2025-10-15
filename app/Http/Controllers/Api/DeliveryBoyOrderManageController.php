<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDeliver;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class DeliveryBoyOrderManageController extends Controller
{
    use ApiResponse;


    public function index(){
        $deliveryBoy = auth()->user();

        if($deliveryBoy->role != 'delivery_boy'){
            return $this->error([], 'you do not have permission',401);
        }

        $deliveryBoyLatestOrder =  OrderDeliver::with('order','order.items','order.address')
                                    ->where('user_id',$deliveryBoy->id)
                                    ->latest()->first();

        if(!$deliveryBoyLatestOrder){
            return $this->error([],'Delivery Boy has no order',200);
        }

        $totalItems =  $deliveryBoyLatestOrder->order->items->count();
        $address = $deliveryBoyLatestOrder->order->address;

        $wholeAddress =  $address->street.', '.$address->postal_code.', '.$address->city.', '.$address->state;

        $data = [
            'order_id' => $deliveryBoyLatestOrder->order->id,
            'order_number' => $deliveryBoyLatestOrder->order->order_number,
            'order_status' => $deliveryBoyLatestOrder->order->delivery_status,
            'total_items' => $totalItems,
            'address' => $wholeAddress,
        ];

        return $this->success($data,'Delivery Boy Latest Order',200);
    }


    public function acceptOrder($id){

        $deliveryBoy = auth()->user();

        if($deliveryBoy->role != 'delivery_boy'){
            return $this->error([], 'you do not have permission',401);
        }

        $data = Order::with('items','address','items.product')->find($id);

        if(!$data){
            return $this->error([],'Order not found',200);
        }

        if($data->delivery_status == 'on the way'){
            return $this->error([],'The order is already on the way',200);
        }
        $data->delivery_status = 'on the way';
        $data->save();


        $items =  $data->items->count();
        $address = $data->address;
        $wholeAddress =  $address->street.', '.$address->postal_code.', '.$address->city.', '.$address->state;

        $data = [
            'order_id' => $data->id,
            'order_number' => $data->order_number,
            'order_status' => $data->delivery_status,
            'total_items' => $items,
            'items' => $data->items,
            'address' => $wholeAddress,
        ];

        return $this->success($data,'Order Accepted',200);
    }



    public function cancelOrder($id){

        $deliveryBoy = auth()->user();

        if($deliveryBoy->role != 'delivery_boy'){
            return $this->error([], 'you do not have permission',401);
        }

        $data = Order::with('delivery')->find($id);

        if(!$data){
            return $this->error([],'Order not found',200);
        }

        if($data->delivery_status != 'assigned'){
            return $this->error([],'You can not cancel this order',200);
        }

        $data->delivery_status = 'pending';
        $data->save();
        $data->delivery()->delete();

        return $this->success($data,'Order Cancelled',200);
    }


    public function deliverOrder($id){
        $deliveryBoy = auth()->user();

        if($deliveryBoy->role != 'delivery_boy'){
            return $this->error([], 'you do not have permission',401);
        }

        $data = Order::with('items','address')->find($id);

        if(!$data){
            return $this->error([],'Order not found',200);
        }

        if($data->delivery_status == 'delivered'){
            return $this->error([],'You already delivered this order',200);
        }

        $data->delivery_status = 'delivered';
        $data->save();

        $items =  $data->items->count();
        $address = $data->address;
        $wholeAddress =  $address->street.', '.$address->postal_code.', '.$address->city.', '.$address->state;

        $data = [
            'order_number' => $data->order_number,
            'total_items' => $items,
            'address' => $wholeAddress,
        ];

        return $this->success($data,'Order Delivered',200);
    }
}
