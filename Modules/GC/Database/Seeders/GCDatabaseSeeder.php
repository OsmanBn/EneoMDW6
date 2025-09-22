<?php

namespace Modules\GC\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class GCDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $modules = ['gc'];
        $roles_gc = ['nation-gc','region-gc','dex-gc','agence-gc','tech-gc','manager-gc','kam-gc'];
        $permissions_gc = ['assign-gc','team-gc'];
        $permissions_kam = ['task-gc'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            \Spatie\Permission\Models\Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle du Grand Compte ont la permission du gc
        foreach ($roles_gc as $role):
            $result[$role]=\Spatie\Permission\Models\Role::create(['name'=>$role,
                'id_module'=>Module::Where('name','gc')->first()->id]);
            $result[$role]->givePermissionTo('gc');
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_gc as $permission):
            \Spatie\Permission\Models\Permission::create(['name'=>$permission]);
        endforeach;
        foreach ($permissions_kam as $permission):
            \Spatie\Permission\Models\Permission::create(['name'=>$permission]);
        endforeach;
        $result['admin']->givePermissionTo($permissions_gc);
        $result['manager-gc']->givePermissionTo($permissions_gc);
        $result['kam-gc']->givePermissionTo($permissions_kam);

        //On créé les rôles existants
        $roles = ['gc','tech-gc','manager-gc','kam-gc'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            RoleUser::create(['id_user'=>$admin->id,'id_role'=>Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }
    }
}
