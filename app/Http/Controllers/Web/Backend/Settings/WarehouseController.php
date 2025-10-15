<?php

namespace App\Http\Controllers\Web\Backend\Settings;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WarehouseController extends Controller
{
    /**
     * Show warehouse form.
     */
    public function index()
    {
        $warehouse = Warehouse::first(); 
        return view('backend.layouts.settings.warehouse', compact('warehouse'));
    }

    /**
     * Update or create warehouse.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'latitude'    => 'required|numeric|between:-90,90',
            'longitude'   => 'required|numeric|between:-180,180',
            'base_charge' => 'required|numeric|min:0',
            'per_km_rate' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $warehouse = Warehouse::firstOrNew();
            $warehouse->name        = $request->name;
            $warehouse->latitude    = $request->latitude;
            $warehouse->longitude   = $request->longitude;
            $warehouse->base_charge = $request->base_charge;
            $warehouse->per_km_rate = $request->per_km_rate;
            $warehouse->save();

            return back()->with('t-success', 'Warehouse updated successfully.');
        } catch (Exception) {
            return back()->with('t-error', 'Failed to update warehouse.');
        }
    }
}
