<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DeliverBoyController extends Controller
{
    public function index(Request $request)
    {
           $data = User::latest()->where('role', 'delivery_boy')->get();
            // return $data;
        // return $request->ajax();
        if ($request->ajax()) {

          $data = User::latest()->where('role', 'delivery_boy')->get();
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('avatar', function ($data) {
                      if ($data->avatar) {
                        $url = asset($data->avatar);
                        return '<img src="' . $url . '" width="100" height="80" />';
                    } else {
                        return '<span>No Image Available</span>';
                    }
                })

                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.asset($data->document).'" target="_blank" class="text-white btn btn-primary" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                                </a>
                                <a href="'.route('admin.deliver_boy.approve', $data->id).'" class="text-white btn btn-success" title="Approve">
                                    Approve
                                </a>
                                <a href="'.route('admin.deliver_boy.reject', $data->id).'" class="text-white btn btn-danger" title="Reject">
                                    Reject
                                </a>


                            </div>';
                })
                ->rawColumns([ 'action','avatar'])
                ->make(true);
        }

        return view('backend.layouts.delivery_boy.index', compact('data'));
    }


    public function approve($id){
        $data = User::find($id);
        $data->approval_status = 'approved';
        $data->save();
        return redirect()->back()->with('t-success', 'Delivery Boy Approved Successfully');
    }
    public function reject($id){
        $data = User::find($id);
        $data->approval_status = 'rejected';
        $data->save();
        return redirect()->back()->with('t-success', 'Delivery Boy Rejected Successfully');
    }
}
