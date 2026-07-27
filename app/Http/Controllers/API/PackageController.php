<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $packages,
        ]);
    }

    public function show($slug)
    {
        $package = Package::where('slug', $slug)->first();

        if (!$package) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $package,
        ]);
    }

    public function store(Request $request)
    {
        $package = Package::create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Package created',
            'data' => $package,
        ], 201);
    }
}
