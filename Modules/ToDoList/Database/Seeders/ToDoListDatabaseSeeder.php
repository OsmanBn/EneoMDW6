<?php

namespace Modules\ToDoList\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\ToDoList\Entities\Element;
use Modules\ToDoList\Entities\Task;
use Spatie\Permission\Models\Role;

class ToDoListDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        /*$modules = ['task'];
        $roles_task = ['nation-task','region-task','dex-task','agence-task','alone-task','team-task','admin-task'];
        $permissions_simple = ['list-task','create-task','reuse-task','history-task'];
        $permissions_team = ['spread-task','personal-task'];
        $permissions_admin = ['create-team-task','select-group-task','all-task'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module) {
            \Spatie\Permission\Models\Permission::create(['name' => $module]);
            $rubrique = Module::create(['name' => $module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name' => $module, 'id_module' => $rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        }
        //Tous ceux qui ont un rôle du Grand Compte ont la permission du gc
        foreach ($roles_task as $role) {
            $result[$role] = \Spatie\Permission\Models\Role::create(['name' => $role,
                'id_module' => Module::Where('name', 'task')->first()->id]);
            $result[$role]->givePermissionTo('task');
        }
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_simple as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }
        foreach ($permissions_team as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }
        foreach ($permissions_admin as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }
        $result['admin']->givePermissionTo($permissions_admin);
        $result['admin']->givePermissionTo($permissions_team);
        $result['admin']->givePermissionTo($permissions_simple);
        $result['alone-task']->givePermissionTo($permissions_simple);
        $result['team-task']->givePermissionTo($permissions_simple);
        $result['team-task']->givePermissionTo($permissions_team);
        $result['admin-task']->givePermissionTo($permissions_simple);
        $result['admin-task']->givePermissionTo($permissions_team);
        $result['admin-task']->givePermissionTo($permissions_admin);

        //On créé les rôles existants
        $roles = ['task','alone-task','team-task','admin-task'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            RoleUser::create(['id_user'=>$admin->id,'id_role'=>Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }*/

        $tasks = Task::all()->load('processus','frequence','alerte.dates');
        $user = User::Where('matricule','admin')->first();
        foreach ($tasks as $task){
            for ($i=0;$i<$task->count;$i++)
                Element::create([
                    'id_task' => $task->id,
                    'id_user' => $user->id,
                    'id_date' => $task->alerte->dates->id,
                    'date' =>$task->alerte->dates->date_in,
                    'deadline' =>$task->deadline,
                    'comment' => null,
            ]);
        }
    }
}
