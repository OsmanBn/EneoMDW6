<?php

Route::group(['middleware' => ['web','can:program'], 'prefix' => 'program', 'namespace' => 'Modules\Program\Http\Controllers'], function()
{
    //Le package de route du programme 1
    Route::get('/one', 'ProgramController@one')->name('list-one');
    Route::get('/updateone/{id}', 'ProgramController@editone')->name('update-one');
    Route::get('/deleteone/{id}', 'ProgramController@deleteone')->name('delete-one');
    Route::post('/saveone','ProgramController@SaveOne');
    Route::post('/updateone','ProgramController@UpdateOne');
    //Le package de route du programme 2
    Route::get('/two', 'ProgramController@two')->name('list-two');
    Route::get('/updatetwo/{id}', 'ProgramController@edittwo')->name('update-two');
    Route::post('/savetwo','ProgramController@SaveTwo');
    Route::post('/updatetwo','ProgramController@UpdateTwo');
    //Le package de route du programme 4
    Route::get('/four', 'ProgramController@four')->name('list-four');
    //Le package de route pour le programme illegaux
    Route::get('/illegaux', 'ProgramController@illegaux')->name('list-illegaux');

    //Le package de route du programme 4
    Route::get('/prepaid', 'ProgramController@prepaid')->name('list-prepaid');
    //Route de sauvegarde pour le programme 4 et les illégaux
    Route::post('savefour','ProgramController@saveFour');
    //Le package de route du programme 4
    Route::get('/compteur', 'ProgramController@compteur')->name('list-compteur');
    //Route de sauvegarde pour le programme 4 et les illégaux
    Route::post('savecompteur','ProgramController@saveCompteur');
    //La route de justificatifs du matériel et autres...
    Route::get('/justif', 'ProgramController@justificatif')->name('list-justif-program');
    Route::post('/savejustif', 'ProgramController@saveJustificatif')->middleware('can:write-program');
    Route::get('/justif-delete/{id}', 'ProgramController@DeleteJustif')->name('delete-justif-program')->middleware('can:write-program');
    Route::get('/justif-update/{id}', 'ProgramController@EditJustif')->name('edit-justif-program')->middleware('can:write-program');
    Route::post('/updatejustif', 'ProgramController@updateJustificatif')->middleware('can:write-program');
    //Le package de route pour les objectifs
    Route::get('/objectif', 'ProgramController@objectif')->name('objectif');
    Route::get('/objectif-delete/{id}', 'ProgramController@DeleteObjectif')->name('delete-objectif');
    Route::get('/objectif-update/{id}', 'ProgramController@EditObjectif')->name('update-objectif');
    Route::post('/saveobjectif','ProgramController@SaveObjectif');
    Route::post('/updateobjectif','ProgramController@UpdateObjectif');
    //Routes annexes
    Route::get('/data','ProgramController@data');
    Route::get('/getcms','ProgramController@getcms');
//    Route::get('/data','ProgramController@getData');
    Route::get('/exportfour/{type}','ProgramController@exportFour')->name('export-four');
    Route::get('/exportcompteur/{type}','ProgramController@exportCompteur')->name('export-compteur');
    Route::get('/exportprepaid/{type}','ProgramController@exportPrepaid')->name('export-prepaid');
    Route::get('/exportillegaux/{type}','ProgramController@exportIllegaux')->name('export-illegaux');
    Route::get('/exportone/{type}','ProgramController@exportOne')->name('export-one');
    Route::get('/exportobjectif/{type}','ProgramController@exportObjectif')->name('export-objectif');
});
