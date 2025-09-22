<?php

namespace Modules\Authorization\Entities;

use App\Dex;
use App\Media;
use App\Region;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\ToDoList\Entities\MediaTask;

class HElectrician extends Model
{
    protected $fillable = ['id_electrician','id_region','id_dex','id_contractor','id_function','id_exploitation','name','matricule','born_at','email',
                            'town','visibility','correction','id_sanction','id_health','decision','correction','comment','created_by','updated_by'];

    public function getAgeAttribute(){
        $date = new \DateTime($this->born_at);
        return $date->diff(now()->addHour(1))->format('%y');
    }

    public function region(){
        return $this->belongsTo(Region::class,'id_region');
    }

    public function dex(){
        return $this->belongsTo(Dex::class,'id_dex');
    }

    public function exploitation(){
        return $this->belongsTo(Exploitation::class,'id_exploitation');
    }

    public function contractor(){
        return $this->belongsTo(Contractor::class,'id_contractor');
    }

    public function function(){
        return $this->belongsTo(FunctionElectrician::class,'id_function');
    }

    public function sanction(){
        return $this->belongsTo(ElectricianSanction::class,'id_sanction');
    }

    public function sessions():BelongsToMany{
        return $this->belongsToMany(Session::class,'electrician_sessions','id_electrician','id_session');
    }

    public function creer(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modify(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','electrician');
    }
}
