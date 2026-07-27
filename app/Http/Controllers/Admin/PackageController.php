<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('sort_order', 'asc')->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'nullable|string',
            'tagline' => 'nullable|string',
            'description' => 'nullable|string',
            'price_per_sqft' => 'required|string',
            'recommended_for' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($request->name);
        $validated['is_popular'] = $request->has('is_popular') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        Package::create($validated);
        return back()->with('success', 'Pricing package created successfully!');
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'nullable|string',
            'tagline' => 'nullable|string',
            'description' => 'nullable|string',
            'price_per_sqft' => 'required|string',
            'recommended_for' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = Str::slug($request->name);
        $validated['is_popular'] = $request->has('is_popular') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $package->update($validated);
        return back()->with('success', 'Pricing package updated successfully!');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();
        return back()->with('success', 'Pricing package deleted successfully!');
    }
}
