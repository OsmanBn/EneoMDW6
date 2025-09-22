<?php

namespace Modules\Dispatching\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Freak\Entities\Agence;

class Caisse extends Model
{
    protected $table = "caisses";
    protected $fillable = [];

    public function getRegionNameAttribute (){
        return Agence::Where('cod_unicom',$this->cod_unicom)->first()->nom_region;
    }
    public function getDexNameAttribute (){
        return Agence::Where('cod_unicom',$this->cod_unicom)->first()->nom_dex;
    }

    public function region(){
        return $this->belongsTo('App\Region','regionName','name');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','dexName','name');
    }

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','cod_unicom','cod_unicom');
    }
}
