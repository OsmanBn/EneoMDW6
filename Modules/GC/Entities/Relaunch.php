<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class Relaunch extends Model
{
    protected $fillable = ['comment','id_user','id_relaunch'];
    protected $table = "relaunches";

    public function copie(){
        return $this->belongsToMany('App\User','relaunch_copie_g_cs','id_relaunch','id_copie','id','id');
    }

    public function gc(){
        return $this->belongsToMany('App\User','relaunch_g_cs','id_relaunch','id_gc','id','id');
    }
}
