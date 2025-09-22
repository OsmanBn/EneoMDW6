<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Feuille extends Model
{
    protected $table = "feuilles";
    protected $fillable = ['name','id_parent','id_region'];

    public function besoin(){
        return $this->hasMany('Modules\RH\Entities\Besoin','id_feuille');
    }

    public function fonction(){
        return $this->hasMany('Modules\RH\Entities\Fonction','id_feuille');
    }

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function parent(){
        return $this->belongsTo('Modules\RH\Entities\Feuille','id_parent')->where('id_parent','!=',0);
    }

    public function children(){
        return $this->hasMany('Modules\RH\Entities\Feuille','id_parent');
    }
}
