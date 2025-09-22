<?php

namespace Modules\CutOff\Entities;

use Illuminate\Database\Eloquent\Model;

class OSCut extends Model
{
    protected $fillable = [];


    public function contrat(){
        return $this->belongsTo('Modules\Freak\Entities\Sumcon','nis_rad','nis_rad');
    }


    public function compteur(){
        return $this->belongsTo('Modules\Freak\Entities\Compteur','num_sum','num_sum');
    }


    public function client(){
        return $this->belongsTo('Modules\Freak\Entities\Client','cod_cli','cod_cli');
    }


    public function gps(){
        return $this->belongsTo('Modules\Freak\Entities\Premise','nif','NIF');
    }

}
