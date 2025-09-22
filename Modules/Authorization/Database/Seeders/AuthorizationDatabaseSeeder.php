<?php

namespace Modules\Authorization\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AuthorizationDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $suffix = 'authorization';
        $modules = ['authorization'];
        $roles_auth = ['admin-'.$suffix,'write-'.$suffix,'config-'.$suffix,'elect-'.$suffix,'manager-'.$suffix,
                        'read-'.$suffix,'nation-'.$suffix,'region-'.$suffix,'dex-'.$suffix];
        $permissions_auth_nation= ['nation-'.$suffix];
        $permissions_auth_write= ['create-'.$suffix,'delete-'.$suffix,'edit-'.$suffix,'associate-'.$suffix];
        $permissions_auth_config= ['config-'.$suffix,'add-'.$suffix];
        $permissions_auth_elect= ['elect-'.$suffix];
        $permissions_auth_manager= ['manager-'.$suffix];
        $permissions_auth_admin= ['admin-'.$suffix];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle de Authorization ont la permission de Authorization
        foreach ($roles_auth as $role):
            $result[$role]=Role::create(['name'=>$role,'id_module'=>Module::Where('name',$suffix)->first()->id]);
            $result[$role]->givePermissionTo($suffix);
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_auth_elect as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_auth_manager as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_auth_nation as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_auth_write as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_auth_config as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_auth_admin as $permission) Permission::create(['name' => $permission]);
        //admin assingation role
        $result['admin']->givePermissionTo($permissions_auth_nation);
        $result['admin']->givePermissionTo($permissions_auth_write);
        $result['admin']->givePermissionTo($permissions_auth_config);
        $result['admin']->givePermissionTo($permissions_auth_admin);
        //Others assignation role
        $result['nation-'.$suffix]->givePermissionTo($permissions_auth_nation);
        //Others assignation role
        $result['write-'.$suffix]->givePermissionTo($permissions_auth_write);
        //Others assignation role
        $result['elect-'.$suffix]->givePermissionTo($permissions_auth_elect);
        //Others assignation role
        $result['manager-'.$suffix]->givePermissionTo($permissions_auth_manager);
        //Others assignation role
        $result['config-'.$suffix]->givePermissionTo($permissions_auth_write);
        $result['config-'.$suffix]->givePermissionTo($permissions_auth_config);
        //Le role admin du module
        $result['admin-'.$suffix]->givePermissionTo($permissions_auth_write);
        $result['admin-'.$suffix]->givePermissionTo($permissions_auth_config);
        $result['admin-'.$suffix]->givePermissionTo($permissions_auth_admin);

        //On créé les rôles existants
        $roles = [$suffix,'read-'.$suffix,'write-'.$suffix,'config-'.$suffix,'admin-'.$suffix,'nation-'.$suffix];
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
