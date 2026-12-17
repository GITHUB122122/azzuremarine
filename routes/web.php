<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('services.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

/*
| Legacy URLs from the previous static site: permanent redirects to their
| equivalent pages (the partnership details now live on the About page).
*/
Route::permanentRedirect('/index.html', '/');
Route::permanentRedirect('/about.html', '/about');
Route::permanentRedirect('/services.html', '/services');
Route::permanentRedirect('/contact.html', '/contact');
Route::permanentRedirect('/termsandconditions.html', '/terms-and-conditions');
Route::permanentRedirect('/partnerships.html', '/about#partnerships');

/*
| BACKEND INTEGRATION POINT (enquiries). When ready, add:
| Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');
| The enquiry form component detects the route name automatically.
*/
