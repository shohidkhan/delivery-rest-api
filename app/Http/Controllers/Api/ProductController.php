<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;

class ProductController extends Controller
{
    use ApiResponse;

    public function categories()
    {
        $categories = Category::get();

        if($categories->isEmpty()){
            $this->error([],'No categories found!',404);
        }

        return $this->success($categories, 'Categories fetched successfully', 200);
    }

    public function subCategories(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id'
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(), 422);
        }

        $subCategories = SubCategory::where('category_id', $request->category_id)->get();

        if($subCategories->isEmpty()){
            return $this->error([],'No subCategories found',404);
        }

        return $this->success($subCategories, 'Sub Categories fetched successfully', 200);
    }

    public function products(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'sub_category_id' => 'nullable|exists:sub_categories,id'
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(), 422);
        }

        if($request->has('sub_category_id')){
            $products = Product::where('sub_category_id',$request->sub_category_id)->get();
        }else{
            $products = Product::get();
        }


        if($products->isEmpty()){
            return $this->error([],'No Products found', 404);
        }

        return $this->success($products,'Products fetched successfully', 200);
    }


    public function viewProduct($id)
    {
        $product = Product::with('subCategory.category')->find($id);

        if(!$product){
            return $this->error([], 'Product not found', 404);
        }

        return $this->success($product, 'Product fetched successfully', 200);
    }

}
