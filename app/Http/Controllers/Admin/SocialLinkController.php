<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function index()
    {
        $socials = SocialLink::orderBy('sort_order', 'asc')->get();
        return view('admin.social.index', compact('socials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:255',
            'url' => 'required|url',
            'icon' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        SocialLink::create($validated);
        return back()->with('success', 'Social media link added successfully!');
    }

    public function update(Request $request, $id)
    {
        $social = SocialLink::findOrFail($id);
        $validated = $request->validate([
            'platform' => 'required|string|max:255',
            'url' => 'required|url',
            'icon' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $social->update($validated);
        return back()->with('success', 'Social media link updated successfully!');
    }

    public function destroy($id)
    {
        $social = SocialLink::findOrFail($id);
        $social->delete();
        return back()->with('success', 'Social media link deleted successfully!');
    }
}
