<?php

Route::group(['middleware' => ['web','can:feeder'], 'prefix' => 'feeder', 'namespace' => 'Modules\Feeder\Http\Controllers'], function()
{
    //Les routes principales
    Route::get('/list', 'FeederController@list')->name('list-feeder');
    Route::get('/my', 'FeederController@show')->middleware('can:my-feeder')->name('my-feeder');
    Route::get('/create', 'FeederController@create')->middleware('can:create-feeder')->name('create-feeder');


    //Les routes annexes
    Route::get('/data','FeederController@getData');
    Route::post('/save','FeederController@store')->middleware('can:create-feeder');
    Route::post('/update','FeederController@update')->middleware('can:edit-feeder');
    Route::get('/delete/{id}','FeederController@destroy')->middleware('can:delete-feeder')->name('remove-feeder');
    Route::get('/edit/{id}','FeederController@edit')->middleware('can:edit-feeder')->name('edit-feeder');
    Route::get('/excel/{type}','FeederController@ExcelExport')->name('excel-feeder');


    //Les routes administratives
    Route::group(['prefix' => 'admin', 'middleware' => 'can:admin-feeder'], function(){
        Route::get('/list', 'AdminController@list')->name('admin-list-feeder');
    });
});
