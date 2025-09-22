<?php

namespace Modules\Authorization\Entities;

use App\User;
use Illuminate\Database\Eloquent\Model;

class ElectricianSession extends Model
{
    protected $fillable = ['id_session','id_electrician','mark','visibility','created_by'];

    public function session(){
        return $this->belongsTo(Session::class, 'id_session');
    }

    public function electrician(){
        return $this->belongsTo(Electrician::class, 'id_electrician');
    }

    public function modify(){
        return $this->belongsTo(User::class, 'created_by');
    }
}
