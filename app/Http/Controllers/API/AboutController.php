<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function show()
    {
        $about = AboutSection::first();
        return response()->json([
            'success' => true,
            'data' => $about,
        ]);
    }

    public function update(Request $request)
    {
        $about = AboutSection::firstOrCreate(['id' => 1]);
        $about->update($request->all());
        return response()->json([
            'success' => true,
            'message' => 'About section updated',
            'data' => $about,
        ]);
    }
}
