<?php

namespace Modules\Supply\Entities;

use App\Dex;
use App\Module;
use App\Region;
use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    protected $fillable = ['name','id_region','id_dex','id_direction','invest','code','chief','id_statut','id_buyer','begin_date','analyze_date','buyer_date','cadrage_date',
        'mount_date','sign_date','valid_date','approve_date','launch_date','receive_date','assign_date','end_date','analyze_prev_date','buyer_prev_date','cadrage_prev_date',
        'mount_prev_date','sign_prev_date','valid_prev_date','approve_prev_date','launch_prev_date','receive_prev_date','assign_prev_date','end_prev_date',
        'created_by','description','comment','resolve','reply','visibility','prev','actual','next'];
    protected $appends = ['zone','distance','remind','retard'];

    public function getZoneAttribute(){
        if($this->id_region == 0) return 'CAMEROUN';
        elseif($this->id_dex == 0) return Region::find($this->id_region)->name;
        else return Dex::find($this->id_dex)->name;
    }

    public function getRemindAttribute(){
        return (new \DateTime($this[$this->actual]))->diff(now()->addHour(1))->format('%r%a');
    }

    public function getDistanceAttribute(){
        if($this->actual == null) return 0;
        if($this->next == null) return (new \DateTime($this->end_prev_date))->diff(new \DateTime($this->end_date))->format('%r%a');
        return (new \DateTime($this[$this->prev]))->diff(new \DateTime($this[$this->next]))->format('%r%a');
    }

    public function getRetardAttribute(){
        return intval((new \DateTime($this[$this->next]))->diff(now()->addHour(1))->format('%r%a'));
    }

    public function region(){
        return $this->belongsTo('App\Region','id_region');
    }

    public function dex(){
        return $this->belongsTo('App\Dex','id_dex');
    }

    public function direction(){
        return $this->belongsTo('Modules\Supply\Entities\DirectionSupply','id_direction');
    }

    public function statut(){
        return $this->belongsTo('Modules\Supply\Entities\StatutSupply','id_statut');
    }

    public function buyer(){
        return $this->belongsTo('Modules\Supply\Entities\BuyerSupply','id_buyer');
    }

    public function user(){
        return $this->belongsTo('App\User','created_by');
    }

    public function refus(){
        return $this->hasMany('Modules\Supply\Entities\ReplySupply','id_supply')
            ->Where('reply',false)->orderBy('created_at','DESC')->limit(1);
    }

    public function media(){
        return $this->hasMany('App\Media','id_incident')
            ->Where('id_module',Module::Where('name','supply')->first()->id);
    }


}
