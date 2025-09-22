<?php

namespace Modules\Program\Entities;

use Illuminate\Database\Eloquent\Model;

class Objectif extends Model
{
    protected $fillable = ['id_region','id_dex','date','p1_projet','p1_illegaux','p2_transfo','visibility',
        'p2_illegaux','p4_normal','p4_cpt_com','p4_pas_bt_mt','p5_normal','p5_ep','comment','id_create','id_update'];


    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex()
    {
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function user(){
        return $this->belongsTo('App\User','id_update');
    }
}
