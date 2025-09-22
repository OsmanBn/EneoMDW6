<?php

namespace Modules\Freak\Database\Seeders;

use App\Dex;
use App\Module;
use App\RoleUser;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Freak\Entities\Action;
use Modules\Freak\Entities\Anomalie;
use Modules\Freak\Entities\Fil;
use Modules\Freak\Entities\Freak;
use Modules\Freak\Entities\Type;
use Modules\Freak\Entities\TypeCms;
use Modules\Freak\Entities\StatutFreak;
use Spatie\Permission\Models\Role;

class FreakDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $modules = ['freak'];
        $roles_freak = ['information-freak','facturation-freak','read-freak','nation-freak','region-freak','dex-freak','agence-freak'];
        $permissions_freak_information= ['create-freak','delete-freak'];
        $permissions_freak_facturation= ['edit-freak','close-freak'];
        //On crée les modules et les roles portant ces modules
        foreach ($modules as $module):
            \Spatie\Permission\Models\Permission::create(['name'=>$module]);
            $rubrique = \App\Module::create(['name'=>$module]);
            $rubriques[$module] = \Spatie\Permission\Models\Role::create(['name'=>$module,'id_module'=>$rubrique->id]);
            $rubriques[$module]->givePermissionTo($module);
        endforeach;
        //Tous ceux qui ont un rôle de l'incident ont la permission de l'incident
        foreach ($roles_freak as $role):
            $result[$role]=\Spatie\Permission\Models\Role::create(['name'=>$role,
                'id_module'=>Module::Where('name','freak')->first()->id]);
            $result[$role]->givePermissionTo('freak');
        endforeach;
        //On Cherche l'admin
        $result['admin'] = Role::Where('name','admin')->first();
        //Les permissions
        foreach ($permissions_freak_information as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }
        foreach ($permissions_freak_facturation as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }
            $result['admin']->givePermissionTo($permissions_freak_information);
            $result['admin']->givePermissionTo($permissions_freak_facturation);
            $result['information-freak']->givePermissionTo($permissions_freak_information);
            $result['facturation-freak']->givePermissionTo($permissions_freak_facturation);

        //On créé les rôles existants
        $roles = ['freak','information-freak','facturation-freak'];
        $admin = User::where('matricule','admin')->first();
        foreach ($roles as $role){
            \App\RoleUser::create(['id_user'=>$admin->id,'id_role'=>\App\Role::Where('name',$role)->first()->id]);
        }
        foreach ($admin->load('role')->role as $bloc){
            $admin->assignRole($bloc->role->name);
        }
    }
}
