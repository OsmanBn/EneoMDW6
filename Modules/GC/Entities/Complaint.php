<?php

namespace Modules\GC\Entities;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [];

    public function gc(){
        return $this->hasOne('Modules\GC\Entities\GC','id_complaint')
            ->where('type','import');
    }

    public function getTempsAttribute(){
        $date = new \DateTime($this->date);
        return $date->diff(now())->format('%R%a');
    }
}
