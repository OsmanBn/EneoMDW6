<?php

Route::group(['middleware' => ['web','can:authorization'], 'prefix' => 'authorization', 'namespace' => 'Modules\Authorization\Http\Controllers'], function()
{
    //Route en GET
//    Route::get('/list', function(){
//        return redirect(route('list',['type'=>'all']));
//    });
    Route::get('/list/{type?}', 'AuthorizationController@electrician')->name('list-electrician-auth');
    Route::get('/history/{id?}', 'AuthorizationController@history')->name('history-electrician-auth');
    Route::get('/addelectrician', 'AuthorizationController@create')->middleware('can:create-authorization')->name('add-electrician-auth');
    Route::get('/editelectrician/{id}', 'AuthorizationController@edit')->middleware('can:create-authorization')->name('edit-electrician-auth');
    Route::get('/removeelectrician/{id}', 'AuthorizationController@delete')->middleware('can:admin-authorization')->name('delete-electrician-auth');
    Route::get('/session', 'AuthorizationController@session')->name('list-session-auth');
    Route::get('/addsession', 'AuthorizationController@createsession')->middleware('can:create-authorization')->name('add-session-auth');
    Route::get('/editsession/{id}', 'AuthorizationController@editsession')->middleware('can:create-authorization')->name('edit-session-auth');
    Route::get('/removesession/{id}', 'AuthorizationController@deletesession')->middleware('can:create-authorization')->name('delete-session-auth');
    Route::get('/training', 'AuthorizationController@training')->middleware('can:add-authorization')->name('training-auth');
    Route::get('/addtraining', 'AuthorizationController@createtraining')->middleware('can:nation-authorization','can:add-authorization')->name('add-training-auth');
    Route::get('/edittraining/{id}', 'AuthorizationController@edittraining')->middleware('can:nation-authorization','can:add-authorization')->name('edit-training-auth');
    Route::get('/removetraining/{id}', 'AuthorizationController@deletetraining')->middleware('can:nation-authorization','can:add-authorization')->name('delete-training-auth');
    Route::get('/associate', 'AuthorizationController@associate')->middleware('can:associate-authorization')->name('associate-auth');
    Route::get('/addassociate/{id?}', 'AuthorizationController@createassociate')->middleware('can:associate-authorization')->name('add-associate-auth');
    Route::get('/updateassociate', 'AuthorizationController@updateassociate')->middleware('can:associate-authorization');
    Route::get('/removeassociate/{id}', 'AuthorizationController@deleteassociate')->middleware('can:associate-authorization')->name('delete-associate-auth');


    //Routes et Post
    Route::post('/createtraining', 'AuthorizationController@savetraining')->middleware('can:nation-authorization','can:add-authorization');
    Route::post('/updatetraining', 'AuthorizationController@updatetraining')->middleware('can:nation-authorization','can:add-authorization');
    Route::post('/createsession', 'AuthorizationController@savesession')->middleware('can:associate-authorization');
    Route::post('/updatesession', 'AuthorizationController@updatesession')->middleware('can:associate-authorization');
    Route::post('/save', 'AuthorizationController@save')->middleware('can:create-authorization');
    Route::post('/update', 'AuthorizationController@update')->middleware('can:create-authorization');
    Route::post('/createassociate', 'AuthorizationController@saveassociate')->middleware('can:associate-authorization');
    Route::post('/savehabilitation', 'AuthorizationController@savehabilitation')->middleware('can:create-authorization');
    Route::post('/savehealth', 'AuthorizationController@savehealth')->middleware('can:create-authorization');
    Route::post('/savesanction', 'AuthorizationController@savesanction')->middleware('can:create-authorization');


    //Routes annexes
    Route::get('/data','AuthorizationController@data');
    Route::get('/excel/{type?}', 'AuthorizationController@excel')->name('excel-auth');
    Route::get('/excel-associate', 'AuthorizationController@excelAssociate')->name('associate-excel-auth');
    Route::get('/excel-session', 'AuthorizationController@excelSession')->name('session-excel-auth');
    Route::get('/publipostage/{id}', 'AuthorizationController@publipostage')->name('publipostage-auth');


    //Les routes administratives
    Route::group(['prefix' => 'admin', 'middleware' => ['role:admin-authorization|config-authorization']], function(){
        Route::get('/contractor', 'adminController@contractor')->name('admin-contractor-auth');
        Route::get('/function', 'adminController@function')->name('admin-function-auth');
        Route::get('/exploitation', 'adminController@exploitation')->name('admin-exploitation-auth');
        Route::get('/type', 'adminController@type')->name('admin-type-auth');
        Route::get('/purpose', 'adminController@purpose')->name('admin-purpose-auth');
        Route::get('/hab', 'adminController@habilitation')->name('admin-hab-auth');
        Route::get('/top', 'adminController@top')->name('admin-top-auth');
        Route::get('/organe', 'adminController@organe')->name('admin-center-auth');



        //Routes Annexes
        Route::post('/savecontractor', 'adminController@savecontractor');
        Route::get('/updatecontractor', 'adminController@updatecontractor');
        Route::get('/deletecontractor/{id}', 'adminController@deletecontractor')->name('admin-delete-contractor-auth');
        Route::post('/savefunction', 'adminController@savefunction');
        Route::get('/updatefunction', 'adminController@updatefunction');
        Route::get('/deletefunction/{id}', 'adminController@deletefunction')->name('admin-delete-function-auth');
        Route::post('/savetype', 'adminController@savetype');
        Route::get('/updatetype', 'adminController@updatetype');
        Route::get('/deletetype/{id}', 'adminController@deletetype')->name('admin-delete-type-auth');
        Route::post('/saveexploitation', 'adminController@saveexploitation');
        Route::get('/updateexploitation', 'adminController@updateexploitation');
        Route::get('/deleteexploitation/{id}', 'adminController@deleteexploitation')->name('admin-delete-exploitation-auth');
        Route::post('/savepurpose', 'adminController@savepurpose');
        Route::get('/updatepurpose', 'adminController@updatepurpose');
        Route::get('/deletepurpose/{id}', 'adminController@deletepurpose')->name('admin-delete-purpose-auth');
        Route::post('/savehab', 'adminController@savehabilitation');
        Route::get('/updatehab', 'adminController@updatehabilitation');
        Route::get('/deletehab/{id}', 'adminController@deletehabilitation')->name('admin-delete-hab-auth');
        Route::post('/savetop', 'adminController@savetop');
        Route::get('/updatetop', 'adminController@updatetop');
        Route::get('/deletetop/{id}', 'adminController@deletetop')->name('admin-delete-top-auth');
        Route::post('/saveorgane', 'adminController@saveorgane');
        Route::get('/updateorgane', 'adminController@updateorgane');
        Route::get('/deleteorgane/{id}', 'adminController@deleteorgane')->name('admin-delete-center-auth');
    });
});
