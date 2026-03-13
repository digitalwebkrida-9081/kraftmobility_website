<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| These routes render the Blade views that were migrated from your
| original static HTML pages.
|
*/

Route::view('/', 'index')->name('home');
Route::view('/about-us', 'about-us')->name('about');
Route::view('/blog', 'blog')->name('blog');
Route::view('/contact-us', 'contact-us')->name('contact');
Route::view('/login', 'login')->name('login');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy');
Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms');
Route::view('/website-disclaimer', 'website-disclaimer')->name('disclaimer');
Route::view('/cookie-policy', 'cookie-policy')->name('cookie_policy');

Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Service pages (converted from static HTML to Blade)
Route::view('/services/destination-service', 'service.destination-service')
    ->name('services.destination');

Route::view('/services/immigration-service', 'service.immigration-service')
    ->name('services.immigration');

Route::view('/services/shipment-household-service', 'service.shipment-household-service')
    ->name('services.shipment_household');

Route::view('/services/tax-advisory-service', 'service.tax-advisory-service')
    ->name('services.tax_advisory');

Route::view('/services/furniture-rental-service', 'service.furniture-rental-service')
    ->name('services.furniture_rental');

Route::view('/services/car-rental-service', 'service.car-rental-service')
    ->name('services.car_rental');

Route::view('/services/corporate-housing-service', 'service.corporate-housing-service')
    ->name('services.corporate_housing');

// Location pages (converted from static HTML to Blade)
Route::view('/locations/mumbai', 'locations.mumbai')
    ->name('locations.mumbai');

Route::view('/locations/bengaluru', 'locations.bengaluru')
    ->name('locations.bengaluru');

Route::view('/locations/pune', 'locations.pune')
    ->name('locations.pune');

Route::view('/locations/chennai', 'locations.chennai')
    ->name('locations.chennai');

Route::view('/locations/hydrabad', 'locations.hydrabad')
    ->name('locations.hydrabad');

Route::view('/locations/delhi', 'locations.delhi')
    ->name('locations.delhi');

Route::view('/locations/ahmedabad', 'locations.ahmedabad')
    ->name('locations.ahmedabad');

Route::view('/locations/kolakata', 'locations.kolakata')
    ->name('locations.kolakata');

Route::view('/locations/guwahati', 'locations.guwahati')
    ->name('locations.guwahati');

Route::view('/services/PR-service', 'service.PR-service')
    ->name('services.pr_service');


