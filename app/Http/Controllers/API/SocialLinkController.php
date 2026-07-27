<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;

class SocialLinkController extends Controller
{
    public function index()
    {
        $links = SocialLink::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $links,
        ]);
    }
}
