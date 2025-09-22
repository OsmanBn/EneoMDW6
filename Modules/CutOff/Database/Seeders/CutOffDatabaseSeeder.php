<?php

namespace Modules\CutOff\Database\Seeders;

use App\Module;
use App\Role;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class CutOffDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $modules = ['cut'];
        $roles_cut = ['nation-cut','region-cut','dex-cut','agence-cut','dispatch-cut','particular-cut','simple-cut'];
        $permissions_agence_cut = ['assign-cut'];
        $permissions_other_cut = ['upload-cut'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            \Spatie\Permission\Models\Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle du Grand Compte ont la permission du gc
        foreach ($roles_cut as $role):
            $result[$role]=\Spatie\Permission\Models\Role::create(['name'=>$role,
                'id_module'=>Module::Where('name','cut')->first()->id]);
            $result[$role]->givePermissionTo('cut');
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_agence_cut as $permission):
            \Spatie\Permission\Models\Permission::create(['name'=>$permission]);
        endforeach;
        foreach ($permissions_other_cut as $permission):
            \Spatie\Permission\Models\Permission::create(['name'=>$permission]);
        endforeach;
        /*$result['admin']->givePermissionTo($permissions_other_cut);
        $result['admin']->givePermissionTo($permissions_agence_cut);
        $result['particular-cut']->givePermissionTo($permissions_other_cut);
        $result['particular-cut']->givePermissionTo($permissions_agence_cut);
        $result['dispatch-cut']->givePermissionTo($permissions_agence_cut);*/

        //On créé les rôles existants
        $roles = ['cut','dispatch-cut','particular-cut','simple-cut'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            RoleUser::create(['id_user'=>$admin->id,'id_role'=>Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }
    }
}
