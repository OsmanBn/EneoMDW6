<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Modules\Authorization\Entities\Electrician;
use Modules\Authorization\Entities\Exploitation;
use Modules\Authorization\Entities\Session;
use Modules\Dispatching\Entities\CashierDispatch;
use Modules\Feeder\Entities\Leader;
use Modules\Freak\Entities\Agence;
use Modules\Freak\Entities\Equipe;
use Modules\Renseignements\Entities\RegionAdmin;

class Region extends Model
{
    protected $table = "regions";
    protected $hidden = ["created_at","updated_at"];
    protected $fillable = ['name'];

    public function base(){
        return $this->hasMany(Base::class,'id_region')
            ->WhereIn('id',Base::select(\DB::raw('MIN(id) as id'))->groupBy('name','id_region','id_dex')->orderBy('name','ASC')->get()->toArray());
    }

    public function dex(){
        return $this->hasMany(Dex::class,'id_region');
    }

    public function depart(){
        return $this->hasMany(Depart::class,'id_region');
    }

    public function agence(){
        return $this->hasMany(Agence::class,'nom_region','name')->Where('visibility',true);
    }

    public function incident(){
        return $this->hasMany(Incident::class,'id_region');
    }

    public function equipe(){
        return $this->hasMany(Equipe::class,'id_region');
    }

    public function cashier(){
        return $this->hasMany(CashierDispatch::class,'id_region');
    }

    public function region_admin(){
        return $this->belongsToMany(RegionAdmin::class,'region_cross',
            'id_region','id_region_admin');
    }

    public function leaders(){
        return $this->hasMany(Leader::class,'region','name')
            ->Where('visibility',true)->orderBy('name','ASC');
    }

    public function exploitation(){
        return $this->hasMany(Exploitation::class,'id_region');
    }

    public function session(){
        return $this->hasMany(Session::class, 'id_region')->Where('visibility',true)
            ->Where('end_at','>=',now()->addHour(1));
    }

    public function electrician(){
        return $this->hasMany(Electrician::class, 'id_region')->Where('visibility',true);
    }

    /*public function caisse(){
        return $this->hasManyThrough(
            Caisse::class, //L'entité à cible
            Agence::class, //L'entité pont
            'nom_region', //Clé étrangère de l'entité actuelle dans l'entité pont
            'cod_unicom', //Clé étrangère de l'entité pont dans l'entité cible
            'name', //Clé primaire de l'entité actuelle
            'cod_unicom' //Clé primaire de l'entité pont
        )->Where('caisses.name','NOT LIKE','%ALONE%');
    }*/
}
