<?php

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
});

Route::get('/settings', function () {
    return view('settings');
});

Route::get('/test', function () {
    return view('test');
});

Route::get('/auth/redirect', function () {
    return Socialite::driver('github')->redirect();
});

Route::get('/auth/callback', function () {
    $user = Socialite::driver('github')->user();

    $data = User::findOrCreate($user);

    // $token = JWTAuth::fromUser($user);
    
    dd($user->token);
    
    dd($data);
    // $user->token
});

Route::get('/auth/logout', function () {
    Auth::logout(); // Invalidate the user's session in your Laravel application
    return redirect('/'); // Redirect to a desired page after logout
});
