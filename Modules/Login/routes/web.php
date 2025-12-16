<?php

use Illuminate\Support\Facades\Route;
use Modules\Login\app\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::group([], function () {
//     Route::resource('login', LoginController::class)->names('login');
// });
Route::get('/login', 'LoginController@index')->name('login');
Route::prefix('login')->group(function () {
    // TODO :: SSO lagi down jadi pakek login biasa dulu untuk testing
    Route::get('/', 'LoginController@index')->name('login.auth');
    Route::get('/logout', 'LoginController@logout')->name('login.logout');
    Route::post('/proseslogin', 'LoginController@prosesLogin')->name('login.prosesLogin');

    // Route::get('/hak-akses', 'AuthController@HakAkses')->name('hak-akses');
    // Route::get('/logout', 'AuthController@logOut')->name('logout');
    // Route::post('/get_akses_prodi', 'AuthController@getProdiAkses')->name('get_akses_prodi');
    // Route::post('/go-dashboard', 'AuthController@goDashboard')->name('go-dashboard');

    // Route::get('/login-sso', 'AuthController@loginSSO')->name('loginSSO');
});
