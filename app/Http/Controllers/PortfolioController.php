<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tbl_portfolios;
use App\Models\Tbl_categories;
class PortfolioController extends Controller
{
    public function index()
    {
        $categories = Tbl_categories::all();
        return view('backend.portfolios', compact('categories'));
    }
    public function data(Request $request)
    {
        $portfolios = Tbl_portfolios::with('category')->select(['id', 'category_id', 'caption', 'description', 'image']);
        return \Yajra\DataTables\DataTables::of($portfolios)
            ->addIndexColumn() 
            ->addColumn('category_name', function ($portfolio) {
                return $portfolio->category ? $portfolio->category->category_name : 'Uncategorized';
            })
            ->addColumn('actions', function ($portfolio) {
                return '<button class="edit-btn text-blue-600 hover:text-blue-900 mr-2" data-id="' . $portfolio->id . '">Edit</button> | <button class="delete-btn text-red-600 hover:text-red-900" data-id="' . $portfolio->id . '">Delete</button>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }  
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:tbl_categories,id',
            'caption' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['category_id', 'caption', 'description', 'sort_order']);
        if ($request->hasFile('image')) {
            $imagesDir = public_path('portfolio_images');
            if (!file_exists($imagesDir)) {
                mkdir($imagesDir, 0755, true);
            }
            $imageName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($imagesDir, $imageName);
            $data['image'] = 'portfolio_images/' . $imageName;
        }
        Tbl_portfolios::create($data);
        return response()->json(['success' => 'Portfolio created successfully.']);
    }
    public function edit($id)
    {
        $portfolio = Tbl_portfolios::findOrFail($id);
        return response()->json($portfolio);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:tbl_categories,id',
            'caption' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $portfolio = Tbl_portfolios::findOrFail($id);
        $data = $request->only(['category_id', 'caption', 'description', 'sort_order']);
        if ($request->hasFile('image')) {
            $imagesDir = public_path('portfolio_images');
            if (!file_exists($imagesDir)) {
                mkdir($imagesDir, 0755, true);
            }
            $imageName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($imagesDir, $imageName);
            $data['image'] = 'portfolio_images/' . $imageName;
        }
        $portfolio->update($data);
        return response()->json(['success' => 'Portfolio updated successfully.']);
    }
    public function destroy($id)
    {
        $portfolio = Tbl_portfolios::findOrFail($id);
        $portfolio->delete();
        return response()->json(['success' => 'Portfolio deleted successfully.']);
    }
}
