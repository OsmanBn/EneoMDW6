<?php

namespace Modules\Feeder\Entities;

use App\Module;
use App\Region;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Renseignements\Entities\ArrondissementAdmin;
use Modules\Renseignements\Entities\DepartementAdmin;
use Modules\Renseignements\Entities\RegionAdmin;

class Feeder extends Model
{
    protected $fillable = ['id_region','id_leader','id_feature','id_statut','id_title','id_user','chief','date','depart','id_region_admin','id_departement','id_arrondissement',
                            'x','y','phone','trunk','village','number','comment','visibility'];

    public function region(){
        return $this->belongsTo(Region::class,'id_region');
    }

    public function leader(){
        return $this->belongsTo(Leader::class,'id_leader');
    }

    public function feature(){
        return $this->belongsTo(Feature::class,'id_feature');
    }

    public function title(){
        return $this->belongsTo(Title::class,'id_title');
    }

    public function statut(){
        return $this->belongsTo(Statut::class,'id_statut');
    }

    public function user(){
        return $this->belongsTo(User::class,'id_user');
    }

    public function media(){
        return $this->hasMany('App\Media','id_incident')
            ->Where('id_module',Module::Where('name','feeder')->first()->id);
    }


    public function region_admin()
    {
        return $this->belongsTo(RegionAdmin::class,'id_region_admin');
    }

    public function departement()
    {
        return $this->belongsTo(DepartementAdmin::class,'id_departement');
    }

    public function arrondissement()
    {
        return $this->belongsTo(ArrondissementAdmin::class,'id_arrondissement');
    }

}
