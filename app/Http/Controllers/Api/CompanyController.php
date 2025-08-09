<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function index(Request $request)
    {

        $query = Company::with('category');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $companies = $query->paginate(10);

        return response()->json([
            'status' => 200,
            'message' => 'Ok',
            'companies' => $companies,
        ]);
    }

    public function show($id)
    {
        $company = Company::with('category')->findorfail($id);

        if (!$company) {
            return response()->json([
                'status' => 404,
                'message' => 'Company not found.'
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Company detail fetched successfully.',
            'company' => $company
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable',
            'title' => 'required|string|max:255',
            'image' => 'nullable',
            'description' => 'nullable|string',
            'status' => 'required',
        ]);

        $filePath = null;
        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('company', 'public');
        }

        $company = Company::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'image' => $filePath,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return response()->json([
            'status' => 201,
            'message' => 'Company created successfully.',
            'company' => $company,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'nullable',
            'title' => 'required',
            'image' => 'nullable',
            'description' => 'nullable',
            'status' => 'required',
        ]);

        $company = Company::findorfail($id);

        if ($request->hasFile('image')) {
            if ($company->image && Storage::disk('public')->exists($company->image)) {
                Storage::disk('public')->delete($company->image);
            }

            $filePath = $request->file('image')->store('company', 'public');
        } else {
            $filePath = $company->image;
        }

        $company->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'image' => $filePath,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return response()->json([
            'status' => 201,
            'message' => 'Company updated successfully.',
            'company' => $company,
        ]);
    }

    public function destroy($id)
    {
        $company = Company::find($id);

        if (!$company) {
            return response()->json([
                'status' => 404,
                'message' => 'Company not found.'
            ], 404);
        }

        if ($company->image) {
            Storage::disk('public')->delete($company->image);
        }

        $company->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Company deleted successfully.'
        ]);
    }
}
