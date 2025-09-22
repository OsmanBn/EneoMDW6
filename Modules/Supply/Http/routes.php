<?php

Route::group(['middleware' => ['web','can:supply'], 'prefix' => 'supply', 'namespace' => 'Modules\Supply\Http\Controllers'], function()
{
    //Les routes principales
    Route::get('/list', 'SupplyController@list')->name('list-supply');
    Route::get('/incomplete', 'SupplyController@incomplete')->name('incomplete-supply')->middleware('can:reply-supply');
    Route::get('/resolve', 'SupplyController@resolve')->name('resolve-supply');
    Route::get('/leader', 'SupplyController@leader')->name('leader-supply')->middleware('role:leader-supply|controller-supply');
    Route::get('/reject', 'SupplyController@reject')->name('reject-supply')->middleware('can:complete-supply');
    Route::get('/create', 'SupplyController@create')->name('create-supply')->middleware('can:create-supply');
    Route::get('/modify/{id}', 'SupplyController@modify')->name('modify-supply')->middleware('can:modify-supply');
    Route::get('/complete/{id}', 'SupplyController@complete')->name('complete-supply')->middleware('can:complete-supply');
    Route::get('/assign', 'SupplyController@assign')->name('assign-supply')->middleware('can:assign-supply');
    Route::get('/relaunch', 'SupplyController@relaunch')->name('relaunch-supply')->middleware('can:relaunch-supply');
    Route::get('/unassign','SupplyController@remove')->middleware('can:remove-supply');

    //Les routes d'action
    Route::get('data','SupplyController@getData');
    Route::get('getcode','SupplyController@getCode');
    Route::post('create','SupplyController@save')->middleware('can:create-supply');
    Route::post('modify','SupplyController@edit')->middleware('can:modify-supply,reply-supply');
    Route::get('/excel-supply/{type}', 'SupplyController@Excel')->name('excel-supply');
    Route::post('assign','SupplyController@assignUp')->middleware('can:assign-supply');
    Route::post('relaunch','SupplyController@relaunchUp')->middleware('can:relaunch-supply');
    Route::post('complete','SupplyController@completeUp')->middleware('can:complete-supply');

    //Les routes administratives
    Route::group(['prefix' => 'admin'], function(){
        //Admin direction
        Route::get('/direction', 'adminController@direction')->name('direction-supply')->middleware('can:create-supply');
        Route::post('/savedirection', 'adminController@saveDirection');
        Route::get('/updatedirection', 'adminController@updateDirection');
        Route::get('/deleteDirection/{id}', 'adminController@deleteDirection')->name('delete-direction-supply');
        //Admin buyer
        Route::get('/buyer', 'adminController@buyer')->name('buyer-supply')->middleware('can:assign-supply');
        Route::post('/savebuyer', 'adminController@saveBuyer');
        Route::get('/updatebuyer', 'adminController@updateBuyer');
        Route::get('/deleteBuyer/{id}', 'adminController@deleteBuyer')->name('delete-buyer-supply');
        //Admin statut
        Route::get('/statut', 'adminController@statut')->name('statut-supply')->middleware('can:complete-supply');
        Route::post('/savestatut', 'adminController@saveStatut');
        Route::get('/updatestatut', 'adminController@updateStatut');
        Route::get('/deleteStatut/{id}', 'adminController@deleteStatut')->name('delete-statut-supply')->middleware('can:complete-supply');
    });
});
