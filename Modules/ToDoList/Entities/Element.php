<?php

namespace Modules\ToDoList\Entities;

use App\Media;
use App\Module;
use http\Client\Curl\User;
use Illuminate\Database\Eloquent\Model;

class Element extends Model
{
    protected $table = "detail_tasks";
    protected $fillable = ['id_task', 'id_user', 'id_date','deadline','date','date_alert', 'resolve', 'alert',
                            'cannot', 'comment', 'escalade','type','date_resolve','rank'];

    public function incoherence(){
        return $this->hasOne('Modules\ToDoList\Entities\Incoherence','id_element');
    }

    public function task(){
        return $this->morphTo(null,'relation','id_task');
    }


    public function getRelationAttribute(){
        if($this->type == 'import') return 'Modules\ToDoList\Entities\ImportTask';
        else return 'Modules\ToDoList\Entities\Task';
    }

    public function date()
    {
        return $this->belongsTo('Modules\ToDoList\Entities\SequenceDate', 'id_date');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'id_user');
    }

    public function media(){
        return $this->hasManyThrough(Media::class,MediaTask::class, 'id_task','id_incident','id','id')
            ->Where('media_tasks.type','=','element');
    }

    public function getResteAttribute()
    {
        $date = new \DateTime($this->deadline);
        if($this->date_resolve == null) $limit = now()->addHour(1);
        else $limit = new \DateTime($this->date_resolve);
        $reste = $date->diff($limit)->format('%R%a');
        if($reste == 0 ){
            if($date->format('d') != now()->addHour(1)->format('d')){
                $hour = $date->diff($limit)->format('%R%h');
                if($hour < 0) return "-1";
                else return "1";
            }
            else return "".($limit->format('d') - $date->format('d'));
        }
        else return $reste;
    }

    public function getColorAttribute(){
            if($this->resolve == true) return '#10C469';
            else if($this->cannot == true) return '#888A8A';
            else if(intval($this->reste) > 0) return '#DC143C';
            else if(intval($this->reste) == 0) return  'orange';
            else return '#2C75FF';
    }
}
