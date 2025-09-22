<?php

namespace Modules\GC\Entities;

use App\Module;
use Illuminate\Database\Eloquent\Model;

class Kam extends Model
{
    protected $fillable = ['name'];

    public function client(){
        return $this->belongsToMany('Modules\GC\Entities\ClientGC','kam_clients',
            'id_kam','id_client')->orderBy('name','ASC');
    }

    public function gc(){
        return $this->hasMany('Modules\GC\Entities\GC','id_kam')->Where('resolve','TERMINE');
    }

    //On ressort tous les personnes ayant l'habilitation de ce KAM
    public function responsable(){
        return $this->belongsToMany('App\User','extra_users',
            'param','id_user','name')
            ->Where('id_module',Module::Where('name','gc')->first()->id);
    }
}
