<?php

namespace Modules\Renseignements\Entities;

use App\Region;
use Illuminate\Database\Eloquent\Model;

class RegionAdmin extends Model
{
    protected $fillable = [];
    protected $hidden = ["created_at","updated_at"];
    protected $table = "region_admins";

    public function departement(){
        return $this->hasMany(DepartementAdmin::class,'id_region')->orderBy('name','ASC');
    }

    public function arrondissement(){
        return $this->hasMany(ArrondissementAdmin::class,'id_region');
    }

    public function region(){
        return $this->belongsToMany(Region::class,'region_cross',
            'id_region_admin','id_region');
    }
}
