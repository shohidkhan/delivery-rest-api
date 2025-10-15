<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\DeliveryBoyShift;
use App\Models\Shift;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class DeliveryBoyShiftController extends Controller
{
    public function index(Request $request): View | JsonResponse
    {
        if ($request->ajax()) {
            $data = DeliveryBoyShift::with(['deliveryBoy', 'shift'])->latest()->get();

            if (!empty($request->input('search.value'))) {
                $searchTerm = strtolower($request->input('search.value'));
                $data = $data->filter(function ($item) use ($searchTerm) {
                    return str_contains(strtolower($item->deliveryBoy->name ?? ''), $searchTerm) ||
                           str_contains(strtolower($item->shift->name ?? ''), $searchTerm);
                });
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('delivery_boy', function ($data) {
                    return $data->deliveryBoy->name ?? '-';
                })
                ->addColumn('name', function ($data) {
                    return $data->shift->name ?? '-';
                })
                ->addColumn('start_time', function ($data) {
                    return optional($data->shift->start_time)->format('H:i');
                })
                ->addColumn('end_time', function ($data) {
                    return optional($data->shift->end_time)->format('H:i');
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-md" role="group" aria-label="Basic example">
                              <a href="' . route('admin.delivery_boy_shift.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary btn-xl text-white" title="Edit">
                                <i class="fa fa-edit"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger btn-xl text-white" title="Delete">
                                <i class="fa fa-trash"></i>
                              </a>
                            </div>';
                })
                ->rawColumns(['action'])
                ->make();

        }

        return view('backend.layouts.settings.delivery_boy_shift.index');
    }


    public function create(): View | RedirectResponse
    {
        if (User::find(auth()->user()->id)) {
            // Get IDs of delivery boys already assigned to any shift
            $assignedDeliveryBoyIds = DeliveryBoyShift::pluck('delivery_boy_id')->toArray();

            // Only approved delivery boys NOT assigned to any shift yet
            $deliveryBoys = User::where('role', 'delivery_boy')
                                ->where('approval_status', 'approved')
                                ->whereNotIn('id', $assignedDeliveryBoyIds)
                                ->get();

            $shifts = Shift::where('status', 'active')->get();
            return view('backend.layouts.settings.delivery_boy_shift.create', compact('deliveryBoys', 'shifts'));
        }

        return redirect()->route('admin.delivery_boy_shift.index');
    }


    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'delivery_boy_id' => [
                'required',
                'exists:users,id',
                function($attribute, $value, $fail) {
                    if (DeliveryBoyShift::where('delivery_boy_id', $value)->exists()) {
                        $fail('This delivery boy is already assigned to a shift.');
                    }
                }
            ],
            'shift_id' => 'required|exists:shifts,id',
        ]);

        try {
            if (User::find(auth()->user()->id)) {
                $validator = Validator::make($request->all(), [
                    'delivery_boy_id' => 'required|exists:users,id',
                    'shift_id'        => 'required|exists:shifts,id',
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $data = new DeliveryBoyShift();
                $data->delivery_boy_id = $request->delivery_boy_id;
                $data->shift_id = $request->shift_id;
                $data->save();

                return redirect()->route('admin.delivery_boy_shift.index')->with('t-success', 'Shift assigned to delivery boy successfully.');
            }
        } catch (Exception) {
            return redirect()->route('admin.delivery_boy_shift.index')->with('t-error', 'Shift assignment failed.');
        }

        return redirect()->route('admin.delivery_boy_shift.index');
    }


    public function edit(int $id): View | RedirectResponse
    {
        if (User::find(auth()->user()->id)) {
            $deliveryBoyShift = DeliveryBoyShift::findOrFail($id);
            $deliveryBoys = User::where('role', 'delivery_boy')->where('approval_status', 'approved')->get();
            $shifts = Shift::where('status', 'active')->get();
            return view('backend.layouts.settings.delivery_boy_shift.edit', compact('deliveryBoyShift', 'deliveryBoys', 'shifts'));
        }

        return redirect()->route('admin.delivery_boy_shift.index');
    }


    public function update(Request $request, int $id): RedirectResponse
    {
        try {
            if (User::find(auth()->user()->id)) {
                $validator = Validator::make($request->all(), [
                    'delivery_boy_id' => 'required|exists:users,id',
                    'shift_id'        => 'required|exists:shifts,id',
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $deliveryBoyShift = DeliveryBoyShift::findOrFail($id);
                $deliveryBoyShift->update([
                    'delivery_boy_id' => $request->delivery_boy_id,
                    'shift_id'        => $request->shift_id,
                ]);

                return redirect()->route('admin.delivery_boy_shift.index')->with('t-success', 'Shift assignment updated successfully.');
            }
        } catch (Exception) {
            return redirect()->route('admin.delivery_boy_shift.index')->with('t-error', 'Shift assignment update failed.');
        }

        return redirect()->route('admin.delivery_boy_shift.index');
    }

    public function destroy(int $id): JsonResponse
    {
        $deliveryBoyShift = DeliveryBoyShift::findOrFail($id);
        $deliveryBoyShift->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Shift assignment deleted successfully.',
        ]);
    }
}
