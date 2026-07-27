<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderBy('sort_order', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $brands,
        ]);
    }
}
