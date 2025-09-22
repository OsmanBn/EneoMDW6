<?php

Route::group(['middleware' => ['web','can:dispatch'], 'prefix' => 'dispatching', 'namespace' => 'Modules\Dispatching\Http\Controllers'], function()
{
    Route::get('/data', 'DispatchingController@data');
    Route::get('/cashier', 'DispatchingController@cashier')->name('cashier-dispatch');
    Route::get('/team', 'DispatchingController@team')->name('team-dispatch');
    Route::get('/caisse', 'DispatchingController@caisse')->name('caisse-dispatch');
    Route::get('/strong', 'DispatchingController@strong')->name('strong-dispatch');
    Route::get('/create-cashier', 'DispatchingController@createCashier')->name('create-cashier-dispatch')->middleware('role:agence-dispatch');
    Route::get('/create-team', 'DispatchingController@createTeam')->name('create-team-dispatch')->middleware('role:agence-dispatch');
    Route::get('/delete/{id}','DispatchingController@delete')->name('delete-dispatch')->middleware('can:delete-dispatch');

    //Post fuction
    Route::post('/createcashier', 'DispatchingController@saveCashier')->middleware('role:agence-dispatch');
    Route::post('/createteam', 'DispatchingController@saveTeam')->middleware('role:agence-dispatch');

    //The annexs functions
    Route::get('/excel-caisse/{type}', 'DispatchingController@excelCaisse')->name('excel-caisse-dispatch');
    Route::get('/excel/{type}', 'DispatchingController@Excel')->name('excel-dispatch');



    //Les routes administratives
    Route::group(['middleware' => ['role:admin-dispatch|chief-dispatch|schedule-dispatch'], 'prefix' => 'admin'], function(){
        //Admin Function
        Route::get('/function', 'adminController@function')->name('admin-function-dispatch')->middleware('can:planing-dispatch');
        Route::post('/savefunction', 'adminController@savefunction');
        Route::get('/updatefunction', 'adminController@updatefunction');
        Route::get('/deletefunction/{id}', 'adminController@deletefunction')->name('delete-function-dispatch');

        //Admin Staff Agency
        Route::get('/staffagency', 'adminController@staffagency')->name('admin-staffagency-dispatch');
        Route::post('/savestaffagency', 'adminController@savestaffagency');
        Route::get('/updatestaffagency', 'adminController@updatestaffagency');
        Route::get('/deletestaffagency/{id}', 'adminController@deletestaffagency')->name('delete-staffagency-dispatch');

        //Admin Team
        Route::get('/team', 'adminController@team')->name('admin-team-dispatch')->middleware('can:team-dispatch');
        Route::post('/saveteam', 'adminController@saveteam');
        Route::get('/updateteam', 'adminController@updateteam');
        Route::get('/deleteteam/{id}', 'adminController@deleteteam')->name('delete-team-dispatch');

        //Admin relaunch
        Route::get('/relaunch', 'adminController@relaunch')->name('admin-relaunch-dispatch')->middleware('can:relaunch-dispatch');
        Route::post('/saverelaunch', 'adminController@saverelaunch');
        Route::get('/updaterelaunch', 'adminController@updaterelaunch');
        Route::get('/deleterelaunch/{id}', 'adminController@deleterelaunch')->name('delete-relaunch-dispatch');
    });
});
