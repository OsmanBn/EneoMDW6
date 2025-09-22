<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', 'HomeController@index');

//Annex root
Route::get('/data','UserController@getData');

// Authentication Routes...
Route::get('/login', 'Auth\LoginController@showLogin')->name('login');
Route::post('/login', 'Auth\LoginController@login');
Route::get('/logout', 'Auth\LoginController@logout')->name('logout');


// Registration Routes...
Route::get('/register', 'Auth\RegisterController@showRegistrationForm')->name('register');
Route::post('/register', 'Auth\RegisterController@register');

// Password Reset Routes...
Route::get('/password/request', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
Route::post('/password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
Route::get('/password/reset/{email}/{token}', 'Auth\ResetPasswordController@showResetForm');
Route::post('/password/reset', 'Auth\ResetPasswordController@reset1')->name('password.reset');

// Mail sent Route
Route::get('/mailsent', 'Auth\ForgotPasswordController@mailSent')->name('mailsent');


Route::get('/profile', 'UserController@profile')->name('profile');
Route::post('/profile', 'UserController@changeProfile');

Route::get('/users', 'UserController@index')->middleware('role:admin');


Route::get('/excel-users','UserController@Excel')->name('excel-user')->middleware('role:admin');

Route::post('/users','UserController@create')->middleware('role:admin')
    ->name('create-user');
Route::get('/update','UserController@update')->middleware('role:admin')
    ->name('update-user');
Route::get('/users/{user}','UserController@delete')
    ->middleware('can:delete-user,role:admin')
    ->name('delete-user');
Route::post('/delete','UserController@deleteGroup')
    ->middleware('can:delete-user,role:admin');