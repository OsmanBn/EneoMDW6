<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $table = "modules";
    protected $fillable = ['name'];

    public function role(){
        return $this->hasMany('App\Role','id_module');
    }

}
