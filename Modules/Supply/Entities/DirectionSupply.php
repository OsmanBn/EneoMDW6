<?php

namespace Modules\Supply\Entities;

use App\Module;
use App\Role;
use Illuminate\Database\Eloquent\Model;

class DirectionSupply extends Model
{
    protected $fillable = ['name','id_parent','visibility'];

    public function children(){
        return $this->hasMany('Modules\Supply\Entities\DirectionSupply','id_parent');
    }

    public function parent(){
        return $this->belongsTo('Modules\Supply\Entities\DirectionSupply','id_parent');
    }

    public function supplies(){
        return $this->hasMany('Modules\Supply\Entities\Supply','id_direction');
    }

    //On ressort tous les personnes ayant l'habilitation de la direction
    public function responsable(){
        //On recupère uniquement les utilisateurs qui sont des acheteurs
        $users = Role::Where('name','initiator-supply')->first()->load('same')->same;
        $id_users = [];
        foreach ($users as $user)$id_users[] = $user->id;
        return $this->belongsToMany('App\User','extra_users',
            'param','id_user')
            ->WhereIn('id_user',$id_users)
            ->Where('id_module',Module::Where('name','supply')->first()->id);
    }
}
