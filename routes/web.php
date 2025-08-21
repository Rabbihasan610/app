<?php

use App\View\Components\Search;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\User\FavoriteController;

Route::get('/clear', function () {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return back();
});

// User Support Ticket
Route::controller(SupportController::class)->prefix('support')->name('support.')->group(function () {
    Route::get('/all', 'supportTicket')->name('index');
    Route::get('new', 'openSupport')->name('open');
    Route::post('create', 'storeSupport')->name('store');
    Route::get('view/{number}', 'viewSupport')->name('view');
    Route::post('reply/{number}', 'replySupport')->name('reply');
    Route::post('close/{number}', 'closeSupport')->name('close');
    Route::get('download/{number}', 'supportDownload')->name('download');
});


// seach for global and services

Route::get('search', [SearchController::class, 'search'])->name('search');


Route::controller(WebController::class)->group(function () {

    // blog routes
    Route::get('/blogs', 'blogs')->name('blogs');
    Route::get('/blog/{slug}', 'blogDetails')->name('blog.details');

    // authenticate route
    Route::middleware(['check.status'])->group(function () {
        Route::post('fav-store', 'fvtStore')->name('fvtStore');
    });

  
    //pages routes

    Route::as('web.pages.')->group(function () {
        Route::get('about-us', 'about_us')->name('about-us');
        Route::view('contact-us', 'web.pages.contact-us')->name('contact-us');
        Route::post('contact-us', 'contact_us');
    });

    // pages

    Route::get('/services/{slug?}', 'services')->name('services');
    Route::get('category/services/{slug}', 'categorywiseservices')->name('categorywiseservices');


    //web
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');
    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');
    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');
    Route::post('subscribe', 'subscribe')->name('subscribe');
    Route::get('policy/{slug}/{id}', 'policyPages')->name('policy.pages');
    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});


// Favorite

Route::post('add-favorite', [FavoriteController::class, 'store'])->name('favorite.store');

Route::get('get-property-type-info/{val}', [WebController::class, 'getPropertyTypeInfo'])->name('get-property-type-info');

require __DIR__ . '/auth.php';
