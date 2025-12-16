<?php

use Illuminate\Support\Facades\Route;
use Modules\Referensi\app\Http\Controllers\ReferensiController;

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
//     Route::resource('referensi', ReferensiController::class)->names('referensi');
// });


Route::prefix('referensi')->group(function () {
    // TODO :: SSO lagi down jadi pakek login biasa dulu untuk testing
    Route::post('/getLokasi', 'ReferensiController@getLokasi')->name('referensi.getLokasi');
    Route::post('/getFakultasBuka', 'ReferensiController@getFakultasBuka')->name('referensi.getFakultasBuka');
    Route::post('/getProdiBuka', 'ReferensiController@getProdiBuka')->name('referensi.getProdiBuka');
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