<?php

namespace Modules\RH\Entities;

use Illuminate\Database\Eloquent\Model;

class Besoin extends Model
{
    protected $table = "besoins";
    protected $fillable = ['fonction','id_grade','id_ast','id_critique','id_categorie','id_update','date',
    'id_feuille','id_ressource','id_demande','lieu','besoin','id_user','id_update'];

    public function ast(){
        return $this->belongsTo('Modules\RH\Entities\Ast','id_ast');
    }

    public function categorie(){
        return $this->belongsTo('Modules\RH\Entities\Categorie','id_categorie');
    }

    public function critique(){
        return $this->belongsTo('Modules\RH\Entities\Critique','id_critique');
    }

    public function feuille(){
        return $this->belongsTo('Modules\RH\Entities\Feuille','id_feuille');
    }

    public function grade(){
        return $this->belongsTo('Modules\RH\Entities\Grade','id_grade');
    }

    public function ressource(){
        return $this->belongsTo('Modules\RH\Entities\Ressource','id_ressource');
    }

    public function demande(){
        return $this->belongsTo('Modules\RH\Entities\Demande','id_demande');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

    public function modification(){
        return $this->belongsTo('App\User','id_update');
    }

}
