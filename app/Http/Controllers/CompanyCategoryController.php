<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryValidation;
use App\Models\CompanyCategory;
use Illuminate\Http\Request;

class CompanyCategoryController extends Controller
{
    public function index()
    {
        $categories = CompanyCategory::paginate(10);

        return view('category.index', compact('categories'));
    }

    public function store(CategoryValidation $request)
    {
        CompanyCategory::create([
            'title' => $request->title,
        ]);

        return redirect()->back()->with('success', 'Category Added Successfully.');
    }

    public function edit($id)
    {
        $categories = CompanyCategory::get();

        $cate = CompanyCategory::findorfail($id);

        return view('category.edit', compact('categories', 'cate'));
    }

    public function update(CategoryValidation $request, $id)
    {
        $category = CompanyCategory::findorfail($id);

        $category->update([
            'title' => $request->title,
        ]);

        return redirect()->route('category.index')->with('success', 'Category Update Successfully.');
    }

    public function destroy($id)
    {
        $category = CompanyCategory::findorfail($id);

        $category->companies()->delete();

        $category->delete();

        return redirect()->route('category.index')->with('success', 'Category Deleted Successfully.');
    }
}
