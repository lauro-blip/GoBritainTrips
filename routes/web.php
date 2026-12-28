<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContentPageController;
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
Route::get('/cookie-policy', [SiteController::class, 'cookies'])->name('cookies');
Route::get('/thank-you', [SiteController::class, 'thankYou'])->name('thank-you');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/tours/{slug}', [CatalogController::class, 'tourType'])->name('tours.show');
Route::get('/destinations', [SiteController::class, 'destinations'])->name('destinations.index');
Route::get('/faqs', [SiteController::class, 'faqs'])->name('faqs');
Route::get('/testimonials', [SiteController::class, 'testimonials'])->name('testimonials');

// Inner pages copied from the live site (countries, cities, signature locations, travellers, travel styles + hubs).
// Every 301 below keeps the query string, so old ad links keep their UTMs, gclid, fbclid, msclkid...
$moved = fn (string $to) => redirect($to.(($qs = request()->getQueryString()) ? '?'.$qs : ''), 301);

// Old links that never had a page here (typo / retired pages): send them to the closest useful page.
Route::get('/by-traveler/history-buffsby', fn () => $moved('/travel-styles/history-buffs'));
Route::get('/signature-locations/castles-heritage', fn () => $moved('/signature-locations'));

Route::get('/destinations/{slug}', fn (string $slug) => $moved('/'.$slug))->whereIn('slug', ['england', 'wales'])->name('destinations.show');
Route::get('/{section}/{slug?}', [ContentPageController::class, 'show'])
    ->where('section', 'england|wales|vacations-experiences|signature-locations|by-traveler|travel-styles|meet-our-team')
    ->where('slug', '[a-z0-9-]+')->name('content.show');

// Old WordPress URLs keep working (301).
// A retired package (for example the old Portugal trips) goes to the package list, not to a 404.
Route::get('/package/{slug}', fn (string $slug) => $moved(\App\Models\Package::published()->where('slug', $slug)->exists() ? '/packages/'.$slug : '/packages'));
Route::get('/about-us', fn () => $moved('/about'));
Route::get('/contact-us', fn () => $moved('/contact'));
Route::get('/terms-conditions', fn () => $moved('/terms-and-conditions'));

// Raw WordPress archive URLs from the old site map to the matching inner page (301), else to the nearest hub.
$legacy = function (string $section, string $slug) {
    $slug = preg_replace('/^(city_|by_traveler-|travel_styles-|signature_locations?-|signature_loactions-)/', '', $slug);
    $slug = ['first-time-visitors' => 'first-time-traveler'][$slug] ?? $slug;
    $slug = ['solo' => 'solo-travelers', 'cornwall-and-lands-end' => 'cornwall-lands-end', 'eryri' => 'eryri-snowdonia-national-park', 'pembrokeshire-coast' => 'pembrokeshire-coast', 'the-lake-district' => 'the-lake-district'][$slug] ?? $slug;
    $has = fn (string $s) => \App\Models\ContentPage::where('slug', $s)->exists();
    return match ($section) {
        'cities' => collect(['england/', 'wales/'])->map(fn ($c) => $c.$slug)->first($has) ?? 'destinations',
        'by_traveler-list' => $has('by-traveler/'.$slug) ? 'by-traveler/'.$slug : 'by-traveler',
        'travel-styles-collections' => $has('travel-styles/'.$slug) ? 'travel-styles/'.$slug : ($slug === 'first-time-traveler' && $has('travel-styles/first-time-visitors') ? 'travel-styles/first-time-visitors' : 'travel-styles'),
        default => (\App\Models\ContentPage::where('slug', 'like', 'signature-locations/%')->pluck('slug')->first(fn ($s) => str_contains($s, $slug) && $slug !== '') ?? 'signature-locations'),
    };
};
Route::get('/{section}/{slug}', fn (string $section, string $slug) => $moved('/'.$legacy($section, $slug)))
    ->where('section', 'cities|by_traveler-list|travel-styles-collections|signature_locations-lists|signature-collections')->where('slug', '[A-Za-z0-9_-]+');
Route::get('/countries/{slug}', fn (string $slug) => $moved('/'.$slug))->whereIn('slug', ['england', 'wales']);
Route::get('/category/blog', fn () => $moved('/blog'));

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// One endpoint for every enquiry form.
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

require __DIR__.'/admin.php';
