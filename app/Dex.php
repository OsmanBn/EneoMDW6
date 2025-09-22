<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Modules\Authorization\Entities\Electrician;
use Modules\Authorization\Entities\Exploitation;
use Modules\Dispatching\Entities\Caisse;
use Modules\Dispatching\Entities\CashierDispatch;
use Modules\Freak\Entities\Agence;

class Dex extends Model
{
    protected $table = "dexes";
    protected $hidden = ["created_at","updated_at"];
    protected $fillable = ['name','id_region'];

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function base(){
        return $this->hasMany('App\Base','id_dex')
            ->WhereIn('id',Base::select(\DB::raw('MIN(id) as id'))->groupBy('name','id_region','id_dex')->orderBy('name','ASC')->get()->toArray());
    }

    public function agence(){
        return $this->hasMany(Agence::class,'nom_dex','name')->Where('visibility',true);
    }

    public function depart(){
        return $this->hasMany('App\Depart','id_dex');
    }

    public function incident(){
        return $this->hasMany('App\Incident','id_dex');
    }

    public function equipe(){
        return $this->hasMany('Modules\Freak\Entities\Equipe','id_dex');
    }

    public function cashier(){
        return $this->hasMany(CashierDispatch::class,'id_dex');
    }

    public function electrician(){
        return $this->hasMany(Electrician::class, 'id_dex')->Where('visibility',true);
    }

    public function caisse(){
        return $this->hasManyThrough(
            Caisse::class, //L'entité à cible
            Agence::class, //L'entité pont
            'nom_dex', //Clé étrangère de l'entité actuelle dans l'entité pont
            'cod_unicom', //Clé étrangère de l'entité pont dans l'entité cible
            'name', //Clé primaire de l'entité actuelle
            'cod_unicom' //Clé primaire de l'entité pont
        )->Where('caisses.name','NOT LIKE','%ALONE%');
    }



    public function exploitation(){
        return $this->hasMany(Exploitation::class,'id_dex');
    }
}
