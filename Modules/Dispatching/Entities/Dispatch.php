<?php

namespace Modules\Dispatching\Entities;

use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    protected $fillable = ['id_region','id_dex','id_agence','id_dispatch','type','name','date','time',
        'comment','created_by','updated_by','visibility'];


    public function getRemindAttribute(){
        $date = new \DateTime($this->created_at);
        return $date->diff(now()->addHour(1))->format('%r%a');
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

    public function getRelationAttribute(){
        if($this->type == 'cashier') return 'Modules\Dispatching\Entities\CashierDispatch';
        else return 'Modules\Dispatching\Entities\TeamDispatch';
    }

    public function dispatch(){
        return $this->morphTo(null,'relation','id_dispatch');
    }

    public function user(){
        return $this->belongsTo('App\User','created_by');
    }

    public function misajour(){
        return $this->belongsTo('App\User','updated_by');
    }
}
