<?php

namespace Modules\Feeder\Entities;

use Illuminate\Database\Eloquent\Model;

class HFeeder extends Model
{
    protected $table="hfeeders";
    protected $fillable = ['id_feeder','id_region','id_leader','id_feature','id_statut','id_title','id_user','chief','date','depart',
        'phone','trunk','village','number','comment','visibility'];


    public function feeder(){
        return $this->belongsTo(Feeder::class,'id_feeder');
    }
}
