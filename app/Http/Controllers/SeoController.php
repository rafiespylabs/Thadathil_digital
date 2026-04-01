<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PageSeo;
class SeoController extends Controller
{
   public function index()
    {
        return view('backend.page_seo');
    }
    public function data(Request $request)
    {
        $seoData = PageSeo::select(['id', 'page_name', 'meta_title', 'meta_description', 'meta_keywords' ,
         'canonical_url','schema_json']);
        return \Yajra\DataTables\DataTables::of($seoData)
            ->addIndexColumn() 
            ->addColumn('actions', function ($seo) {
                return '<a href="#" class="edit-btn text-blue-600 hover:text-blue-900 mr-2" data-id="' . $seo->id . '">Edit</a>
                <a href="#" class="delete-btn text-red-600 hover:text-red-900" data-id="' . $seo->id . '">Delete</a>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }
    public function store(Request $request)
    {
        $request->validate([
            'page_name' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string',
            'meta_keywords' => 'required|string',
            'canonical_url' => 'nullable|url|max:255',
        ]);

        PageSeo::create($request->all());
        return response()->json(['success' => 'SEO data created successfully.']);
    }
    public function edit($id)
    {
        $seo = PageSeo::findOrFail($id);
        return response()->json($seo);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'page_name' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string',
            'meta_keywords' => 'required|string',
            'canonical_url' => 'nullable|url|max:255',
        ]);
        $seo = PageSeo::findOrFail($id);
        $seo->update($request->all());
        return response()->json(['success' => 'SEO data updated successfully.']);
    }  
    public function destroy($id)
    {
        $seo = PageSeo::findOrFail($id);
        $seo->delete();
        return response()->json(['success' => 'SEO data deleted successfully.']);
    } 
}
