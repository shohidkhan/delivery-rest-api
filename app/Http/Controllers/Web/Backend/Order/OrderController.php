<?php

namespace App\Http\Controllers\Web\Backend\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
      public function index(Request $request){

        // dd('ok');
        $data = Order::with('user','address','items')->latest()->get();

        // return $request->ajax();
        if ($request->ajax()) {

           $data = Order::latest()->get();
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('user_id',function($data){
                    return $data->user->name;
                })
                ->addColumn('address_id',function($data){
                    return $data->address->street . ', ' . $data->address->city . ', ' . $data->address->state . ', ' . $data->address->country;
                })




                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.order.show', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                                </a>
                                <a href="javascript:void(0)" class="text-white btn btn-danger" title="Delete" onclick="showDeleteConfirm('.$data->id.')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                </a>

                            </div>';
                })
                ->rawColumns([ 'action', 'user_id','address_id'])
                ->make(true);
        }

        return view('backend.layouts.order.index', compact('data'));
    }


    public function show($id){
        $data = Order::with('user','address','items','items.product')->find($id);
        return view('backend.layouts.order.show', compact('data'));
    }
}
