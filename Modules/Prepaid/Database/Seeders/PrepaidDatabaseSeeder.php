<?php

namespace Modules\Prepaid\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class PrepaidDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $modules = ['prepaid'];
        $roles_prepaid = ['nation-prepaid'];
        $permissions_prepaid = ['read-prepaid'];

        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            \Spatie\Permission\Models\Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle de l'incident ont la permission de l'incident
        foreach ($roles_prepaid as $role):
            $result[$role]=\Spatie\Permission\Models\Role::create(['name'=>$role,'id_module'=>Module::Where('name','prepaid')->first()->id]);
            $result[$role]->givePermissionTo('prepaid');
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_prepaid as $permission):
            \Spatie\Permission\Models\Permission::create(['name'=>$permission]);
        endforeach;
        //On donne toutes les personnes au role "admin"
        $result['admin']->givePermissionTo($permissions_prepaid);

        //On créé les rôles existants
        $roles = ['prepaid','nation-prepaid'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            RoleUser::create(['id_user'=>$admin->id,'id_role'=>Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }
        // $this->call("OthersTableSeeder");
    }
}
