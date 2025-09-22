<?php

namespace Modules\Dispatching\Entities;

use Illuminate\Database\Eloquent\Model;

class CashierDispatch extends Model
{
    protected $fillable = ['id_region','id_dex','id_agence','id_caisse','id_cashier'];


    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','id_agence');
    }

    public function caisse(){
        return $this->belongsTo('Modules\Dispatching\Entities\Caisse','id_caisse');
    }

    public function cashier(){
        return $this->belongsTo('Modules\Dispatching\Entities\StaffAgencyDispatch','id_cashier');
    }

    public function dispatch(){
        return $this->hasOne(Dispatch::class,'id_dispatch')
            ->where('type','cashier');
    }

}
