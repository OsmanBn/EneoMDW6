<?php

namespace Modules\Dispatching\Entities;

use Illuminate\Database\Eloquent\Model;

class StaffAgencyDispatch extends Model
{
    protected $table = "staff_agency_dispatches";
    protected $fillable = ['id_region','id_dex','id_agence','id_function','name','visibility'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','id_agence');
    }

    public function function(){
        return $this->belongsTo('Modules\Dispatching\Entities\FunctionAgencyDispatch','id_function');
    }
}
