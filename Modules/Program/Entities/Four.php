<?php

namespace Modules\Program\Entities;

use Illuminate\Database\Eloquent\Model;

class Four extends Model
{
    protected $fillable = ['id_user','id_dex','id_region','id_program','service_no','mt', 'id_budget','created_at','updated_at'];


    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex()
    {
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

    public function program(){
        return $this->belongsTo('Modules\Program\Entities\Program','id_program')
            ->where('statut',true);
    }

    public function budget(){
        return $this->belongsTo('Modules\Program\Entities\Budget','id_budget');
    }
}
