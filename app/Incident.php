<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Modules\Renseignements\Entities\ArrondissementAdmin;
use Modules\Renseignements\Entities\DepartementAdmin;
use Modules\Renseignements\Entities\RegionAdmin;

class Incident extends Model
{
    protected $table = "incidents";
    protected $fillable = ['id_user','id_resolve','id_region','id_dex','id_depart','id_base','id_degat','id_statut','id_reseau',
        'id_region_admin','id_departement','id_arrondissement','qte','chief','avg',
        'id_cause','date_incident','heure_incident','lieu','localite','moyen','date_remise','heure_remise','nombre','client',
        'elagage','temps','comment','abandon','securite','resolu','ref','id_stateholder','new','visibility','id_user_delete','date_delete'];
    protected $dates = ['date_incident','date_probable','date_remise','date_delete'];
    protected $appends = ['remind'];

    public function getRemindAttribute(){
        $date = new \DateTime($this->date_incident);
        return $date->diff(now()->addHour(1))->format('%r%a');
    }

    public function media(){
        return $this->hasMany('App\Media','id_incident')
            ->Where('id_module',Module::Where('name','incident')->first()->id);
    }

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex()
    {
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function depart()
    {
        return $this->belongsTo('App\Depart','id_depart');
    }

    public function base()
    {
        return $this->belongsTo('App\Base','id_base');
    }

    public function statut()
    {
        return $this->belongsTo('App\Statut','id_statut');
    }

    public function stateholder()
    {
        return $this->belongsTo('App\Stateholder','id_stateholder');
    }

    public function degat()
    {
        return $this->belongsTo('App\Degat','id_degat');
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

    public function poteau()
    {
        return $this->hasMany('App\PoteauSlice','id_incident')->with('Poteau');
    }

    public function transfo()
    {
        return $this->hasMany('App\TransfoSlice','id_incident')->with('Transfo');
    }

    public function isolateur()
    {
        return $this->hasMany('App\IsolateurSlice','id_incident')->with('Isolateur');
    }

    public function cable()
    {
        return $this->hasMany('App\CableSlide','id_incident')->with('Cable');
    }

    public function cause()
    {
        return $this->belongsTo('App\Cause','id_cause');
    }

    public function user(){
        return $this->belongsTo('App\User','id_user');
    }

    public function reseau(){
        return $this->belongsTo('App\Reseau','id_reseau');
    }

    public function resolve(){
        return $this->belongsTo('App\User','id_resolve');
    }
}
