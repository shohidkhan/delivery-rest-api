<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDeliver;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AssignOrderController extends Controller
{
    public function index(Request $request)
    {   $pendingOrders = Order::where('delivery_status', 'pending')->get();
        $deliveryBoys = User::where('role', 'delivery_boy')->where('approval_status','approved')->get();
        $data = [];
        if ($request->ajax()) {

           $data = OrderDeliver::with('order','deliveryBoy')
                                ->whereHas('order',function($q){
                                    $q->where('delivery_status','!=','pending');
                                })
                                ->latest()->get();
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('user_id',function($data){
                    return $data->deliveryBoy->name;
                })
                ->addColumn('order_id',function($data){
                    return "order #".$data->order->id ;
                })
                ->addColumn('delivery_status', function($data) {
                    return $data->order->delivery_status;
                    // if (!$data->order || !isset($data->order->delivery_status)) {
                    //     return '<span class="badge badge-dark">N/A</span>';
                    // }

                    // switch ($data->order->delivery_status) {
                    //     case 'pending':
                    //         return '<span class="badge badge-secondary">Pending</span>';
                    //     case 'assigned':
                    //         return '<span class="badge badge-primary">Assigned</span>';
                    //     case 'delivered':
                    //         return '<span class="badge badge-success">Delivered</span>';
                    //     default:
                    //         return '<span class="badge badge-info">On the way</span>';
                    // }
                })




                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.assign.order.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                </a>


                            </div>';
                })
                ->rawColumns([ 'action', 'user_id','order_id','delivery_status'])
                ->make(true);
        }
        return view('backend.layouts.assign_order.index',compact('pendingOrders','data','deliveryBoys'));
    }

    public function assignOrder(Request $request){
        // dd($request->all());
        $request->validate([
            'order_id' => 'required',
            'user_id' => 'required',
        ]);
        // dd($request->all());

        OrderDeliver::create($request->all());
        $order = Order::find($request->order_id);
        $order->delivery_status = 'assigned';
         $order->save();
        return redirect()->back()->with('t-success','Order Assign Successfully');
    }

    public function assignOrderEdit($id){
        $data = OrderDeliver::find($id);
        $pendingOrders = Order::where('delivery_status', 'assigned')->get();
        $deliveryBoys = User::where('role', 'delivery_boy')->where('approval_status','approved')->get();
        return view('backend.layouts.assign_order.edit',compact('data','pendingOrders','deliveryBoys'));
    }
    public function assignOrderUpdate(Request $request,$id){
        // dd($request->all());
        $request->validate([
            'order_id' => 'required',
            'user_id' => 'required',
        ]);
        // dd($request->all());
        $data = OrderDeliver::find($id);
        $data->update($request->all());
        $order = Order::find($request->order_id);
        $order->delivery_status = 'assigned';
        $order->save();
        return to_route('admin.assign.order.index')->with('t-success','Order Assign update Successfully');
    }
}
