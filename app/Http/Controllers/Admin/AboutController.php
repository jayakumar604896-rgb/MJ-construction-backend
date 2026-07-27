<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutSection::firstOrCreate(['id' => 1]);
        return view('admin.about.index', compact('about'));
    }

    public function update(Request $request)
    {
        $about = AboutSection::firstOrCreate(['id' => 1]);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'main_description' => 'nullable|string',
            'secondary_description' => 'nullable|string',
            'years_experience' => 'required|integer',
            'completed_projects' => 'required|integer',
            'happy_clients' => 'required|integer',
            'expert_workers' => 'required|integer',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
        ]);

        $about->update($validated);
        return back()->with('success', 'About Section content updated successfully!');
    }
}
