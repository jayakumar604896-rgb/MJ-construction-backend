<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CompanySettingController;
use App\Http\Controllers\API\HeroSliderController;
use App\Http\Controllers\API\AboutController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\PackageController;
use App\Http\Controllers\API\GalleryController;
use App\Http\Controllers\API\TestimonialController;
use App\Http\Controllers\API\BrandController;
use App\Http\Controllers\API\FaqController;
use App\Http\Controllers\API\ProcessController;
use App\Http\Controllers\API\ContactEnquiryController;
use App\Http\Controllers\API\RolePermissionController;

Route::prefix('v1')->group(function () {
    // Dynamic Content APIs
    Route::get('/settings', [CompanySettingController::class, 'show']);
    Route::post('/settings', [CompanySettingController::class, 'update']);

    Route::get('/hero-sliders', [HeroSliderController::class, 'index']);
    Route::post('/hero-sliders', [HeroSliderController::class, 'store']);

    Route::get('/about', [AboutController::class, 'show']);
    Route::post('/about', [AboutController::class, 'update']);

    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/services/{slug}', [ServiceController::class, 'show']);
    Route::post('/services', [ServiceController::class, 'store']);

    Route::get('/packages', [PackageController::class, 'index']);
    Route::get('/packages/{slug}', [PackageController::class, 'show']);
    Route::post('/packages', [PackageController::class, 'store']);

    Route::get('/gallery', [GalleryController::class, 'index']);
    Route::get('/testimonials', [TestimonialController::class, 'index']);
    Route::get('/brands', [BrandController::class, 'index']);
    Route::get('/faqs', [FaqController::class, 'index']);
    Route::get('/process-steps', [ProcessController::class, 'index']);
    Route::get('/social-links', [\App\Http\Controllers\API\SocialLinkController::class, 'index']);

    // Contact Enquiry API
    Route::post('/contact', [ContactEnquiryController::class, 'store']);
    Route::get('/enquiries', [ContactEnquiryController::class, 'index']);

    // Roles & Permissions APIs
    Route::get('/roles', [RolePermissionController::class, 'getRoles']);
    Route::get('/permissions', [RolePermissionController::class, 'getPermissions']);
    Route::post('/roles', [RolePermissionController::class, 'storeRole']);
});
