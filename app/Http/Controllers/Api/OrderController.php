<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use App\Services\PayPalService;
use App\Models\Address;
use App\Models\Warehouse;


class OrderController extends Controller
{
    use ApiResponse;

    public function checkout(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_reference' => 'required|string',
        ]);

        $user = Auth::user();
        $cart = $user->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return $this->error([], 'Cart is empty', 400);
        }


        $address = Address::find($request->address_id);

        if (!$address) {
            return $this->error([], 'Invalid address', 404);
        }


        $warehouse = Warehouse::first();

        if (!$warehouse) {
            return $this->error([], 'No warehouse found', 404);
        }


        $distanceKm = $this->calculateDistance(
            $warehouse->latitude,
            $warehouse->longitude,
            $address->latitude,
            $address->longitude
        );


        $deliveryCharge = $warehouse->base_charge + ($warehouse->per_km_rate * $distanceKm);

        // Calculate total product amount
        $totalAmount = 0;
        foreach ($cart->items as $item) {
            $totalAmount += $item->quantity * $item->product->price;
        }

        // Add delivery charge to total
        $totalAmount += $deliveryCharge;

        // Dummy payment
        $payment = true;
        if ($payment == false) {
            return $this->error([], 'Payment failed!', 400);
        }

        $orderNumber = Carbon::now()->timestamp;

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => $orderNumber,
            'address_id' => $request->address_id,
            'payment_reference' => $request->payment_reference,
            'total_amount' => $totalAmount,
            'status' => 'paid',
            'placed_at' => Carbon::now(),
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // Clear cart
        $cart->items()->delete();

        $data = [
            'order' => $order->load('items.product'),
            'delivery_charge' => round($deliveryCharge, 2),
            'distance_km' => round($distanceKm, 2),
            'track_timer_start' => Carbon::now()->toDateTimeString()
        ];

        return $this->success($data, 'Order placed successfully', 201);
    }

    /**
     * Calculate distance between two lat/lng in KM (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Radius in KM

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) ** 2 +
             cos($latFrom) * cos($latTo) * sin($lonDelta / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // KM
    }


}

