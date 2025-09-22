<?php

namespace Modules\Freak\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Region;
use App\Dex;
use Modules\Dispatching\Entities\Caisse;
use Modules\Dispatching\Entities\CashierDispatch;
use Modules\Dispatching\Entities\Dispatch;

class Agence extends Model
{
    protected $fillable = [];
    protected $hidden = ["created_at","updated_at"];

    public function region(){
        return $this->belongsTo(Region::class,'nom_region','name');
    }

    public function dex(){
        return $this->belongsTo(Dex::class,'nom_dex','name');
    }

    public function cashier(){
        return $this->hasMany(CashierDispatch::class,'id_region');
    }

    public function caisse(){
        return $this->hasMany(Caisse::class,'cod_unicom','cod_unicom')->Where('caisses.name','NOT LIKE','%ALONE%');
    }

    public function dispatch(){
        return $this->hasMany(Dispatch::class,'id_agence');
    }

}
