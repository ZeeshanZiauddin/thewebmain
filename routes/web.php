<?php

use App\Http\Controllers\Api\SearchController;
use App\Livewire\Pages\Contact;
use Illuminate\Support\Facades\Route;
use App\Models\Policy;
use App\Livewire\Pages\Home;
/*
|--------------------------------------------------------------------------
| Home, about, contact Page Route
|--------------------------------------------------------------------------
*/

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/contact-us', 'pages::contact')->name('contact');
Route::livewire('/about-us', 'pages::about')->name('about');
/*
|--------------------------------------------------------------------------
| Umrah Routes LIST, SHOW
|--------------------------------------------------------------------------
*/
Route::livewire('/umrah-packages', 'pages::umrah.list')->name('umrah.list');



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


// Route::view('/offline', '/vendor/laravelpwa/offline.blade.php');

Route::get('/offline', function () {
    return view('vendor.laravelpwa.offline');
})->name('offline');