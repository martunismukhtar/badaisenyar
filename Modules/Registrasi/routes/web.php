<?php

use Illuminate\Support\Facades\Route;
use Modules\Registrasi\app\Http\Controllers\RegistrasiController;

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
//     Route::resource('registrasi', RegistrasiController::class)->names('registrasi');
// });
Route::get('/registrasi', 'RegistrasiController@index')->name('registrasi')->middleware('autentikasi');
Route::prefix('registrasi')->middleware('autentikasi')->group(function () {
    // TODO :: SSO lagi down jadi pakek login biasa dulu untuk testing
    Route::get('/', 'RegistrasiController@index')->name('preregistrasi.biodata');
//     Route::get('/previewcetak/{id}', 'PreregistrasiController@previewcetak')->name('preregistrasi.previewcetak');
//     Route::get('/pdfCetakIDbayar/{id}', 'PreregistrasiController@pdfCetakIDbayar')->name('preregistrasi.pdfCetakIDbayar');
//     Route::post('/prosesDaftar', 'PreregistrasiController@prosesDaftar')->name('preregistrasi.prosesdaftar');
//     Route::post('/tesUpload', 'PreregistrasiController@tesUpload')->name('preregistrasi.tesUpload');
//     Route::post('/getKabupaten', 'PreregistrasiController@getKabupaten')->name('preregistrasi.getKabupaten');
//     Route::post('/getKabupatenLahir', 'PreregistrasiController@getKabupaten')->name('preregistrasi.getKabupatenLahir');

//     // Route::get('/hak-akses', 'AuthController@HakAkses')->name('hak-akses');
//     // Route::get('/logout', 'AuthController@logOut')->name('logout');
//     // Route::post('/get_akses_prodi', 'AuthController@getProdiAkses')->name('get_akses_prodi');
//     // Route::post('/go-dashboard', 'AuthController@goDashboard')->name('go-dashboard');

//     // Route::get('/login-sso', 'AuthController@loginSSO')->name('loginSSO');
 });