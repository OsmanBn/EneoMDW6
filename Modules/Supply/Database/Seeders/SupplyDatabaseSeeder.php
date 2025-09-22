<?php

namespace Modules\Supply\Database\Seeders;

use App\Module;
use App\Role;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class SupplyDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $modules = ['supply'];
        $roles_supply = ['nation-supply','region-supply','dex-supply','initiator-supply',
            'dispach-supply','buyer-supply','leader-supply','controller-supply','read-supply'];
        $permissions_initiator = ['create-supply','modify-supply','reply-supply'];
        $permissions_dispach = ['assign-supply','remove-supply','relaunch-supply'];
        $permissions_buyer = ['complete-supply','request-supply','close-supply'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module) {
            \Spatie\Permission\Models\Permission::create(['name' => $module]);
            $rubrique = Module::create(['name' => $module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name' => $module, 'id_module' => $rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        }
        //Tous ceux qui ont un rôle de supply ont la permission du gc
        $result['admin'] = null;
        foreach ($roles_supply as $role) {
            $result[$role] = \Spatie\Permission\Models\Role::create(['name' => $role,
                'id_module' => Module::Where('name', 'supply')->first()->id]);
            $result[$role]->givePermissionTo('supply');
        }
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        $all_permissions = array_merge($permissions_initiator,$permissions_dispach,$permissions_buyer);
        foreach ($all_permissions as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }
        $result['initiator-supply']->givePermissionTo($permissions_initiator);
        $result['dispach-supply']->givePermissionTo($permissions_dispach);
        $result['buyer-supply']->givePermissionTo($permissions_buyer);
        $result['leader-supply']->givePermissionTo($permissions_dispach);
        $result['leader-supply']->givePermissionTo($permissions_buyer);
        $result['controller-supply']->givePermissionTo($permissions_initiator);
        $result['controller-supply']->givePermissionTo($permissions_dispach);
        $result['controller-supply']->givePermissionTo($permissions_buyer);
//        $result['admin']->givePermissionTo($all_permissions);

        //On créé les rôles existants et on les assignes par défaut dans la base de données à l'administrateur
        $roles = ['supply','initiator-supply','dispach-supply','leader-supply','read-supply'];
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
