<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = CompanyCategory::paginate(10);

        return response()->json([
            'status' => 200,
            'message' => 'Ok',
            'categories' => $categories,
        ]);
    }

    public function show($id)
    {
        $category = CompanyCategory::with('companies')->find($id);

        if (!$category) {
            return response()->json([
                'status' => 404,
                'message' => 'Category not found'
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Ok',
            'category' => $category
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $category = CompanyCategory::create([
            'title' => $request->title,
        ]);

        return response()->json([
            'status' => 201,
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $category = CompanyCategory::find($id);

        if (!$category) {
            return response()->json([
                'status' => 404,
                'message' => 'Category not found.'
            ], 404);
        }

        $category->update([
            'title' => $request->title,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Category updated successfully.',
            'category' => $category
        ]);
    }

    public function destroy($id)
    {
        $category = CompanyCategory::find($id);

        if (!$category) {
            return response()->json([
                'status' => 404,
                'message' => 'Category not found.'
            ], 404);
        }

        $category->companies()->delete();

        $category->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Category deleted successfully.'
        ]);
    }

    public function search(Request $request)
    {
        $keyword = $request->query('keyword');

        if ($keyword) {
            $categories = CompanyCategory::where('title', 'like', '%' . $keyword . '%')->get();
        } else {
            $categories = CompanyCategory::all();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Categories fetched successfully.',
            'categories' => $categories
        ]);
    }
}
