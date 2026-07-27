<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $items = GalleryItem::orderBy('sort_order', 'asc')->get();
        return view('admin.gallery.index', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'image_file' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:8192',
            'client_name' => 'nullable|string',
            'location' => 'nullable|string',
            'project_year' => 'nullable|string',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image'] = '/uploads/' . $filename;
        }

        GalleryItem::create($validated);
        return back()->with('success', 'Gallery project added successfully!');
    }

    public function update(Request $request, $id)
    {
        $item = GalleryItem::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:8192',
            'client_name' => 'nullable|string',
            'location' => 'nullable|string',
            'project_year' => 'nullable|string',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image'] = '/uploads/' . $filename;
        }

        $item->update($validated);
        return back()->with('success', 'Gallery project updated successfully!');
    }

    public function destroy($id)
    {
        $item = GalleryItem::findOrFail($id);
        $item->delete();
        return back()->with('success', 'Gallery project deleted successfully!');
    }
}
