<?php

namespace Modules\Monitoring\Entities;

use Illuminate\Database\Eloquent\Model;

class Monitoring extends Model
{
    protected $fillable = [];
    protected $table = "monitorings";

    public function agence(){
        return $this->belongsTo('Modules\Freak\Entities\Agence','cod_unicom','cod_unicom');
    }
}
