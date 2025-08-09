<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function index()
    {
        $categories = CompanyCategory::get();

        $companies = Company::with('category')->paginate(10);

        return view('company.index', compact('categories', 'companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable',
            'title' => 'required',
            'image' => 'nullable',
            'description' => 'nullable',
            'status' => 'required',
        ]);

        $filePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filePath = $file->store('company', 'public');
        }

        Company::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'image' => $filePath,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Company created successfully.');
    }


    public function edit($id)
    {
        $categories = CompanyCategory::get();

        $companies = Company::with('category')->get();

        $comp = Company::with('category')->findorfail($id);

        return view('company.edit', compact('categories', 'companies', 'comp'));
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

        return redirect()->route('company.index')->with('success', 'Company created successfully.');
    }

    public function destroy($id)
    {
        $company = Company::findorfail($id);

        if ($company->image) {
            Storage::disk('public')->delete($company->image);
        }

        $company->delete();

        return redirect()->route('company.index')->with('success', 'Company Deleted Sucessfully');
    }
}
