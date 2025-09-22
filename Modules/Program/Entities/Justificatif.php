<?php

namespace Modules\Program\Entities;

use App\Module;
use Illuminate\Database\Eloquent\Model;

class Justificatif extends Model
{
    protected $table = "program_justificatifs";
    protected $fillable = ['id_region','id_dex','id_program','id_budget','id_user','nis_rad','meter','agence','x','y','name',
                            'f_abonnement','type_compteur','date','date_inst','visibility','updated_by','comment'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex()
    {
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function program(){
        return $this->belongsTo('Modules\Program\Entities\Program','id_program')
            ->where('statut',true);
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

    public function budget(){
        return $this->belongsTo('Modules\Program\Entities\Budget','id_budget');
    }

    public function media(){
        return $this->hasMany('App\Media','id_incident')
            ->Where('id_module',Module::Where('name','program')->first()->id);
    }

    public function sumcon(){
        return $this->belongsTo('Modules\Freak\Entities\Sumcon','nis_rad','nis_rad');
    }
}
