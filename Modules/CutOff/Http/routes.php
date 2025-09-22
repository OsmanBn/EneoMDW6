<?php

Route::group(['middleware' => ['web','can:cut'], 'prefix' => 'cutoff', 'namespace' => 'Modules\CutOff\Http\Controllers'], function()
{
    //Routes des coupures rémises
    Route::get('/list', 'CutOffController@list')->name('list-cut');
    Route::get('/processlist', 'CutOffController@processlist')->name('processlist-cut');
    Route::get('/cutlist', 'CutOffController@cutList')->name('cutlist-cut');
    Route::get('/discountlist', 'CutOffController@discountList')->name('discountlist-cut');
    Route::get('/list-resolve', 'CutOffController@resolve')->name('resolve-cut');
    Route::get('/assign', 'CutOffController@assign')->name('assign-cut')->middleware('can:assign-cut');
    Route::post('/team-assign', 'CutOffController@teamAssign');



    //Les fonctions annexes
    Route::get('/data','CutOffController@data');
    Route::get('/excel-cut-unassign','GCController@ExcelExportUnAssgin')->name('excel-cut-assign');



    //Les routes des administrations
    //Admin company
    Route::get('/admin/company', 'adminController@company')->name('company-cut');
    Route::post('/admin/savecompany', 'adminController@saveCompany');
    Route::get('/admin/updatecompany', 'adminController@updateCompany');
    Route::get('/admin/deleteCompany/{id}', 'adminController@deleteCompany')->name('delete-company');
    //Admin équipe
    Route::get('/admin/team', 'adminController@team')->name('team-cut');
    Route::post('/admin/saveteam', 'adminController@saveTeam');
    Route::get('/admin/editteam/{id}', 'adminController@editTeam')->name('edit-team-cut');
    Route::post('/admin/updateteam', 'adminController@updateTeam');
    Route::get('/admin/deleteTeam/{id}', 'adminController@deleteTeam')->name('delete-team');
});
