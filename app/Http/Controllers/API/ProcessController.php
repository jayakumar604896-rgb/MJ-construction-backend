<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ProcessStep;

class ProcessController extends Controller
{
    public function index()
    {
        $steps = ProcessStep::orderBy('step_number', 'asc')->get();
        return response()->json([
            'success' => true,
            'data' => $steps,
        ]);
    }
}
