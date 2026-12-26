<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    // This method will fetch all categories
    public function index()
    {
        $categories = Category::orderBy('created_at', 'DESC')->get();

        return response()->json([
            'status' => true,
            'message' => 'Category fetch successfully.',
            'data' => [
                'categories' => $categories,
            ],
        ], 200);
    }

    // This method will save a category in db
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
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

        $category = new Category;
        $category->name = $request->name;
        $category->status = 'active';
        $category->save();

        return response()->json([
            'status' => true,
            'message' => 'Category added successfully.',
            'data' => [
                'category' => $category,
            ],
        ], 200);

    }

    // This method will fetch a single category data
    public function show($id)
    {
        $category = Category::find($id);

        if ($category == null) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found.',
                'data' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Category found.',
            'data' => [
                'category' => $category,
            ],
        ], 200);
    }

    // This method will update a single category
    public function update($id, Request $request) {
        $category = Category::find($id);

        if ($category == null) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found.',
                'data' => [],
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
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

        
        $category->name = $request->name;
        $category->status = 'active';
        $category->save();

        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully.',
            'data' => [
                'category' => $category,
            ],
        ], 200);
    }

    // This method will delete a category
    public function destroy($id) {
        $category = Category::find($id);

        if ($category == null) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found.',
                'data' => [],
            ], 404);
        }

        $category->delete();
        return response()->json([
                'status' => true,
                'message' => 'Category deleted successfully.',
                'data' => [],
            ], 200);
    }
}
