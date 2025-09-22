<?php

namespace Modules\CutOff\Entities;

use Illuminate\Database\Eloquent\Model;

class Cut extends Model
{
    protected $fillable = ['id_assigner','id_team'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','id_agence');
    }

    public function assigner(){
        return $this->belongsTo('App\User','id_assigner');
    }

    public function team(){
        return $this->belongsTo('Modules\CutOff\Entities\TeamCut','id_team');
    }

    public function cut(){
        return $this->belongsTo('Modules\CutOff\Entities\OSCut','id_cut');
    }

}
