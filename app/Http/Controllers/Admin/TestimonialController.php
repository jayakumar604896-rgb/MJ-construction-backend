<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'designation_location' => 'nullable|string',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'project_type' => 'nullable|string',
        ]);

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['avatar'] = '/uploads/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        Testimonial::create($validated);
        return back()->with('success', 'Testimonial added successfully!');
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'designation_location' => 'nullable|string',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'project_type' => 'nullable|string',
        ]);

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['avatar'] = '/uploads/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $testimonial->update($validated);
        return back()->with('success', 'Testimonial updated successfully!');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted successfully!');
    }
}
