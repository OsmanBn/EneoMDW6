<?php

namespace Modules\Program\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class ProgramDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $modules = ['program'];
        $roles_program = ['read-program','write-program','nation-program','region-program','dex-program'];
        $permissions_program = ['write-program'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            \Spatie\Permission\Models\Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle de l'incident ont la permission de l'incident
        foreach ($roles_program as $role):
            $result[$role]=\Spatie\Permission\Models\Role::create(['name'=>$role,
                'id_module'=>Module::Where('name','program')->first()->id]);
            $result[$role]->givePermissionTo('program');
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_program as $permission):
            \Spatie\Permission\Models\Permission::create(['name'=>$permission]);
        endforeach;
        $result['admin']->givePermissionTo($permissions_program);
        $result['write-program']->givePermissionTo($permissions_program);

        //On créé les rôles existants
        $roles = ['program','write-program','read-program'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            RoleUser::create(['id_user'=>$admin->id,'id_role'=>Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }
    }
}
