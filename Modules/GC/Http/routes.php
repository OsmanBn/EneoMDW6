<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['web','can:gc'], 'prefix' => 'gc', 'namespace' => 'Modules\GC\Http\Controllers'], function()
{
    //Routes des requêtes et réclamations
    Route::get('/list', 'GCController@list')->name('list-gc');
    Route::get('/my', 'GCController@my')->name('my-gc');
    Route::get('/resolve', 'GCController@myResolve')->name('my-resolve-gc');
    Route::get('/assign', 'GCController@assign')->name('assign-gc')->middleware('can:assign-gc');
    Route::get('/assign-resolve', 'GCController@assignResolve')->name('assign-resolve-gc');
    Route::get('/assign-team', 'GCController@assignTeam')->name('assign-team-gc')->middleware('can:assign-gc');
    Route::get('/list-request', 'GCController@listRequest')->name('request-gc');
    Route::get('/relaunch-request', 'GCController@listRelaunch')->name('relaunch-gc')->middleware('can:task-gc');

    //Les routes annexes
    Route::get('/data','GCController@data');
    Route::get('/getcms','GCController@getCms');
    Route::get('/excel-gc','GCController@ExcelExport')->name('excel-gc');
    Route::get('/my-assign','GCController@myAssign')->name('my-assign-gc');
    Route::post('/team-assign','GCController@teamAssign')->middleware('can:assign-gc');
    Route::post('/team-relaunch','GCController@teamRelaunch')->middleware('can:task-gc');
    Route::get('/my-unassign','GCController@myUnAssign')->name('my-unassign-gc')->middleware('can:assign-gc');
    Route::get('/create-request','GCController@createRequest')->name('create-request-gc');
    Route::get('/update-request/{id}','GCController@editRequest')->name('update-request-gc');
    Route::get('/delete-request/{id}','GCController@deleteRequest')->name('delete-request-gc');
    Route::post('/create-request','GCController@storeRequest');
    Route::post('/update-request','GCController@updateRequest');

//    //Les routes des taches
    Route::get('/list-task', 'TaskController@listTask')->name('task-gc');
    Route::get('/create-task', 'TaskController@editTask')->name('create-task-gc');


    //Les routes des administrations
    //Admin Type
    Route::get('/admin/type', 'adminController@type')->name('type');
    Route::post('/admin/savetype', 'adminController@saveType');
    Route::get('/admin/updatetype', 'adminController@updateType');
    Route::get('/admin/deleteType/{id}', 'adminController@deleteType')->name('delete-type');
});
