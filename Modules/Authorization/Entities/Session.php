<?php

namespace Modules\Authorization\Entities;

use App\Dex;
use App\Media;
use App\Region;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\ToDoList\Entities\MediaTask;

class Session extends Model
{
    protected $fillable = ['id_region','id_training','id_purpose','id_parent','id_habilitation','code','name',
        'date','trainer','id_center','place', 'hour','duration','mark','start_at','end_at','comment','created_by','updated_by',
        'visibility'];

    public function region(){
        return $this->belongsTo(Region::class,'id_region');
    }

    public function electricians():BelongsToMany{
        return $this->belongsToMany(Electrician::class,'electrician_sessions','id_session','id_electrician')
            ->Where('electrician_sessions.visibility',true)->Where('electricians.visibility',true);
    }



    public function getActiveAttribute(){
        return (new \DateTime($this->end_at))->diff(now()->addHour(1))->format('%r%a')<=0;
    }

    public function parent(){
        return $this->belongsTo(Session::class,'id_parent')->where('id_parent','!=',0);
    }

    public function children(){
        return $this->hasMany(Session::class,'id_parent');
    }

    public function habilitation(){
        return $this->belongsTo(Habilitation::class,'id_habilitation');
    }

    public function creer(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function modify(){
        return $this->belongsTo(User::class,'updated_by');
    }

    public function training(){
        return $this->belongsTo(Training::class, 'id_training');
    }

    public function purpose(){
        return $this->belongsTo(PurposeTraining::class, 'id_purpose');
    }

    public function center(){
        return $this->belongsTo(OrganeAuthorization::class, 'id_center');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident')
            ->Where('media_tasks.type','=','session');
    }

}
