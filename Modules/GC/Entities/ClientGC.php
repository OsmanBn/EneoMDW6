<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class ClientGC extends Model
{
    protected $fillable = ['name'];

    public function kam(){
//    	return $this->hasMany('Modules\GC\Entities\KamClient','id_client')->with('Kam');
    	return $this->belongsToMany('Modules\GC\Entities\Kam','kam_clients',
            'id_client','id_kam');
    }
}