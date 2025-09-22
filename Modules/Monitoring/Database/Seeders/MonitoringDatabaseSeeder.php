<?php

namespace Modules\Monitoring\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class MonitoringDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $modules = ['monitoring'];
        $roles_monitoring = ['read-monitoring','write-monitoring','nation-monitoring','region-monitoring','dex-monitoring','agence-monitoring'];
        $permissions_monitoring = ['read-monitoring'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            \Spatie\Permission\Models\Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle de l'incident ont la permission de l'incident
        foreach ($roles_monitoring as $role):
            $result[$role]=\Spatie\Permission\Models\Role::create(['name'=>$role,
                'id_module'=>Module::Where('name','monitoring')->first()->id]);
            $result[$role]->givePermissionTo('monitoring');
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_monitoring as $permission):
            \Spatie\Permission\Models\Permission::create(['name'=>$permission]);
        endforeach;
        $result['admin']->givePermissionTo($permissions_monitoring);
        $result['write-monitoring']->givePermissionTo($permissions_monitoring);

        //On créé les rôles existants
        $roles = ['monitoring','write-monitoring','read-monitoring'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            RoleUser::create(['id_user'=>$admin->id,'id_role'=>Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }
    }
}
