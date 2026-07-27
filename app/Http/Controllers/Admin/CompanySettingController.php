<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\Request;

class CompanySettingController extends Controller
{
    public function index()
    {
        $setting = CompanySetting::firstOrCreate(['id' => 1]);
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = CompanySetting::firstOrCreate(['id' => 1]);
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'whatsapp_number' => 'nullable|string|max:100',
            'google_maps_url' => 'nullable|string',
            'working_hours' => 'nullable|string',
            'about_footer' => 'nullable|string',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['logo'] = '/uploads/' . $filename;
        }

        $setting->update($validated);
        return back()->with('success', 'Company settings and logo updated successfully!');
    }
}
