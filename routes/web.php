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



/*
|--------------------------------------------------------------------------
| Call, Whatsapp or email to trips and holiday
|--------------------------------------------------------------------------
*/
Route::get('/call', function () {

    $phone = db_config('website.site.phone');

    if (!$phone) {
        abort(404);
    }

    // Keep only digits and +
    $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);

    return redirect()->away('tel:' . $cleanPhone);

})->name('call');


Route::get('/whatsapp', function () {

    $phone = db_config('website.site.whatsapp');

    if (!$phone) {
        abort(404);
    }

    // Remove everything except digits
    $cleanPhone = preg_replace('/\D/', '', $phone);

    return redirect()->away('https://wa.me/' . $cleanPhone);

})->name('whatsapp');