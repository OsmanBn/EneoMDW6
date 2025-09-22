<?php

Route::group(['middleware' =>  ['web'], 'prefix' => 'prepaid', 'namespace' => 'Modules\Prepaid\Http\Controllers'], function()
{
    //Les routes principales
    Route::get('/token','PrepaidController@token')->name('token-prepaid');

    //Les routes annexes
    Route::get('/data','PrepaidController@getRefill');
});
