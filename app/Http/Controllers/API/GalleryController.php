<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = GalleryItem::query();
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $items = $query->orderBy('sort_order', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }
}
