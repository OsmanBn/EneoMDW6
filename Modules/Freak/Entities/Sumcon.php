<?php

namespace Modules\Freak\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Customer\Entities\CustomerInfo;

class Sumcon extends Model
{
    protected $fillable = [];
    protected $table = "sumcons";

    public function contact(){
        return $this->hasMany(CustomerInfo::class, 'nis_rad','nis_rad')->orderBy('id_type');
    }
}
