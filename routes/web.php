<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::get('/terms-and-conditions', [SiteController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('privacy');
Route::get('/thank-you', [SiteController::class, 'thankYou'])->name('thank-you');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/tours/{slug}', [CatalogController::class, 'tourType'])->name('tours.show');
Route::get('/destinations', [SiteController::class, 'destinations'])->name('destinations.index');
Route::get('/destinations/{slug}', [CatalogController::class, 'destination'])->name('destinations.show');
Route::get('/faqs', [SiteController::class, 'faqs'])->name('faqs');
Route::get('/testimonials', [SiteController::class, 'testimonials'])->name('testimonials');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// One endpoint for every enquiry form.
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

require __DIR__.'/admin.php';
