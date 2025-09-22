<?php

namespace Modules\Monitoring\Entities;

use Illuminate\Database\Eloquent\Model;

class Cumul extends Model
{
    protected $fillable = [];
    protected $table = "monitoring_cumuls";

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','cod_unicom','cod_unicom');
    }
}
