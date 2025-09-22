<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class KamClient extends Model
{
    protected $fillable = ['id_client','id_kam'];

    public function client(){
        return $this->belongsTo('Modules\GC\Entities\ClientGC','id_client');
    }

    public function kam(){
        return $this->belongsTo('Modules\GC\Entities\Kam','id_kam');
    }
}
