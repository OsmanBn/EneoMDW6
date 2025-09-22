<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HRoleUser extends Model
{
    protected $table="hrole_users";
    protected $fillable = ['id_user','id_role'];

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

    public function role(){
        return $this->belongsTo('App\Role','id_role');
    }
}
