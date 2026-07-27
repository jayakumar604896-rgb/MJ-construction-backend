<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CompanySettingController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ProcessStepController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\RolePermissionController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Admin Auth Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/forgot-password', [AdminAuthController::class, 'forgotPassword'])->name('admin.forgot');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected Admin CRM Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Company Settings
    Route::get('/settings', [CompanySettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [CompanySettingController::class, 'update'])->name('settings.update');

    // Hero Sliders
    Route::resource('hero-sliders', HeroSliderController::class)->except(['create', 'show', 'edit'])->names('hero_sliders');

    // About Us Content
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::post('/about', [AboutController::class, 'update'])->name('about.update');

    // Services Module
    Route::resource('services', ServiceController::class)->except(['create', 'show', 'edit']);

    // Packages Module
    Route::resource('packages', PackageController::class)->except(['create', 'show', 'edit']);

    // Gallery Module
    Route::resource('gallery', GalleryController::class)->except(['create', 'show', 'edit']);

    // Testimonials Module
    Route::resource('testimonials', TestimonialController::class)->except(['create', 'show', 'edit']);

    // Brands Module
    Route::resource('brands', BrandController::class)->except(['create', 'show', 'edit']);

    // FAQs Module
    Route::resource('faqs', FaqController::class)->except(['create', 'show', 'edit']);

    // Work Process Module
    Route::resource('process', ProcessStepController::class)->except(['create', 'show', 'edit']);

    // Contact Enquiries
    Route::get('/enquiries', [ContactEnquiryController::class, 'index'])->name('enquiries.index');
    Route::post('/enquiries/{id}/status', [ContactEnquiryController::class, 'updateStatus'])->name('enquiries.status');
    Route::delete('/enquiries/{id}', [ContactEnquiryController::class, 'destroy'])->name('enquiries.destroy');

    // Roles & Permissions
    Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RolePermissionController::class, 'storeRole'])->name('roles.store');
    Route::put('/roles/{id}', [RolePermissionController::class, 'updateRole'])->name('roles.update');
    Route::delete('/roles/{id}', [RolePermissionController::class, 'destroyRole'])->name('roles.destroy');

    // Profile Details & Security
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [\App\Http\Controllers\Admin\ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Social Media Module
    Route::resource('social-media', \App\Http\Controllers\Admin\SocialLinkController::class)->except(['create', 'show', 'edit'])->names('social');
});
