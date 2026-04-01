<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Tbl_studio_services;
class StudioServiceController extends Controller
{
    public function index()
    {
        return view('backend.studio-services');
    }
    public function data(Request $request)
    {
        $services = Tbl_studio_services::select(['id', 'title','description','image']);
        return \Yajra\DataTables\DataTables::of($services)
            ->addIndexColumn() 
            ->addColumn('actions', function ($service) {
                return '<button class="edit-btn text-blue-600 hover:text-blue-900 mr-2" data-id="' . $service->id . '">Edit</button> | <button class="delete-btn text-red-600 hover:text-red-900" data-id="' . $service->id . '">Delete</button>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $service = new Tbl_studio_services();
        $service->title = $request->title;
        $service->description = $request->description;

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('images/studio_services'), $imageName);
            $service->image = $imageName;
        }
        $service->save();

        return response()->json(['success' => 'Studio service created successfully.']);
    }
    public function edit(Tbl_studio_services $studio_service)
    {
        return response()->json($studio_service);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $studio_service = Tbl_studio_services::find($id);
        $studio_service->title = $request->title;
        $studio_service->description = $request->description;
        if($request->hasFile('image')) {
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('images/studio_services'), $imageName);
            $studio_service->image = $imageName;
        }
        $studio_service->save();
        return response()->json(['success' => 'Studio service updated successfully.']); 
    }
}
