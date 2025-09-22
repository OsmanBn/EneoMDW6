<?php

namespace Modules\Customer\Entities;

use Illuminate\Database\Eloquent\Model;

class CustomerInfo extends Model
{
    protected $fillable = ['id_region','id_dex','id_agence','id_type','id_user','name','nis_rad'];

    public function type(){
        return $this->belongsTo('Modules\Customer\Entities\CustomerInfoType','id_type');
    }

    public function sumcon(){
        return $this->belongsTo('Modules\Freak\Entities\Sumcon','nis_rad','nis_rad');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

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
