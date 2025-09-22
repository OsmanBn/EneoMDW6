<?php

Route::group(['middleware' => ['web','can:task'], 'prefix' => 'todolist', 'namespace' => 'Modules\ToDoList\Http\Controllers'], function()
{
    //Les routes principales
    Route::get('/list', 'ToDoListController@list')->name('list-task')->middleware('can:list-task');
    Route::get('/create', 'ToDoListController@create')->name('create-task')->middleware('can:create-task');
    Route::get('/team', 'ToDoListController@team')->name('team-task');
    Route::get('/secteur', 'ToDoListController@secteur')->name('secteur-task');
    Route::get('/deleteSecteur/{id}', 'ToDoListController@deleteSecteur')->name('delete-secteur');
    Route::get('/historylist', 'ToDoListController@historylist')->name('history-list-task')->middleware('can:history-task');
    Route::get('/supervisorlist', 'ToDoListController@supervisorlist')->name('supervisor-task');
    Route::get('/table/{type}','ToDoListController@convert')->name('table-task');

    //Les routes des sous-modules
    //Les routes des APB
    Route::group(['middleware'=>['role:billing-task'],'prefix'=>'billing','Modules\ToDoList\Http\Controllers'], function (){
        //Les routes principales
        Route::get('/list', 'ModuleController@billingList')->name('list-billing-task');
        Route::get('/current', 'ModuleController@billingCurrent')->name('current-billing-task');
        Route::get('/resolve', 'ModuleController@billingResolve')->name('resolve-billing-task');
        Route::get('/assign', 'ModuleController@billingAssign')->name('assign-billing-task')->middleware('role:dex-task|agence-task');
        Route::post('/assign-team','ModuleController@billingAssignTeam')->middleware('role:dex-task|agence-task');
        //Les routes annexes
        Route::get('/data',function (){
            return redirect(route('data-module-task',['module'=>'billing']));
        });
        Route::get('/currenttask/{type}',function ($type){
            return redirect(route('current-module-task',['module'=>'billing','boolean'=>$type]));
        });
    });
    //Les routes du branchements
    Route::group(['middleware'=>['role:new-task'],'prefix'=>'new','Modules\ToDoList\Http\Controllers'], function (){
        //Les routes principales
        Route::get('/list', 'ModuleController@newList')->name('list-new-task');
        Route::get('/current', 'ModuleController@newCurrent')->name('current-new-task');
        Route::get('/resolve', 'ModuleController@newResolve')->name('resolve-new-task');
        Route::get('/incoherence', 'ModuleController@incoherence')->name('incoherence-new-task');
        Route::get('/assign', 'ModuleController@newAssign')->name('assign-new-task')->middleware('role:dex-task|agence-task');
        Route::post('/assign-team','ModuleController@newAssignTeam')->middleware('role:dex-task|agence-task');
        //Les routes annexes
        Route::get('/data',function (){
            return redirect(route('data-module-task',['module'=>'new']));
        });
        Route::get('/currenttask/{type}',function ($type){
            return redirect(route('current-module-task',['module'=>'new','boolean'=>$type]));
        });
        Route::get('/contractantdata','ModuleController@contractantdata');

        //Les routes des contractants
        Route::get('/contractant', 'ModuleController@contractant')->name('contractant-task')->middleware('role:dex-task|agence-task');
        Route::post('/savecontractant', 'ModuleController@saveContractant');
        Route::get('/updatecontractant', 'ModuleController@updateContractant');
        Route::get('/deleteContractant/{id}', 'ModuleController@deleteContractant')->name('delete-contractant');

    });

    //Les routes annexes
    //Routes data de sous modules
    Route::get('/getdata/{module}','ModuleController@data')->name('data-module-task');
    Route::get('/getcurrenttask/{module}/{boolean}','ModuleController@getCurrentTask')->name('current-module-task');
    Route::get('/excel-monitoring/{type}','ModuleController@Excel')->name('excel-task')->middleware('can:task');
    //Routes data de modules
    Route::get('/data','ToDoListController@getData');
    Route::get('/gettask','ToDoListController@getTask');
    Route::get('/gethistorytask','ToDoListController@getHistoryTask');
    Route::get('/getsupervisortask','ToDoListController@getSupervisorTask');
    Route::get('/getteamtask','ToDoListController@getTeamTask');
    Route::post('/update','ToDoListController@update');
    Route::post('/group','ToDoListController@creategroup');
    Route::post('/secteur', 'ToDoListController@saveSecteur');
    Route::post('/create', 'ToDoListController@save');
    Route::get('/excel-task/{type}','ToDoListController@Excel')->name('excel-task')->middleware('can:task');

    //les routes d'administration des tâches

    //Admin groupes
    Route::get('/admin/group', 'adminController@group')->name('group-task');
    Route::post('/admin/savegroup', 'adminController@saveGroup');
    Route::get('/admin/updategroup', 'adminController@updateGroup');
    Route::get('/admin/deleteGroup/{id}', 'adminController@deleteGroup')->name('delete-group');

    //Admin Liste des skeleton de tâche
    Route::get('/admin/skeleton', 'adminController@skeleton')->name('skeleton-task');
    Route::post('/admin/updateskeleton', 'adminController@updateSkeleton');
//    Route::get('/admin/updateskeleton', 'adminController@updateSkeleton');
    Route::get('/admin/editskeleton/{id}', 'adminController@editSkeleton')->name('edit-skeleton');
    Route::get('/admin/deleteSkeleton/{id}', 'adminController@deleteSkeleton')->name('delete-skeleton');

    //Admin domaine
    Route::get('/admin/domaine', 'adminController@domaine')->name('domaine-task');
    Route::post('/admin/savedomaine', 'adminController@saveDomaine');
    Route::get('/admin/updatedomaine', 'adminController@updateDomaine');
    Route::get('/admin/deleteDomaine/{id}', 'adminController@deleteDomaine')->name('delete-domaine');

    //Admin frequence
    Route::get('/admin/frequence', 'adminController@frequence')->name('frequence-task');
    Route::post('/admin/savefrequence', 'adminController@saveFrequence');
    Route::get('/admin/updatefrequence', 'adminController@updateFrequence');
    Route::get('/admin/deleteFrequence/{id}', 'adminController@deleteFrequence')->name('delete-frequence');

    //Admin icon
    Route::get('/admin/icon', 'adminController@icon')->name('icon-task');
    Route::post('/admin/saveicon', 'adminController@saveIcon');
    Route::get('/admin/updateicon', 'adminController@updateIcon');
    Route::get('/admin/deleteIcon/{id}', 'adminController@deleteIcon')->name('delete-icon');

    //Admin icon
    Route::get('/admin/alert', 'adminController@alert')->name('alert-task');
    Route::post('/admin/savealert', 'adminController@saveAlert');
    Route::get('/admin/updatealert', 'adminController@updateAlert');
    Route::get('/admin/deleteAlert/{id}', 'adminController@deleteAlert')->name('delete-alert');
});
