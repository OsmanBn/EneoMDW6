<?php

namespace Modules\Feeder\Database\Seeders;

use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class FeederDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $suffix = 'feeder';
        $modules = ['feeder'];
        $roles_feeder = ['admin-'.$suffix,'write-'.$suffix,'read-'.$suffix,'nation-'.$suffix,'region-'.$suffix];
        $permissions_feeder_write= ['create-'.$suffix,'delete-'.$suffix,'edit-'.$suffix,'my-'.$suffix];
        $permissions_feeder_admin= ['admin-'.$suffix];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            Permission::create(['name'=>$module]);
            $rubrique = Module::create(['name'=>$module]);
            $rubriques[$module] = Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle du Feeder ont la permission du feeder
        foreach ($roles_feeder as $role):
            $result[$role]=Role::create(['name'=>$role,
                'id_module'=>Module::Where('name',$suffix)->first()->id]);
            $result[$role]->givePermissionTo($suffix);
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_feeder_write as $permission) Permission::create(['name' => $permission]);
        foreach ($permissions_feeder_admin as $permission) Permission::create(['name' => $permission]);
        //admin assingation role
        $result['admin']->givePermissionTo($permissions_feeder_write);
        $result['admin']->givePermissionTo($permissions_feeder_admin);
        //Others assignation role
        $result['write-'.$suffix]->givePermissionTo($permissions_feeder_write);
        //Le role admin du module
        $result['admin-'.$suffix]->givePermissionTo($permissions_feeder_write);
        $result['admin-'.$suffix]->givePermissionTo($permissions_feeder_admin);

        //On créé les rôles existants
        $roles = [$suffix,'read-'.$suffix,'write-'.$suffix,'admin-'.$suffix];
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
