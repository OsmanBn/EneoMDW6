<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = "roles";
    protected $fillable = ['name','id_module'];

    public function module(){
        return $this->belongsTo('App\Module','id_module');
    }

    public function user(){
        return $this->hasMany('RoleUser','id_role');
    }
    //les utilisateurs appartenant au même rôle
    public function same(){
        return $this->belongsToMany('App\User','role_users',
            'id_role','id_user')->where('create',true)->orderBy('name','ASC');
    }
}
