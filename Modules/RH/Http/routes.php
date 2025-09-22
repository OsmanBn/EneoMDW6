<?php

Route::group(['middleware' => ['web','can:rh'], 'prefix' => 'rh', 'namespace' => 'Modules\RH\Http\Controllers'], function()
{
    Route::get('/data', 'RHController@data');

    Route::get('/list', 'RHController@list')
        ->name('list-besoin');

    Route::get('/resolve', 'RHController@resolve')
        ->name('resolve-besoin');

    Route::get('/poste', 'RHController@poste')
        ->name('poste');

    Route::get('/create-poste', 'RHController@createPoste')
        ->name('create-poste');

    Route::get('/delete-poste/{id}', 'RHController@deletePoste')
        ->name('delete-poste');

    Route::post('/create', 'RHController@create');

    Route::post('/update', 'RHController@update');

    Route::get('/assign-besoin/{id}', 'RHController@assign')
        ->name('assign-besoin');

    Route::get('/create-besoin/{id}', 'RHController@createBesoin')
        ->name('create-besoin');

    Route::get('/delete-besoin/{id}', 'RHController@deleteBesoin')
        ->name('delete-besoin');

    Route::get('/list-ressource', 'RHController@listRessource')
        ->name('list-ressource');

    Route::post('/create-ressource', 'RHController@createRessource');

    Route::get('/update-ressource', 'RHController@updateRessource')
        ->name('update-ressource');

    Route::get('/unassign-ressource/{id}', 'RHController@unassignRessource')
        ->name('unassign-ressource');

    Route::get('/delete-ressource/{id}', 'RHController@deleteRessource')
        ->name('delete-ressource');

    Route::get('/approve-besoin/{id}', 'RHController@approveBesoin')
        ->name('approve-besoin');

    Route::get('/reject-besoin/{id}', 'RHController@rejectBesoin')
        ->name('reject-besoin');

    Route::get('/rejecter-besoin', 'RHController@rejecterBesoin')
        ->name('rejecter-besoin');

    Route::get('/recrutement-besoin/{id}', 'RHController@recrutement')
        ->name('recrutement-besoin');


    //les routes d'administration des incidents

    //Admin organisation
    Route::get('/admin/organisation', 'adminController@organisation')->name('organisation');
    Route::post('/admin/saveorganisation', 'adminController@saveOrganisation');
    Route::get('/admin/updateorganisation', 'adminController@updateOrganisation');
    Route::get('/admin/deleteOrganisation/{id}', 'adminController@deleteOrganisation')->name('delete-organisation');

    //Admin categorie
    Route::get('/admin/categorie', 'adminController@categorie')->name('categorie');
    Route::post('/admin/savecategorie', 'adminController@saveCategorie');
    Route::get('/admin/updatecategorie', 'adminController@updateCategorie');
    Route::get('/admin/deleteCategorie/{id}', 'adminController@deleteCategorie')->name('delete-categorie');

    //Admin grade
    Route::get('/admin/grade', 'adminController@grade')->name('grade');
    Route::post('/admin/savegrade', 'adminController@saveGrade');
    Route::get('/admin/updategrade', 'adminController@updateGrade');
    Route::get('/admin/deleteGrade/{id}', 'adminController@deleteGrade')->name('delete-grade');

    //Admin ast
    Route::get('/admin/ast', 'adminController@ast')->name('ast');
    Route::post('/admin/saveast', 'adminController@saveAst');
    Route::get('/admin/updateast', 'adminController@updateAst');
    Route::get('/admin/deleteAst/{id}', 'adminController@deleteAst')->name('delete-ast');

});
