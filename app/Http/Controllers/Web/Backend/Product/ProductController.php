<?php

namespace App\Http\Controllers\Web\Backend\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
      public function index(Request $request){

        // dd('ok');
        $data = Product::latest()->get();

        // return $request->ajax();
        if ($request->ajax()) {

           $data = Product::latest()->get();
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('photo', function ($data) {
                      if ($data->photo) {
                        $url = asset($data->photo);
                        return '<img src="' . $url . '" width="100" height="80" />';
                    } else {
                        return '<span>No Image Available</span>';
                    }
                })

                ->addColumn('sub_category_id',function($data){
                    return $data->subCategory->name;
                })

                ->addColumn('description', function ($data) {
                    $description = strlen($data->description) > 100 ? substr($data->description, 0, 100) . '...' : $data->description;
                    return '<p>' . $description . '</p>';
                })


                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.product.edit', ['product' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                </a>
                                <a href="javascript:void(0)" class="text-white btn btn-danger" title="Delete" onclick="showDeleteConfirm('.$data->id.')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                </a>

                            </div>';
                })
                ->rawColumns([ 'action', 'sub_category_id','photo','description'])
                ->make(true);
        }

        return view('backend.layouts.product.index', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subcategories = SubCategory::all();
        return view('backend.layouts.product.create',compact('subcategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'required|numeric',
            'measurement_unit' => 'required|string',
        ]);


        if($request->hasFile('photo')) {
            $image                        = $request->file('photo');
            $imageName                    = uploadImage($image, 'products');
        }


        Product::create([
            'name' => $request->name,
            'sub_category_id' => $request->sub_category_id,
            'photo' => $imageName,
            'description' => $request->description,
            'price' => $request->price,
            'size' => $request->size,
            'measurement_unit' => $request->measurement_unit
        ]);

        return redirect()->route('admin.product.index')->with('t-success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Product::find($id);

        $subcategories = SubCategory::all();
        return view('backend.layouts.product.edit', compact('data','subcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
            'name' => 'required|string',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'required|numeric',
            'measurement_unit' => 'required|string',
        ]);


        $data = Product::find($id);
        if($request->hasFile('photo')){
            if($data && $data->photo != null){
               $previousImagePath = public_path($data->photo);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $image = $request->file('photo');
            $imageName = uploadImage($image, 'products');
        }else {
            $imageName = $data->photo; // Keep the existing image if no new image is uploaded
        }


        $data->update([
           'name' => $request->name,
            'sub_category_id' => $request->sub_category_id,
            'photo' => $imageName,
            'description' => $request->description,
            'price' => $request->price,
            'size' => $request->size,
            'measurement_unit' => $request->measurement_unit
        ]);

        return redirect()->route('admin.product.index')->with('t-success', 'Product updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Product::find($id);
        if($data && $data->photo != null){
            $previousImagePath = public_path($data->photo);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $data->delete();
        return response()->json([
                'success' => true,
                'message' => 'Category Deleted Successfully.',
            ]);
    }
}
