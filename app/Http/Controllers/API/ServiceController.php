<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $services,
        ]);
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)->first();

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $service,
        ]);
    }

    public function store(Request $request)
    {
        $service = Service::create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Service created',
            'data' => $service,
        ], 201);
    }
}
