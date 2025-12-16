<?php

use Illuminate\Support\Facades\Route;
use Modules\Preregistrasi\app\Http\Controllers\PreregistrasiController;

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
//     Route::resource('preregistrasi', PreregistrasiController::class)->names('preregistrasi');
// });

Route::prefix('preregistrasi')->group(function () {
    // TODO :: SSO lagi down jadi pakek login biasa dulu untuk testing
  //  Route::get('/', 'PreregistrasiController@index')->name('preregistrasi');
    Route::get('/dev', 'PreregistrasiController@dev')->name('preregistrasi.dev');
    Route::get('/cekIDBayar', 'PreregistrasiController@cekIDBayar')->name('preregistrasi.cekIDBayar');
    Route::get('/previewcetak/{id}', 'PreregistrasiController@previewcetak')->name('preregistrasi.previewcetak');
    Route::get('/pdfCetakIDbayar/{id}', 'PreregistrasiController@pdfCetakIDbayar')->name('preregistrasi.pdfCetakIDbayar');
    Route::post('/prosesDaftar', 'PreregistrasiController@prosesDaftar')->name('preregistrasi.prosesdaftar');
    Route::post('/prosesCekIDBayar', 'PreregistrasiController@prosesCekIDBayar')->name('preregistrasi.prosesCekIDBayar');
    Route::post('/prosesCekSudahBayar', 'PreregistrasiController@prosesCekSudahBayar')->name('preregistrasi.prosesCekSudahBayar');
    Route::post('/tesUpload', 'PreregistrasiController@tesUpload')->name('preregistrasi.tesUpload');
    Route::post('/getKabupaten', 'PreregistrasiController@getKabupaten')->name('preregistrasi.getKabupaten');
    Route::post('/getKabupatenLahir', 'PreregistrasiController@getKabupaten')->name('preregistrasi.getKabupatenLahir');
    Route::get('/sharedata', 'PreregistrasiController@ShareData')->name('preregistrasi.sharedata');
    Route::get('/sharedataPPI', 'PreregistrasiController@sharedataPPI')->name('preregistrasi.sharedataPPI');
    Route::get('/ShareDataPPIbyID', 'PreregistrasiController@ShareDataPPIbyID')->name('preregistrasi.ShareDataPPIbyID');
    Route::get('/ShareDataBelumBayarPPI', 'PreregistrasiController@ShareDataBelumBayarPPI')->name('preregistrasi.ShareDataBelumBayarPPI');
    Route::get('/ShareDataBelumBayar', 'PreregistrasiController@ShareDataBelumBayar')->name('preregistrasi.ShareDataBelumBayar');
    Route::get('/isLogin', 'PreregistrasiController@isLogin')->name('preregistrasi.isLogin');
    Route::get('/cekSudahBayar', 'PreregistrasiController@cekSudahBayar')->name('preregistrasi.cekSudahBayar');

    // Route::get('/hak-akses', 'AuthController@HakAkses')->name('hak-akses');
    // Route::get('/logout', 'AuthController@logOut')->name('logout');
    // Route::post('/get_akses_prodi', 'AuthController@getProdiAkses')->name('get_akses_prodi');
    // Route::post('/go-dashboard', 'AuthController@goDashboard')->name('go-dashboard');

    // Route::get('/login-sso', 'AuthController@loginSSO')->name('loginSSO');
});
