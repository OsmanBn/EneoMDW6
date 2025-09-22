<?php

namespace Modules\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;

class Contractor extends Model
{
    protected $fillable = ['name'];

    public function electrician(){
        return $this->hasMany(Electrician::class, 'id_contractor');
    }
}
