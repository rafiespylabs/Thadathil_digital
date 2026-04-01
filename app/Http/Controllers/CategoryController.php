<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('backend.categories');
    }
    public function data(Request $request)
    {
        $categories = \App\Models\Tbl_categories::select(['id', 'category_name']);
        return \Yajra\DataTables\DataTables::of($categories)
            ->addIndexColumn() 
            ->addColumn('actions', function ($category) {
                return '<button class="edit-btn text-blue-600 hover:text-blue-900 mr-2" data-id="' . $category->id . '">Edit</button> | <button class="delete-btn text-red-600 hover:text-red-900" data-id="' . $category->id . '">Delete</button>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }   
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        \App\Models\Tbl_categories::create($request->only('category_name'));
        return response()->json(['success' => 'Category created successfully.']);
    }
    public function edit($id)
    {
        $category = \App\Models\Tbl_categories::findOrFail($id);
        return response()->json($category);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);
        $category = \App\Models\Tbl_categories::findOrFail($id);
        $category->update($request->only('category_name'));
        return response()->json(['success' => 'Category updated successfully.']);
    }
    public function destroy($id)
    {
        $category = \App\Models\Tbl_categories::findOrFail($id);
        $category->delete();
        return response()->json(['success' => 'Category deleted successfully.']);
    }
}
