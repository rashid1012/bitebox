<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // This method will fetch all products
    public function index()
    {
        $products = Product::orderBy('created_at', 'DESC')->get();

        return response()->json([
            'status' => true,
            'message' => 'Dish fetch successfully.',
            'data' => [
                'products' => $products,
            ],
        ], 200);
    }

    // This method will save/insert a Product/dish in db
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'qty' => 'required|numeric',
            'image' => 'nullable|image|mimes:png,jpg,jpeg',
            'status' => 'required|in:active,block',
            'is_featured' => 'required|in:yes,no'

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Please fix the validation errors.',
                'data' => [
                    'errors' => $validator->errors(),
                ],
            ], 400);
        }

        $product = new Product();
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->qty = $request->qty;
        $product->summary = $request->summary;
        $product->status = $request->status;
        $product->is_featured = $request->is_featured;
        $product->save();

        // Upload Image here
        if ($request->hasFile('image')) {
            $image = $request->image;
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'),$imageName);

            $product->image = $imageName;
            $product->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Dish added successfully.',
            'data' => [
                'product' => $product,
            ],
        ], 200);

    }

    // This method will fetch a single product data
    public function show($id) {
        $product = Product::find($id);

        if ($product == null) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
                'data' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Product found.',
            'data' => [
                'product' => $product,
            ],
        ], 200);
    }

    // This method will update a single product
    public function update($id, Request $request)
    {
        $product = Product::find($id);

        if ($product == null) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
                'data' => [],
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'qty' => 'required|numeric',
            'image' => 'nullable|image|mimes:png,jpg,jpeg',
            'status' => 'required|in:active,block',
            'is_featured' => 'required|in:yes,no'

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Please fix the validation errors.',
                'data' => [
                    'errors' => $validator->errors(),
                ],
            ], 400);
        }

        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->qty = $request->qty;
        $product->summary = $request->summary;
        $product->status = $request->status;
        $product->is_featured = $request->is_featured;
        $product->save();

        // Upload Image here
        if ($request->hasFile('image')) {

            // It will delete old image
            File::delete(public_path('uploads/products/'.$product->image));

            $image = $request->image;
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'),$imageName);

            $product->image = $imageName;
            $product->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Dish updated successfully.',
            'data' => [
                'product' => $product,
            ],
        ], 200);

    }

    // This method will delete a product
    public function destroy($id) {
        $product = Product::find($id);

        if ($product == null) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
                'data' => [],
            ], 404);
        }

        if ($product->image != "") {
            File::delete(public_path('uploads/products/'.$product->image));
        }
        $product->delete();

        return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully.',
                'data' => [],
            ], 200);
    }
}
