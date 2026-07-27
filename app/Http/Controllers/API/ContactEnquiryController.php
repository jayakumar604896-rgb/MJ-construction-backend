<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class ContactEnquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'service_interested' => 'nullable|string',
            'budget_or_size' => 'nullable|string',
            'message' => 'required|string',
        ]);

        $enquiry = ContactEnquiry::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for reaching out! Our team will contact you shortly.',
            'data' => $enquiry,
        ], 201);
    }

    public function index()
    {
        $enquiries = ContactEnquiry::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $enquiries,
        ]);
    }
}
