<?php

Route::group(['middleware' =>  ['web','can:monitoring'], 'prefix' => 'monitoring', 'namespace' => 'Modules\Monitoring\Http\Controllers'], function()
{
    //Le package de route du monitoring lineaire
    Route::get('/billing', 'MonitoringController@billing')->name('billing-monitoring');
    Route::get('/difference', 'MonitoringController@difference')->name('difference-monitoring');
    Route::get('/defective', 'MonitoringController@defective')->name('defective-monitoring');
    Route::get('/fraud', 'MonitoringController@fraud')->name('fraud-monitoring');
    Route::get('/sc', 'MonitoringController@sc')->name('sc-monitoring');
    Route::get('/inactive', 'MonitoringController@inactive')->name('inactive-monitoring');
    Route::get('/without', 'MonitoringController@without')->name('without-monitoring');
    Route::get('/connection', 'MonitoringController@connection')->name('connection-monitoring');
    Route::get('/subscription', 'MonitoringController@subscription')->name('subscription-monitoring');
    Route::get('/claim', 'MonitoringController@claim')->name('claim-monitoring');
    Route::get('/new', 'MonitoringController@new')->name('new-monitoring');
    Route::get('/zero', 'MonitoringController@zero')->name('zero-monitoring');
    Route::get('/non', 'MonitoringController@non')->name('non-monitoring');
    Route::get('/estimate', 'MonitoringController@estimate')->name('estimate-monitoring');


    //Les routes annexes
    Route::get('/excel-monitoring/{type}','MonitoringController@Excel')->name('excel-monitoring')->middleware('can:monitoring');
});
