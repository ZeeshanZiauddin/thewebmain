<?php

use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;
use App\Models\Policy;

/*
|--------------------------------------------------------------------------
| Home Page Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('pages.home');
})->name('home');

/*
|--------------------------------------------------------------------------
| About Us Page Route
|--------------------------------------------------------------------------
*/
Route::get('/about-us', function () {
    // Fetch the policy record with slug 'about-us'
    $aboutPolicy = Policy::where('slug', 'about-us')->firstOrFail();

    // Pass it to the view
    return view('pages.about', [
        'policy' => $aboutPolicy,
    ]);
})->name('about');


Route::get('/contact-us', function () {
    return view('pages.contact');
})->name('contact');

/*
|--------------------------------------------------------------------------
| Policy Pages Route
|--------------------------------------------------------------------------
*/
Route::get('/policies/{policy}', function (Policy $policy) {
    return view('pages.policies.show', compact('policy'));
})->name('policy.show');

/*
|--------------------------------------------------------------------------
| API Route for Destination Search
|--------------------------------------------------------------------------
*/
Route::get('/api/search', [SearchController::class, 'index'])->name('api.destination.search');


/*
|--------------------------------------------------------------------------
| Thank You Page after submission
|--------------------------------------------------------------------------
*/
Route::get('/thank-you', function () {
    return view('pages/thankyou');
})->name('thankyou');