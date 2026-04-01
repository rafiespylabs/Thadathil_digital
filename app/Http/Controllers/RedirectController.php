<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RedirectController extends Controller
{
   public function index()
   {
       return view('backend.redirects');
   }
   public function data(Request $request)
   {
         $redirects = \App\Models\Redirect::select(['id', 'old_url', 'new_url', 'status_code', 'is_active']);
         return \Yajra\DataTables\DataTables::of($redirects)
              ->addIndexColumn() 
              ->addColumn('actions', function ($redirect) {
                return '<a href="#" class="edit-btn text-blue-600 hover:text-blue-900 mr-2" data-id="' . $redirect->id . '">Edit</a>';
              })
              ->rawColumns(['actions'])
              ->make(true);
   }
   public function store(Request $request)
   {
       $request->validate([
           'old_url' => 'required|string|max:255',
           'new_url' => 'required|string|max:255',
           'status_code' => 'required|integer|in:301,302',
           'is_active' => 'nullable|boolean',
       ]);
       $data = $request->all();
       $data['is_active'] = $request->boolean('is_active',1);
       $redirect = \App\Models\Redirect::create($data);
       return response()->json(['success' => 'Redirect created successfully']);
   }
   public function edit($id)
   {
       $redirect = \App\Models\Redirect::findOrFail($id);
       return response()->json($redirect);
   }
   public function update(Request $request, $id)
   {
       $request->validate([
           'old_url' => 'required|string|max:255',
           'new_url' => 'required|string|max:255',
           'status_code' => 'required|integer|in:301,302',
           'is_active' => 'nullable|boolean',
       ]);
       $redirect = \App\Models\Redirect::findOrFail($id);
       $data = $request->all();
       $data['is_active'] = $request->boolean('is_active',1);
       $redirect->update($data);
       return response()->json(['success' => 'Redirect updated successfully']);
   }
   public function destroy($id)
   {
       $redirect = \App\Models\Redirect::findOrFail($id);
       $redirect->delete();
       return response()->json(['success' => 'Redirect deleted successfully']);
   }
}
