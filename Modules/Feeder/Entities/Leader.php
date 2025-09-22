<?php

namespace Modules\Feeder\Entities;

use App\Region;
use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    protected $fillable = [];
    protected $hidden = ["created_at","updated_at"];
    protected $table = "leader_feeders";

    public function feeder(){
        return $this->hasMany(Feeder::class, 'id_leader');
    }

    public function regions(){
        return $this->belongsTo(Region::class, 'region','name');
    }
}
