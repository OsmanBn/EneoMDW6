<?php

namespace Modules\GC\Entities;

use App\Module;
use Illuminate\Database\Eloquent\Model;

class GC extends Model
{
    protected $table = "g_cs";
    protected $fillable = ['id_assign','id_region','id_dex','id_agence','id_client','id_kam','id_complaint','type','resolve'];
    protected $appends = ['remind'];

    public function getRemindAttribute(){
        $date = new \DateTime($this->created_at);
        return $date->diff(now()->addHour(1))->format('%r%a');
    }

    public function user(){
        return $this->belongsTo('App\User','id_assign');
    }

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','id_agence');
    }

    public function kam(){
        return $this->belongsTo('Modules\GC\Entities\Kam','id_kam');
    }

    public function client(){
        return $this->belongsTo('Modules\GC\Entities\ClientGC','id_client');
    }

    public function complaint(){
        return $this->morphTo(null,'relation','id_complaint');
    }

    public function getRelationAttribute(){
        if($this->type == 'import') return 'Modules\GC\Entities\Complaint';
        else return 'Modules\GC\Entities\RequestGC';
    }

    public function assign(){
        return $this->hasMany('Modules\GC\Entities\Assign','id_gc')
            ->Where('id_treat','<>',0)
            ->Where('type','request')
            ->orderBy('assigns.id','DESC');
    }
    public function media(){
        return $this->hasMany('App\Media','id_incident')
            ->Where('id_module',Module::Where('name','gc')->first()->id);
    }

    public function relaunch(){
        return $this->belongsToMany('Modules\GC\Entities\Relaunch','relaunch_g_cs','id_gc',
            'id_relaunch','id','id');
    }

    public function escalade(){
        return $this->hasMany('Modules\GC\Entities\EscaladeGC','id_gc');
    }
}
