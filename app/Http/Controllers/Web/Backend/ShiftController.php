<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ShiftController extends Controller
{
    /**
     * Display a listing of the shifts.
     *
     * @param Request $request
     * @return View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request): View | JsonResponse
    {
        if ($request->ajax()) {
            $data = Shift::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data = $data->filter(function ($item) use ($searchTerm) {
                    return str_contains(strtolower($item->name), strtolower($searchTerm));
                });
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('time_range', function ($data) {
                    return $data->start_time . ' - ' . $data->end_time;
                })
                ->addColumn('status', function ($data) {
                    $status = '<div class="form-check form-switch form-switch-lg">';
                    $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" name="status"';
                    if ($data->status === 'active') {
                        $status .= ' checked';
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label"></label></div>';
                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-md" role="group" aria-label="Basic example">
                              <a href="' . route('admin.shifts.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary btn-xl text-white" title="Edit">
                                <i class="fa fa-edit"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger btn-xl text-white" title="Delete">
                                <i class="fa fa-trash"></i>
                              </a>
                            </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make();
        }

        return view('backend.layouts.settings.shifts.index');
    }

    /**
     * Show the form for creating a new shift.
     *
     * @return View|RedirectResponse
     */
    public function create(): View | RedirectResponse
    {
        if (User::find(auth()->user()->id)) {
            return view('backend.layouts.settings.shifts.create');
        }

        return redirect()->route('admin.shifts.index');
    }

    /**
     * Store a newly created shift in storage.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            if (User::find(auth()->user()->id)) {
                $validator = Validator::make($request->all(), [
                    'name'       => 'required|string|max:255',
                    'start_time' => 'required|date_format:H:i',
                    'end_time'   => 'required|date_format:H:i',
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $data = new Shift();
                $data->name       = $request->name;
                $data->start_time = $request->start_time;
                $data->end_time   = $request->end_time;
                $data->save();

                return redirect()->route('admin.shifts.index')->with('t-success', 'Shift created successfully.');
            }
        } catch (Exception) {
            return redirect()->route('admin.shifts.index')->with('t-error', 'Shift creation failed.');
        }

        return redirect()->route('admin.shifts.index');
    }

    /**
     * Show the form for editing the specified shift.
     *
     * @param int $id
     * @return View|RedirectResponse
     */
    public function edit(int $id): View | RedirectResponse
    {
        if (User::find(auth()->user()->id)) {
            $shift = Shift::findOrFail($id);
            return view('backend.layouts.settings.shifts.edit', compact('shift'));
        }

        return redirect()->route('admin.shifts.index');
    }

    /**
     * Update the specified shift in storage.
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        try {
            if (User::find(auth()->user()->id)) {
                $validator = Validator::make($request->all(), [
                    'name'       => 'required|string|max:255',
                    'start_time' => 'required|date_format:H:i',
                    'end_time'   => 'required|date_format:H:i',
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $shift = Shift::findOrFail($id);
                $shift->update([
                    'name'       => $request->name,
                    'start_time' => $request->start_time,
                    'end_time'   => $request->end_time,
                ]);

                return redirect()->route('admin.shifts.index')->with('t-success', 'Shift updated successfully.');
            }
        } catch (Exception) {
            return redirect()->route('admin.shifts.index')->with('t-error', 'Shift update failed.');
        }

        return redirect()->route('admin.shifts.index');
    }

    /**
     * Change the status of the specified shift.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse
    {
        $shift = Shift::findOrFail($id);

        if ($shift->status === 'active') {
            $shift->status = 'inactive';
            $shift->save();

            return response()->json([
                'success' => false,
                'message' => 'Shift deactivated successfully.',
                'data'    => $shift,
            ]);
        } else {
            $shift->status = 'active';
            $shift->save();

            return response()->json([
                'success' => true,
                'message' => 'Shift activated successfully.',
                'data'    => $shift,
            ]);
        }
    }

    /**
     * Remove the specified shift from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $shift = Shift::findOrFail($id);
        $shift->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Shift deleted successfully.',
        ]);
    }
}
