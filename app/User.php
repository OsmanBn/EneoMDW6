<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasRelationships;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Freak\Entities\ExtraUser;
use Modules\GC\Entities\Assign;
use Modules\GC\Entities\GC;
use Modules\GC\Entities\Kam;
use Modules\GC\Entities\Relaunch;
use App\Connexion;
use Modules\Supply\Entities\BuyerSupply;
use Modules\ToDoList\Entities\Element;
use Modules\ToDoList\Entities\Group;
use Modules\ToDoList\Entities\Task;
use Modules\ToDoList\Entities\Visibility;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;
    use HasRelationships;
//    use \Staudenmeir\EloquentHasManyDeep\HasRelationships;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','role','matricule','create','town','created_by','updated_by'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token'
    ];

    protected $attributes = ['last_connexion'];

    public function first(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function second(){
        return $this->belongsTo(User::class,'updated_by');
    }

    public function role(){
        return $this->hasMany(RoleUser::class,'id_user')->with('Role');
    }

    public function extra(){
        return $this->hasMany(ExtraUser::class,'id_user')->with('Module');
    }

    public function task(){
        return $this->belongsToMany(Task::class,'detail_tasks',
            'id_user','id_task')->Where('date','<=',\DB::raw('Now()'))
            ->where('visibility',true)->distinct();
    }

    public function assign(){
        return $this->hasMany(Assign::class,'id_treat');
    }

    public function gc(){
        return $this->hasMany(GC::class,'id_assign')->Where('resolve','INSTANCE');
    }

    public function kam(){
        return $this->belongsToMany(Kam::class,'extra_users',
            'id_user','param',null,'name')
            ->Where('id_module',Module::Where('name','gc')->first()->id);
    }

    //Les groupes où appartiennent l'utilisateur
    public function group(){
        return $this->belongsToMany(Group::class,'group_user_tasks',
            'id_user','id_group')->Where('visibility',true);
    }

    public function element(){
        return $this->hasMany(Element::class,'id_user');
    }

    public function supervisor(){
        return $this->hasManyThrough(Element::class,'Modules\ToDoList\Entities\Task',
            'id_supervision','id_task','id','id')->Where('visibility',true)
            ->Where('date','<=',\DB::raw('now()'))->orderBy('deadline','DESC');
    }

    //Les tâches ou templates de tâche qui sont rejetée
    public function reject(){
        return $this->hasMany(Visibility::class,'id_user');
    }

    public function skeleton(){
        return $this->hasMany(Task::class,'id_user')->Where('visibility',true);
    }

    public function copie(){
        return $this->belongsToMany(Relaunch::class,'relaunch_copie_g_cs','id_copie','id_relaunch');
    }

    public function relaunch_have(){
        return $this->hasMany(Relaunch::class,'id_user');
    }

    public function relaunch_make(){
        return $this->hasMany(Relaunch::class,'id_relaunch');
    }

    public function getLastAttribute (){
//        return 'test';
        return Connexion::Where('id_user',$this->id)->orderBy('updated_at','DESC')->first();
//        return $this->hasMany(Connexion::class,'id_user')->orderBy('updated_at','DESC');
    }

    public function buyer(){
        return $this->belongsToMany(BuyerSupply::class,'extra_users',
            'id_user','param')
            ->Where('id_module',Module::Where('name','supply')->first()->id);
    }

}
