<?php

use App\Http\Controllers\BehaviorEventController;
use App\Http\Controllers\CallbackRequestController;
use App\Http\Controllers\ClassicSiteController;
use App\Http\Controllers\PhoneClickController;
use App\Http\Controllers\PublicEmployeeSmsConsentController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ClassicSiteController::class, 'home']);
Route::get('/home-concept', [ClassicSiteController::class, 'homeConcept']);
Route::get('/home-concept/{variant}', [ClassicSiteController::class, 'homeConcept'])
    ->where('variant', '[a-z]+');
Route::get('/windows', [ClassicSiteController::class, 'windowsIndex']);
Route::get('/doors', [ClassicSiteController::class, 'doorsIndex']);
Route::get('/new-construction', [ClassicSiteController::class, 'newConstruction']);
Route::get('/compare', [ClassicSiteController::class, 'compare']);
Route::get('/for/{slug}', [ClassicSiteController::class, 'audience'])
    ->where('slug', '[a-z0-9\-]+');
Route::get('/referrals', [ReferralController::class, 'landing']);
Route::post('/referrals/apply', [ReferralController::class, 'apply'])->name('referrals.apply');
Route::get('/r/{code}', [ReferralController::class, 'redirect'])
    ->where('code', '[A-Za-z0-9\-]+');
Route::get('/invite/{code}', [ReferralController::class, 'invite'])
    ->where('code', '[A-Za-z0-9\-]+');

Route::permanentRedirect('/windows/martin-elevate', '/brand-collections/brand-marvin-elevate-collection');
Route::permanentRedirect('/windows/martin-vivid', '/brand-collections/brand-marvin-vivid-collection');
Route::permanentRedirect('/windows/marvin-essne', '/brand-collections/brand-marvin-essential-collection');
Route::permanentRedirect('/windows/marvin-modern', '/brand-collections/brand-marvin-modern-collection');
Route::permanentRedirect('/windows/marvin-ultimate', '/brand-collections/brand-marvin-ultimate-collection');
Route::permanentRedirect('/windows/marvin-windows', '/brands/marvin');

Route::get('/windows/{slug}', [ClassicSiteController::class, 'windowBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/doors/{slug}', [ClassicSiteController::class, 'doorBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::permanentRedirect('/brand', '/brands');

Route::get('/brands', [ClassicSiteController::class, 'brandIndex']);

Route::get('/brands/{slug}', [ClassicSiteController::class, 'brandBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/door-brands/{slug}', [ClassicSiteController::class, 'doorBrandBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/brand-collections/{slug}', [ClassicSiteController::class, 'brandCollectionBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/collection/{slug}', [ClassicSiteController::class, 'legacyBrandCollectionRedirect'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/window-type/{slug}', [ClassicSiteController::class, 'windowTypeBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/door-types/{slug}', [ClassicSiteController::class, 'doorTypeBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/blog', [ClassicSiteController::class, 'blogIndex']);

Route::get('/blog/{slug}', [ClassicSiteController::class, 'blogBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/county-hub-pages/{slug}', [ClassicSiteController::class, 'countyHubBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/window-replacement/{slug}', [ClassicSiteController::class, 'windowReplacementBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+');

Route::get('/gallery', [ClassicSiteController::class, 'gallery']);
Route::get('/glossary', [ClassicSiteController::class, 'glossary']);
Route::get('/faq', [ClassicSiteController::class, 'faq']);
Route::get('/testimonials', [ClassicSiteController::class, 'testimonials']);
Route::get('/financing', [ClassicSiteController::class, 'financing']);
Route::get('/about', [ClassicSiteController::class, 'about']);
Route::get('/contacts', [ClassicSiteController::class, 'contacts']);
Route::get('/privacy-policy', [ClassicSiteController::class, 'privacyPolicy']);
Route::get('/terms', [ClassicSiteController::class, 'terms']);
Route::get('/employee-sms', [PublicEmployeeSmsConsentController::class, 'show'])->name('employee-sms.show');
Route::post('/employee-sms', [PublicEmployeeSmsConsentController::class, 'requestConfirmation'])
    ->middleware('throttle:10,1')->name('employee-sms.request');
Route::get('/employee-sms/confirm/{token}', [PublicEmployeeSmsConsentController::class, 'showConfirmation'])
    ->where('token', '[a-f0-9]{64}')->name('employee-sms.confirm');
Route::post('/employee-sms/confirm/{token}', [PublicEmployeeSmsConsentController::class, 'confirm'])
    ->where('token', '[a-f0-9]{64}')->middleware('throttle:10,1')->name('employee-sms.apply');
Route::get('/special-offers', [ClassicSiteController::class, 'specialOffers']);
Route::post('/contact-form', [ClassicSiteController::class, 'submitContactForm'])->name('contact.submit');
Route::post('/callback-request', [CallbackRequestController::class, 'store'])->name('callback-request.store');
Route::post('/phone-click', [PhoneClickController::class, 'store'])->name('phone-click.store');
Route::post('/visit', [VisitController::class, 'store'])->name('visit.store');
Route::post('/t/events', [BehaviorEventController::class, 'store'])
    ->middleware('throttle:60,1')
    ->name('behavior.events');
Route::get('/service-area-phones.json', [ClassicSiteController::class, 'serviceAreaPhones'])
    ->name('service-area-phones');

