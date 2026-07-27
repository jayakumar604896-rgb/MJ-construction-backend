<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class ContactEnquiryController extends Controller
{
    public function index()
    {
        $enquiries = ContactEnquiry::latest()->get();
        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function updateStatus(Request $request, $id)
    {
        $enquiry = ContactEnquiry::findOrFail($id);
        $request->validate(['status' => 'required|string']);
        $enquiry->update(['status' => $request->status]);
        return back()->with('success', 'Enquiry status updated successfully!');
    }

    public function destroy($id)
    {
        $enquiry = ContactEnquiry::findOrFail($id);
        $enquiry->delete();
        return back()->with('success', 'Enquiry deleted successfully!');
    }
}
