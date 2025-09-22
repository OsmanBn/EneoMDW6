<?php

Route::group(['middleware' => ['web','can:freak'], 'prefix' => 'freak', 'namespace' => 'Modules\Freak\Http\Controllers'], function()
{
    Route::get('/data','FreakController@getData');
    Route::get('/getcms','FreakController@getCms');
    Route::get('/list', 'FreakController@list')->name('list-freak');
    Route::get('/billing', 'FreakController@billing')->name('billing-freak');
    Route::get('/pay', 'FreakController@pay')->name('pay-freak');
    Route::get('/unpay', 'FreakController@unpay')->name('unpay-freak');
    Route::get('/normal', 'FreakController@normaliser')->name('normal-freak');
    Route::get('/fiftynormal', 'FreakController@fiftynormaliser')->name('fifty-normal-freak');
    Route::get('/normalize', 'FreakController@ok')->name('ok-freak');
    Route::get('/my', 'FreakController@my')->name('my-freak');
    Route::get('/resolve', 'FreakController@resolve')->name('resolve-freak');
    Route::get('/focus', 'FreakController@focus')->name('focus-freak');
    Route::get('/file', 'FreakController@file')->name('file-freak');
    Route::get('/recent', 'FreakController@recent')->name('recent-freak');
    Route::get('/incomplet', 'FreakController@incomplet')->name('incomplet-freak');
    Route::get('/create', 'FreakController@create')
        ->middleware('can:create-freak')->name('create-freak');
    Route::post('/create','FreakController@store');
    Route::get('/update/{id}', 'FreakController@update')
        ->middleware('can:create-freak')->name('update-freak');
    Route::post('/update','FreakController@updateFreak');
    Route::get('/edit/{id}', 'FreakController@edit')
        ->middleware('can:edit-freak')->name('edit-freak');
    Route::post('/edit','FreakController@editFreak');
    Route::get('/delete/{id}', 'FreakController@delete')
        ->middleware('can:delete-freak')->name('delete-freak');
    //Route::get('/pdf-list-freak','FreakController@PDFListFreak')->name('pdf-freak');
    Route::get('/excel-list-freak/{type}','FreakController@Excel')->name('excel-freak')->middleware('can:freak');
    //les routes d'administration des fraudes et anomalies

    //Admin compteur
    Route::get('/admin/compteur', 'adminController@compteur')->name('compteur');
    Route::post('/admin/savecompteur', 'adminController@saveCompteur');
    Route::get('/admin/updatecompteur', 'adminController@updateCompteur');
    Route::get('/admin/deleteCompteur/{id}', 'adminController@deleteCompteur')->name('delete-compteur');

    //Admin nombre de fils
    Route::get('/admin/fil', 'adminController@fil')->name('fil');
    Route::post('/admin/savefil', 'adminController@saveFil');
    Route::get('/admin/updatefil', 'adminController@updateFil');
    Route::get('/admin/deleteFil/{id}', 'adminController@deleteFil')->name('delete-fil');

    //Admin type d'anomalie
    Route::get('/admin/anomalie', 'adminController@anomalie')->name('anomalie-freak');
    Route::post('/admin/saveanomalie', 'adminController@saveAnomalie');
    Route::get('/admin/updateanomalie', 'adminController@updateAnomalie');
    Route::get('/admin/deleteAnomalie/{id}', 'adminController@deleteAnomalie')->name('delete-anomalie');

    //Admin type de fraude
    Route::get('/admin/type', 'adminController@type')->name('type-freak');
    Route::post('/admin/savetype', 'adminController@saveType');
    Route::get('/admin/updatetype', 'adminController@updateType');
    Route::get('/admin/deleteType/{id}', 'adminController@deleteType')->name('delete-type');

    //Admin type de equipe
    Route::get('/admin/equipe', 'adminController@equipe')->name('equipe');
    Route::post('/admin/saveequipe', 'adminController@saveEquipe');
    Route::get('/admin/updateequipe', 'adminController@updateEquipe');
    Route::get('/admin/deleteEquipe/{id}', 'adminController@deleteEquipe')->name('delete-equipe');

    //Admin type d'action
    Route::get('/admin/action', 'adminController@action')->name('action');
    Route::post('/admin/saveaction', 'adminController@saveAction');
    Route::get('/admin/updateaction', 'adminController@updateAction');
    Route::get('/admin/deleteAction/{id}', 'adminController@deleteAction')->name('delete-action');

    //Admin type d'activité
    Route::get('/admin/activity', 'adminController@activity')->name('activity');
    Route::post('/admin/saveactivity', 'adminController@saveActivity');
    Route::get('/admin/updateactivity', 'adminController@updateActivity');
    Route::get('/admin/deleteActivity/{id}', 'adminController@deleteActivity')->name('delete-activity');

});
