<?php

namespace Modules\CutOff\Entities;

use App\Dex;
use App\Region;
use Illuminate\Database\Eloquent\Model;
use Modules\Freak\Entities\Agence;

class TeamCut extends Model
{
    protected $fillable = ['id_company','id_region','id_dex','id_agence','name','code'];
    protected $appends = ['zone'];

    public function company(){
        return $this->belongsTo('Modules\CutOff\Entities\CompanyCut','id_company');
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

    public function getZoneAttribute(){
        if($this->id_region == 0 ) return 'CAMEROUN';
        else if($this->id_dex == 0 ) return Region::find($this->id_region)->name;
        else if($this->id_agence == 0 ) return Dex::find($this->id_dex)->name;
        else return Agence::find($this->id_agence)->name;
    }
}
