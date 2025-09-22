<?php

namespace Modules\Prepaid\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Freak\Entities\Sumcon;

class Token extends Model
{
    protected $fillable = [];
    protected $table = "prepaid_purshages";
    protected $hidden = ["id","created_at","updated_at"];

    public function sumcon(){
        return $this->belongsTo(Sumcon::class,'nis_rad','nis_rad');
    }
}
