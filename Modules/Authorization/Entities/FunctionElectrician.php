<?php

namespace Modules\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;

class FunctionElectrician extends Model
{
    protected $fillable = ['name'];

    public function electricians(){
        return $this->hasMany(Electrician::class, 'id_function');
    }
}
