<?php

namespace Modules\Freak\Entities;

use App\Dex;
use App\Module;
use App\Region;
use Illuminate\Database\Eloquent\Model;
use Modules\Freak\Entities\Agence;

class Freak extends Model
{
    protected $fillable = ['id_region','id_dex','service_no','date','id_equipe','gps_cms','compteur','id_type_cms','id_fil',
        'puissance_cms','puissance','intensite','index','name_cms','name','phone','type','fraude','anomalie','x','y','foyer',
        'gps','premise_cms','id_type','id_anomalie','extension','id_action','id_user','facture','reglement','id_entreprise',
        'normal','comment','visibility','id_statut_freak','id_activity','paiment','agence','compteur_cms','bill_no','conso_cms',
        'date_facture','date_paiement','id_dex_normal','id_region_client'];

    public function region(){
        return $this->belongsTo(Region::class,'id_region_client');
    }

    public function dex(){
        return $this->belongsTo(Dex::class,'id_dex');
    }

    public function unicom(){
        return $this->belongsTo(Agence::class,'agence','name','agence');
    }

    public function dex_normal(){
        return $this->belongsTo('App\Dex','id_dex_normal');
    }

    public function activity(){
        return $this->belongsTo('Modules\Freak\Entities\Activity','id_activity');
    }

    public function action(){
        return $this->belongsTo('Modules\Freak\Entities\Action','id_action');
    }

    public function entreprise(){
        return $this->belongsTo('Modules\Freak\Entities\Action','id_entreprise');
    }

    public function equipe(){
        return $this->belongsTo('Modules\Freak\Entities\Equipe','id_equipe');
    }

    public function statut(){
        return $this->belongsTo('Modules\Freak\Entities\StatutFreak','id_statut_freak');
    }

    public function type_cms(){
        return $this->belongsTo('Modules\Freak\Entities\TypeCms','id_type_cms');
    }

    public function norme(){
        return $this->belongsTo('Modules\Freak\Entities\Anomalie','id_anomalie');
    }

    public function fil(){
        return $this->belongsTo('Modules\Freak\Entities\Fil','id_fil');
    }


    public function fraudes(){
        return $this->belongsTo(FraudeGroup::class,'service_no','nis_rad');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

    public function resolve(){
        return $this->belongsTo('App\User','id_resolve');
    }

    public function types(){
        return $this->belongsTo('Modules\Freak\Entities\Type','id_type');
    }

    public function media(){
        return $this->hasMany('App\Media','id_incident')
            ->Where('id_module',Module::Where('name','freak')->first()->id);
    }
}
