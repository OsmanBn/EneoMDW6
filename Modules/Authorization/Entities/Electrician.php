<?php

namespace Modules\Authorization\Entities;

use App\Dex;
use App\Media;
use App\Region;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\ToDoList\Entities\MediaTask;

class Electrician extends Model
{
    protected $fillable = ['id_region','id_dex','id_contractor','id_function','id_exploitation','id_habilitation','name',
        'matricule','born_at','email','town','visibility','id_sanction','id_health','comment','created_by','updated_by'];

    public function getAgeAttribute(){
        $date = new \DateTime($this->born_at);
        return $date->diff(now()->addHour(1))->format('%y');
    }

    //La fonction qui dit que je ne suis pas sanctionné
    private function getAuthorizeAttribute(){
        if($this->id_sanction === 0) return true;
        return $this->sanction->result->grade !== 22 &&
            ($this->sanction->result->grade !== 23 ||
                (new \DateTime($this->sanction->end_at))->diff(now()->addHour(1))->format('%r%a')>0);
    }

    //La fonction qui dit que je suis habilité
    public function getHabilitateAttribute(){
        return $this->id_habilitation != 0 &&
            (new \DateTime($this->current->end_at))->diff(now()->addHour(1))->format('%r%a')<=0
            && $this->getAuthorizeAttribute() ;
    }

    public function getWhyAttribute(){
        if($this->getHabilitateAttribute()) return 'Habilitation conforme';
        if($this->id_habilitation == 0)return 'Pas Habilité';
        if($this->getAuthorizeAttribute()) return 'Habilitation expiré';
        else {
            if($this->sanction->result->grade === 22) return 'Habilitation retirée';
            if($this->sanction->result->grade === 23 &&
                (new \DateTime($this->sanction->end_at))->diff(now()->addHour(1))->format('%r%a')<=0) return 'Habilitation suspendu';
        }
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

    public function sanctions(){
        return $this->hasMany(ElectricianSanction::class,'id_electrician')->OrderBy('created_at','DESC');
    }

    public function sessions():BelongsToMany{
        return $this->belongsToMany(Session::class,'electrician_sessions','id_electrician','id_session')
            ->Where('electrician_sessions.visibility',true)->Where('sessions.visibility',true);
    }

    public function creer(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modify(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function current(){
        return $this->belongsTo(ElectricianHabilitation::class, 'id_habilitation');
    }

    public function getAll(){
        return $this->hasMany(ElectricianHabilitation::class,'id_electrician')
            ->orderBy('created_at','DESC');
    }

    public function health(){
        return $this->belongsTo(ElectricianHealth::class, 'id_health');
    }

    public function healths(){
        return $this->hasMany(ElectricianHealth::class,'id_electrician')
            ->orderBy('created_at','DESC');
    }

    public function session(){
        return $this->hasMany(ElectricianSession::class,'id_electrician')
            ->Where('visibility',true)->orderBy('created_at','DESC');
    }

    public function histories(){
        return $this->hasMany(HElectrician::class,'id_electrician')
            ->orderBy('created_at','DESC');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','electrician');
    }
}
