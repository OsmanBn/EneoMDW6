<?php

Route::group(['middleware' => ['web','can:customer'], 'prefix' => 'customer', 'namespace' => 'Modules\Customer\Http\Controllers'], function()
{
    //Le package de route du monitoring lineaire
    Route::get('/list', 'CustomerController@list')->name('list-customer');
    Route::get('/info', 'CustomerController@info')->name('info-customer');

    //Les routes annexes
    Route::get('/excel-customer','CustomerController@Excel')->name('excel-customer')->middleware('can:customer');
    Route::get('/excel-info-customer','CustomerController@ExcelInfo')->name('excel-info-customer')->middleware('can:customer');
    Route::get('/data','CustomerController@data');
    Route::get('/getcms','CustomerController@getcms');
    Route::post('/save','CustomerController@saveContact');
});
