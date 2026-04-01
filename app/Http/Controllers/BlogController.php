<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Tbl_blogs;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        return view('backend.blogs');
    }
    public function data(Request $request)
    {
        $blogs = Tbl_blogs::select(['id', 'title', 'content','slug','blog_image','nutshell','quote']);
        return \Yajra\DataTables\DataTables::of($blogs)
            ->addIndexColumn() 
            ->addColumn('actions', function ($blog) {
                return '<button class="edit-btn text-blue-600 hover:text-blue-900 mr-2" data-id="' . $blog->id . '">Edit</button> 
                        <button class="delete-btn text-red-600 hover:text-red-900" data-id="' . $blog->id . '">Delete</button>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nutshell' => 'nullable|string|max:500',
            'quote' => 'nullable|string|max:255',
        ]);
        $slug = Str::slug($request->input('title'));
        $blog = new Tbl_blogs();
        $blog->title = $request->title;
        $blog->slug = $slug;
        $blog->content = $request->content;
        $blog->nutshell = $request->nutshell;
        $blog->quote = $request->quote;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/blogs'), $imageName);
            $blog->blog_image = 'images/blogs/' . $imageName;
        }
        $blog->save();
        return response()->json(['success' => 'Blog created successfully.']);
    }
    public function edit($id)
    {
        $blog = Tbl_blogs::findOrFail($id);
        return response()->json($blog);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nutshell' => 'nullable|string|max:500',
            'quote' => 'nullable|string|max:255',
        ]);
        $slug = Str::slug($request->input('title'));
        $blog = Tbl_blogs::findOrFail($id);
        $blog->title = $request->title;
        $blog->slug = $slug;
        $blog->content = $request->content;
        $blog->nutshell = $request->nutshell;
        $blog->quote = $request->quote;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/blogs'), $imageName);
            $blog->blog_image = 'images/blogs/' . $imageName;
        }
        $blog->save();
        return response()->json(['success' => 'Blog updated successfully.']);
    }
    public function destroy($id)
    {
        $blog = Tbl_blogs::findOrFail($id);
        $blog->delete();
        return response()->json(['success' => 'Blog deleted successfully.']);
    }   
}
