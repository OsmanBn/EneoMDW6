<?php

namespace Modules\Monitoring\Entities;

use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    protected $fillable = [];
    protected $table = "monitoring_archives";

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','cod_unicom','cod_unicom');
    }
}
