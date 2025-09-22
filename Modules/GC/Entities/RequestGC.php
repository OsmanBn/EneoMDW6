<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class RequestGC extends Model
{
    protected $fillable = ['region','division','agence','service_no','statut','etat','complaint_type','date',
        'date_update','create','client','costumer_type','comment','id_type','visibility','phone'];

    public function gc(){
        return $this->hasOne('Modules\GC\Entities\GC','id_complaint')
            ->where('type','request');
    }

    public function getTempsAttribute(){
        $date = new \DateTime($this->date);
        return $date->diff(now())->format('%R%a');
    }
}
