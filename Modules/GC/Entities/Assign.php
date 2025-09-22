<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class Assign extends Model
{
    protected $fillable = ['id_gc','id_assign','id_treat','limit','type'];
    protected $appends = ['remind'];

    public function getRemindAttribute(){
        $date = new \DateTime($this->limit);
        return $date->diff(now()->addHour(1))->format('%r%a');
    }

    public function assigner(){
        return $this->belongsTo('App\User','id_assign')->Where('create',true);
    }

    public function treater(){
        return $this->belongsTo('App\User','id_treat')->Where('create',true);
    }

}
