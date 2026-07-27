<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\Request;

class HeroSliderController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::orderBy('sort_order', 'asc')->get();
        return view('admin.hero_sliders.index', compact('sliders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'cta_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:8192',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image'] = '/uploads/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        HeroSlider::create($validated);
        return back()->with('success', 'Hero slide created successfully with uploaded banner!');
    }

    public function update(Request $request, $id)
    {
        $slider = HeroSlider::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'cta_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:8192',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image'] = '/uploads/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $slider->update($validated);
        return back()->with('success', 'Hero slide updated successfully!');
    }

    public function destroy($id)
    {
        $slider = HeroSlider::findOrFail($id);
        $slider->delete();
        return back()->with('success', 'Hero slide deleted successfully!');
    }
}
