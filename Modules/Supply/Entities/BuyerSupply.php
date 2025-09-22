<?php

namespace Modules\Supply\Entities;

use App\Module;
use App\Role;
use Illuminate\Database\Eloquent\Model;

class BuyerSupply extends Model
{
    protected $fillable = ['name','visibility'];

    public function supplies(){
        return $this->hasMany('Modules\Supply\Entities\Supply','id_buyer')->where('visibility',true);
    }

    //On ressort tous les personnes ayant l'habilitation de buyer
    public function responsable(){
        //On recupère uniquement les utilisateurs qui sont des acheteurs
        $roles = Role::Where('name','buyer-supply')->orWhere('name','leader-supply')->get()->load('same');
        $id_users = [];
        foreach ($roles as $role) foreach ($role->same as $user)$id_users[] = $user->id;
        return $this->belongsToMany('App\User','extra_users',
            'param','id_user')
            ->WhereIn('id_user',$id_users)
            ->Where('id_module',Module::Where('name','supply')->first()->id);
    }
}
