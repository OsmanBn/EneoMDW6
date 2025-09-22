<?php

namespace Modules\Renseignements\Entities;

use Illuminate\Database\Eloquent\Model;

class ArrondissementAdmin extends Model
{
    protected $fillable = [];
    protected $hidden = ["created_at","updated_at"];
    protected $table = "arrondissements";


    public function region_admin(){
        return $this->belongsTo(RegionAdmin::class,'id_region');
    }
    public function departement(){
        return $this->belongsTo(DepartementAdmin::class,'id_departement');
    }
}
