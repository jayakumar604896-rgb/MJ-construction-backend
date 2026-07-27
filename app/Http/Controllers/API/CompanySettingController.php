<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\Request;

class CompanySettingController extends Controller
{
    public function show()
    {
        $settings = CompanySetting::first();
        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $settings = CompanySetting::firstOrCreate(['id' => 1]);
        $settings->update($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Company settings updated successfully',
            'data' => $settings,
        ]);
    }
}
