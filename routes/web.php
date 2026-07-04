<?php

use Illuminate\Support\Facades\Route;
//Controller Se Session
use App\Http\Controllers\SessionController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/set-session', function () {
    session([
      
            'name' => 'Maryam',
    'email' => 'maryam@gmail.com',
    'city' => 'Karachi'
    ]);

    return "Session Saved";
});

// Route::get('/get-session', function () {

//     return session('name');


Route::get('/get-name', function () {
    return session('name');
});
Route::get('/get-email', function () {
    return session('email');
});
Route::get('/get-city', function () {
    return session('city');
});
//Ek hi route mein sab values return karna
Route::get('/profile', function () {

    return [
        'Name' => session('name'),
        'Email' => session('email'),
        'City' => session('city'),
    ];

});
// Sab values ek sath dekhna
Route::get('/show-all', function () {

    dd(session()->all());

});
Route::get('/store-country', function () {

    session()->put('country', 'Pakistan');

    return "Country Saved";

});
Route::get('/get-country', function () {

    return session()->get('country');

});


//Controller Se Session

Route::get('/store', [SessionController::class, 'store']);

Route::get('/show', [SessionController::class, 'show']);

//del session
Route::get('/delete-name', function () {

    session()->forget('name');

    return "Name Deleted";

});//multiple session del 
Route::get('/delete', function () {

    session()->forget([
        'name',
        'email'
    ]);

    return "Deleted";

}); 
//Destroy Complete Session (flush())
Route::get('/clear', function () {

    session()->flush();

    return "All Session Removed";

});
//Check Session Exists (has())
Route::get('/check', function () {

    if (session()->has('name')) {

        return "Exists";

    } else {

        return "Not Found";

    }

});
//Default Value
Route::get('/age', function () {

    return session('age',18);

});