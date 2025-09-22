<?php

namespace Modules\Dispatching\Entities;

use Illuminate\Database\Eloquent\Model;

class StaffRelaunch extends Model
{
    protected $table = "staff_relaunche_dispatches";
    protected $fillable = ['id_region','id_dex','id_agence','email','name','created_by','updated_by','editable','visibility'];


    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','id_agence');
    }
}
