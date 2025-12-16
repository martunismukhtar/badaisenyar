<?php

use Illuminate\Support\Facades\Route;
use Modules\ManajemenUser\app\Http\Controllers\ManajemenUserController;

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
//     Route::resource('manajemenuser', ManajemenUserController::class)->names('manajemenuser');
// });

Route::get('/manajemenuser', 'ManajemenUserController@index')->name('manajemenuser');
Route::prefix('manajemenuser')->group(function () {
    Route::post('/deleteRole/{username}/{id_level}', 'ManajemenUserController@deleteRole')->name('manajemenuser.deleteRole');
    Route::post('/insertRoleUser', 'ManajemenUserController@insertRoleUser')->name('manajemenuser.insertRoleUser');
});
