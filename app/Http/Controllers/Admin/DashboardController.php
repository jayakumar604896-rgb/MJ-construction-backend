<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use App\Models\Service;
use App\Models\Package;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'enquiries' => ContactEnquiry::count(),
            'new_enquiries' => ContactEnquiry::where('status', 'new')->count(),
            'services' => Service::count(),
            'packages' => Package::count(),
            'gallery' => GalleryItem::count(),
            'testimonials' => Testimonial::count(),
            'users' => User::count(),
        ];

        $recentEnquiries = ContactEnquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentEnquiries'));
    }
}
