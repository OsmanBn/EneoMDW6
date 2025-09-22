<?php

namespace Modules\Renseignements\Entities;

use Illuminate\Database\Eloquent\Model;

class DepartementAdmin extends Model
{
    protected $fillable = [];
    protected $hidden = ["created_at","updated_at"];
    protected $table = "departements";

    public function region_admin(){
        return $this->belongsTo(RegionAdmin::class,'id_region');
    }

    public function arrondissement(){
        return $this->hasMany(ArrondissementAdmin::class,'id_departement');
    }

}
