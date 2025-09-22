<?php

namespace Modules\Program\Entities;

use Illuminate\Database\Eloquent\Model;

class OneAndTwo extends Model
{
    protected $fillable = ['id_region','id_dex','id_action','id_user','cod_program','id_statut','name',
        'date','transfo','km_mt','km_bt','date_livraison','comment','id_resolve','resolve'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex()
    {
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function action(){
        return $this->belongsTo('Modules\Program\Entities\ActionProgram','id_action');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

    public function program(){
        return $this->belongsTo('Modules\Program\Entities\Program','cod_program')
            ->where('statut',true);
    }

    public function statut(){
        return $this->belongsTo('Modules\Program\Entities\StatutProgram','id_statut');
    }
}
