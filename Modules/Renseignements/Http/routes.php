<?php

Route::group(['middleware' => ['web','can:incident'], 'prefix' => 'incident', 'namespace' => 'Modules\Renseignements\Http\Controllers'], function()
{
    Route::get('/data', 'RenseignementController@getData');

    Route::get('/create', 'RenseignementController@create')
        ->middleware('can:update-incident')
        ->name('create');

    Route::post('/create', 'RenseignementController@save')
        ->middleware('can:create-incident');

    Route::get('/delete-incident/{id}', 'RenseignementController@delete')
        ->middleware('can:delete-incident')
        ->name('delete-incident');

    Route::get('/update/{id}', 'RenseignementController@showUpdate')
        ->middleware('can:update-incident')
        ->name('update-incident');
    Route::post('/update', 'RenseignementController@update')
        ->middleware('can:update-incident');


//    Route::get('/delete/{renseignement}', 'RenseignementController@delete')
//        ->middleware('can:delete,renseignement')
//        ->name('delete-renseignement');
//
//    Route::get('/show/{renseignement}', 'RenseignementController@read')
//        ->name('show-renseignement');

    Route::get('/list', 'RenseignementController@list')
        ->name('list');

    Route::get('/my', 'RenseignementController@mylist')
        ->middleware('can:mes-incident')
        ->name('mylist');

    Route::get('/resolu', 'RenseignementController@resolu')
        ->name('resolu');

    Route::post('/media','RenseignementController@media');
    Route::get('/export-excel','RenseignementController@exportExcel')->name('excel-incident');

    //les routes d'administration des incidents

    //Admin degat
    Route::get('/admin/degat', 'adminController@degat')->name('degat');
    Route::post('/admin/savedegat', 'adminController@saveDegat');
    Route::get('/admin/updatedegat', 'adminController@updateDegat');
    Route::get('/admin/deleteDegat/{id}', 'adminController@deleteDegat')->name('delete-degat');
    //Admin constructeur
    Route::get('/admin/constructeur', 'adminController@constructeur')->name('constructeur');
    Route::post('/admin/saveconstructeur', 'adminController@saveConstructeur');
    Route::get('/admin/updateconstructeur', 'adminController@updateConstructeur');
    Route::get('/admin/deleteConstructeur/{id}', 'adminController@deleteConstructeur')->name('delete-constructeur');
    //Admin stateholder
    Route::get('/admin/stateholder', 'adminController@stateholder')->name('stateholder');
    Route::post('/admin/savestateholder', 'adminController@saveStateholder');
    Route::get('/admin/updatestateholder', 'adminController@updateStateholder');
    Route::get('/admin/deleteStateholder/{id}', 'adminController@deleteStateholder')->name('delete-stateholder');
    //Admin Cause
    Route::get('/admin/cause', 'adminController@cause')->name('cause');
    Route::post('/admin/savecause', 'adminController@saveCause');
    Route::get('/admin/updatecause', 'adminController@updateCause');
    Route::get('/admin/deleteCause/{id}', 'adminController@deleteCause')->name('delete-cause');
    //Admin Poteau
    Route::get('/admin/poteau', 'adminController@poteau')->name('poteau');
    Route::post('/admin/savepoteau', 'adminController@savePoteau');
    Route::get('/admin/updatepoteau', 'adminController@updatePoteau');
    Route::get('/admin/deletePoteau/{id}', 'adminController@deletePoteau')->name('delete-poteau');
    //Admin Transfo
    Route::get('/admin/transfo', 'adminController@transfo')->name('transfo');
    Route::post('/admin/savetransfo', 'adminController@saveTransfo');
    Route::get('/admin/updatetransfo', 'adminController@updateTransfo');
    Route::get('/admin/deleteTransfo/{id}', 'adminController@deleteTransfo')->name('delete-transfo');
    //Admin Isolateur
    Route::get('/admin/isolateur', 'adminController@isolateur')->name('isolateur');
    Route::post('/admin/saveisolateur', 'adminController@saveIsolateur');
    Route::get('/admin/updateisolateur', 'adminController@updateIsolateur');
    Route::get('/admin/deleteIsolateur/{id}', 'adminController@deleteIsolateur')->name('delete-isolateur');
    //Admin Cable
    Route::get('/admin/cable', 'adminController@cable')->name('cable');
    Route::post('/admin/savecable', 'adminController@saveCable');
    Route::get('/admin/updatecable', 'adminController@updateCable');
    Route::get('/admin/deleteCable/{id}', 'adminController@deleteCable')->name('delete-cable');
    //Admin Region
    Route::get('/admin/region', 'adminController@region')->name('region');
    Route::post('/admin/saveregion', 'adminController@saveRegion');
    Route::get('/admin/updateregion', 'adminController@updateRegion');
    Route::get('/admin/deleteRegion/{id}', 'adminController@deleteRegion')->name('delete-region');
    //Admin Dex
    Route::get('/admin/dex', 'adminController@dex')->name('dex');
    Route::post('/admin/savedex', 'adminController@saveDex');
    Route::get('/admin/updatedex', 'adminController@updateDex');
    Route::get('/admin/deleteDex/{id}', 'adminController@deleteDex')->name('delete-dex');
    //Admin Depart
    Route::get('/admin/depart', 'adminController@depart')->name('depart');
    Route::post('/admin/savedepart', 'adminController@saveDepart');
    Route::get('/admin/updatedepart', 'adminController@updateDepart');
    Route::get('/admin/deleteDepart/{id}', 'adminController@deleteDepart')->name('delete-depart');
    //Admin Base
    Route::get('/admin/base', 'adminController@base')->name('base');
    Route::post('/admin/savebase', 'adminController@saveBase');
    Route::get('/admin/updatebase', 'adminController@updateBase');
    Route::get('/admin/deleteBase/{id}', 'adminController@deleteBase')->name('delete-base');
});
