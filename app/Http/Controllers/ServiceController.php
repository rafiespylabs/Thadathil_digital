<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tbl_services;
use App\Models\ServiceImage;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        return view('backend.services');
    }

    public function data(Request $request)
    {
        $services = Tbl_services::select(['id', 'caption', 'content','icon','short_description']);
        return DataTables::of($services)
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
            'caption' => 'required|string|max:255',
            'content' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->only(['caption', 'content','short_description','sort_order']);
        $slug = Str::slug($request->input('caption'));
        $count = Tbl_services::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count) {
            $slug = $slug . '-' . ($count + 1);
        }
        $data['slug'] = $slug;
        if ($request->hasFile('icon')) {
            $iconsDir = public_path('icons');
            if (!file_exists($iconsDir)) {
                mkdir($iconsDir, 0755, true);
            }
            $iconName = time() . '_' . uniqid() . '.' . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->move($iconsDir, $iconName);
            $data['icon'] = 'icons/' . $iconName;
        }
        $service = Tbl_services::create($data);

        // Handle slider images
        if ($request->hasFile('slider_images')) {
            $sliderDir = public_path('services/slider');
            if (!file_exists($sliderDir)) {
                mkdir($sliderDir, 0755, true);
            }
            foreach ($request->file('slider_images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($sliderDir, $imageName);
                ServiceImage::create([
                    'service_id' => $service->id,
                    'image_path' => 'services/slider/' . $imageName
                ]);
            }
        }

        return response()->json(['success' => 'Service created successfully.']);
    }

    public function edit($id)
    {
        $service = Tbl_services::with('images')->findOrFail($id);
        return response()->json($service);
    }

    public function update(Request $request, $id)
    {
        $service = Tbl_services::findOrFail($id);
        $request->validate([
            'caption' => 'required|string|max:255',
            'content' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sort_order' => 'nullable|integer',
        ]);
        $data = $request->only(['caption', 'content','short_description','sort_order']);
        $slug = Str::slug($request->input('caption'));
        $count = Tbl_services::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count) {
            $slug = $slug;
        }
        if ($request->hasFile('icon')) {
            // Delete old icon if exists
            if ($service->icon && file_exists(public_path($service->icon))) {
                unlink(public_path($service->icon));
            }

            $iconsDir = public_path('icons');
            if (!file_exists($iconsDir)) {
                mkdir($iconsDir, 0755, true);
            }
            $iconName = time() . '_' . uniqid() . '.' . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->move($iconsDir, $iconName);
            $data['icon'] = 'icons/' . $iconName;
        }
        $data['slug'] = $slug;
        $service->update($data);

        // Handle additional slider images
        if ($request->hasFile('slider_images')) {
            $sliderDir = public_path('services/slider');
            if (!file_exists($sliderDir)) {
                mkdir($sliderDir, 0755, true);
            }
            foreach ($request->file('slider_images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($sliderDir, $imageName);
                ServiceImage::create([
                    'service_id' => $service->id,
                    'image_path' => 'services/slider/' . $imageName
                ]);
            }
        }

        return response()->json(['success' => 'Service updated successfully.']);
    }

    public function destroy($id)
    {
        $service = Tbl_services::findOrFail($id);

        // Delete icon file if exists
        if ($service->icon && file_exists(public_path($service->icon))) {
            unlink(public_path($service->icon));
        }

        // Delete associated slider images from storage
        foreach ($service->images as $image) {
            if (file_exists(public_path($image->image_path))) {
                unlink(public_path($image->image_path));
            }
        }

        $service->delete();

        return response()->json(['success' => 'Service deleted successfully.']);
    }

    public function deleteImage($id)
    {
        $image = ServiceImage::findOrFail($id);
        if (file_exists(public_path($image->image_path))) {
            unlink(public_path($image->image_path));
        }
        $image->delete();

        return response()->json(['success' => 'Image deleted successfully.']);
    }
}
