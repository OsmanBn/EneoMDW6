<?php

namespace Modules\Dispatching\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DispatchingDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        $modules = ['dispatch'];
        $roles_dispatch = ['chief-dispatch','schedule-dispatch','admin-dispatch','staff-dispatch','read-dispatch',
                            'nation-dispatch','region-dispatch','dex-dispatch','agence-dispatch'];
        $permissions_dispatch_chief= ['create-dispatch','delete-dispatch','edit-dispatch','team-dispatch'];
        $permissions_dispatch_supervisor= ['planing-dispatch','relaunch-dispatch'];
        $permissions_dispatch_staff = ['notify-dispatch'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle du dispatching ont la permission du dispatching
        foreach ($roles_dispatch as $role):
            $result[$role]=Role::create(['name'=>$role,
                'id_module'=>Module::Where('name','dispatch')->first()->id]);
            $result[$role]->givePermissionTo('dispatch');
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_dispatch_chief as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_dispatch_staff as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_dispatch_supervisor as $permission)  Permission::create(['name' => $permission]);
        //admin assingation role
        $result['admin']->givePermissionTo($permissions_dispatch_chief);
        $result['admin']->givePermissionTo($permissions_dispatch_staff);
        $result['admin']->givePermissionTo($permissions_dispatch_supervisor);
        //Others assignation role
        $result['chief-dispatch']->givePermissionTo($permissions_dispatch_chief);
        $result['schedule-dispatch']->givePermissionTo($permissions_dispatch_supervisor);
        $result['staff-dispatch']->givePermissionTo($permissions_dispatch_staff);
        //Le role admin du module
        $result['admin-dispatch']->givePermissionTo($permissions_dispatch_chief);
        $result['admin-dispatch']->givePermissionTo($permissions_dispatch_supervisor);
        $result['admin-dispatch']->givePermissionTo($permissions_dispatch_staff);

        //On créé les rôles existants
        $roles = ['dispatch','chief-dispatch','schedule-dispatch','admin-dispatch','staff-dispatch','read-dispatch'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            RoleUser::create(['id_user'=>$admin->id,'id_role'=>\App\Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }
        // $this->call("OthersTableSeeder");
    }
}
