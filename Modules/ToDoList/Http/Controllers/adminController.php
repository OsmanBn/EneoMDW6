<?php

namespace Modules\ToDoList\Http\Controllers;

use App\Http\Controllers\HomeController;
use App\Incident;
use App\Module;
use App\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\GC\Entities\GC;
use Modules\GC\Http\Controllers\GCController;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\ToDoList\Entities\Alert;
use Modules\ToDoList\Entities\Domaine;
use Modules\ToDoList\Entities\Element;
use Modules\ToDoList\Entities\Group;
use Modules\ToDoList\Entities\GroupUser;
use Modules\ToDoList\Entities\Icon;
use Modules\ToDoList\Entities\MediaTask;
use Modules\ToDoList\Entities\Secteur;
use Modules\ToDoList\Entities\Sequence;
use Modules\ToDoList\Entities\SequenceDate;
use Modules\ToDoList\Entities\Task;
use Modules\ToDoList\Notifications\CreateTask;

class AdminController extends Controller
{
    private $module = "Admin-Task";
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Admin Domaine
    public function domaine()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Domaine::all();
        return view('todolist::admin.domaine',compact('items'));
    }

    public function saveDomaine(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Domaine::create($request->only('name'));
        return back();
    }

    public function updateDomaine(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Domaine::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteDomaine($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Secteur::Where('id_domaine',$id)->get()->all())){
            Domaine::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin group
    //Ajouter les informations complémentaires à l'utilisateur
    private static function addRole($user){
        $user = $user->load('role');
        if(RenseignementController::contient($user->role,['admin'])) $hab="admin";
        else if(RenseignementController::contient($user->role,['nation-task'])) $hab="nation-task";
        else if(RenseignementController::contient($user->role,['region-task'])) $hab="region-task";
        else if(RenseignementController::contient($user->role,['dex-task'])) $hab="dex-task";
        else $hab="agence-task";

        if(RenseignementController::contient($user->role,['alone-task'])) $role="alone-task";
        else if(RenseignementController::contient($user->role,['team-task'])) $role="team-task";
        else $role="admin-task";

        $user->profil = $role;
        $user->hab = $hab;
        return $user;
    }
    //Une fonction qui détermine si oui ou non un utilisateur est en dessous d'un autre au niveau hiérachique aux grands comptes
    private static function echelle($user,$own){
        if($own->hab == 'admin') return true;
        if($user->hab == 'admin') return false;
        if($own->hab == 'nation-task') return true;
        if($own->hab == 'region-task') {
            if ($user->hab == 'region-task') return GCController::hieraRole('region', 'region', $user->town, $own->town);
            else if ($user->hab == 'dex-task') return GCController::hieraRole('dex', 'region', $user->town, $own->town);
            else if ($user->hab == 'agence-task') return GCController::hieraRole('agence', 'region', $user->town, $own->town);
            else return false;
        }
        if($own->hab == 'dex-task') {
            if ($user->hab == 'dex-task') return GCController::hieraRole('dex', 'dex', $user->town, $own->town);
            else if ($user->hab == 'agence-task') return GCController::hieraRole('agence', 'dex', $user->town, $own->town);
            else return false;
        }
        if($own->hab == 'agence-task') {
            if ($user->hab == 'agence-task') return GCController::hieraRole('agence', 'agence', $user->town, $own->town);
            else return false;
        }
    }
    //On retourne les utilisateurs éligibles
    public static function users(){
        $own = self::addRole(Auth::user());
        $users = Role::Where('name','task')->first()->load('same')->same;
        for($i=0;$i<count($users);$i++) $users[$i] = self::addRole($users[$i]);
        $users = $users->filter(function ($user) use($own){
                return self::echelle($user,$own);
            });
        return $users;
    }

    public function group(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $groups = Group::Where('id_create',Auth::id())->Where('visibility',true)->get()->sortBy('count');
        $users = self::users();
        return view('todolist::admin.group',compact('groups','users'));
    }

    public function saveGroup(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $group = new Group();
        $group->id_create = Auth::id();
        $group->name = $request->name;
        $group->comment = $request->comment;
        $group->save();
        foreach ($request->id_users as $id_user) GroupUser::create(['id_group'=>$group->id,'id_user'=>$id_user]);
        return back();
    }

    public function updateGroup(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Group::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteGroup($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Group::find($id)->update(['visibility'=>false]);
        Task::Where('id_group',$id)->update(['visibility'=>false]);
        return back()->with('success','Suppression avec sucess');
    }


    //Admin Frequence
    public function frequence()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Sequence::all();
        return view('todolist::admin.frequence',compact('items'));
    }

    public function saveFrequence(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Sequence::create($request->only('name','number_day'));
        return back();
    }

    public function updateFrequence(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Sequence::find($request->id)->update($request->only('name','number_day'));
        return back();
    }

    public function deleteFrequence($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(SequenceDate::Where('id_frequence',$id)->get()->all())&&empty(Task::Where('id_frequence',$id)->get()->all())){
            Sequence::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Icon
    public function icon()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Icon::all();
        return view('todolist::admin.icon',compact('items'));
    }

    public function saveIcon(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Icon::create($request->only('name'));
        return back();
    }

    public function updateIcon(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Icon::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteIcon($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Secteur::Where('id_icon',$id)->get()->all())){
            Icon::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin alertes
    public function alert(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $alerts = Alert::all();
        return view('todolist::admin.alert',compact('alerts'));
    }

    public function saveAlert(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $day = abs($request->number)*$request->rapport;
        $arr = array_merge(['number'=>$day],$request->only('name','hour','comment'));
        Alert::create($arr);
        return back();
    }

    public function updateAlert(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Alert::find($request->id)->update($request->only('name','number','hour'));
        return back();
    }

    public function deleteAlert($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Task::Where('id_alert',$id)->get()->all())){
            Alert::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin skeleton des tâches
    public function skeleton(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $tasks = Auth::user()->load('task.frequence','task.processus.domaine','task.supervision','task.alert','task.escalade','task.group')->skeleton;
        return view('todolist::admin.skeleton',compact('tasks'));
    }

    public function editSkeleton($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $task = Task::find($id)->load('date');
        $groups = Group::Where('id_create',Auth::id())->Where('visibility',true)->get()->load('users')->filter(function ($group){
            return $group->count > 1;
        });
        $task->person = false;
        foreach ($groups as $group){
            if($group->id === $task->id_group){
                $task->person = true;
                break;
            }
        }
        return view('todolist::pages.update',compact('task'));
    }

    public function updateSkeleton(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if($request->id_frequence === -1){
            $id_frequence = Sequence::create([
                'name'=>$request->frequence,
                'number_day'=>$request->number_day,
            ])->id;
        }else $id_frequence = $request->id_frequence;
        if($request->id_alert === -1){
            $id_alert = Alert::create([
                'name'=>$request->alert,
                'number'=>abs($request->number)*$request->rapport,
            ])->id;
        }else $id_alert = $request->id_alert;
        //Si la frequence n'existe pas et est une seule fois
        if($request->id_frequence === 0){
            $deadline = $request->date_fin;
            $date_out = $deadline;
        }else{
            $deadline = $request->date;
            $date_out = ToDoListController::addDate($id_frequence,$request->date);
        }
        $arr = array_merge(['id_user'=>Auth::id(), 'id_frequence'=>$id_frequence, 'id_alert'=>$id_alert,'current_deadline'=>$deadline],
            $request->only('name','id_processus','id_supervision','id_escalade','count','comment','delai','id_group','transfert'));
        $task = Task::find($request->id);
        $task->update($arr);
        $media = MediaTask::create(['id_task'=>$task->id,'type'=>'task']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','task')->first()->id,'Task');
        $date = SequenceDate::create([
            'id_frequence'=>$id_frequence,
            'id_task'=>$task->id,
            'date_in'=>$request->date,
            'date_out'=>$date_out
        ]);
        if($request->id_frequence === 0){
            $task->load('alert','group.users.role.role');
            //On parcourt tous les utilisateurs du groupe associée à la tâche
            foreach ($task->group->users as $user){
                //On vérifie si l'utilisateur a l'habilitation des tâches
                if(RenseignementController::contient($user->role,['task'])){
                    //On identifie l'alerte
                    //Si l'alerte n'existe pas.
                    if($task->alert == null) $alert = null;
                    else{
                        if($task->alert->number < 0) $date_alert = date('Y-m-d H:i',strtotime($date->date_in.$task->delai.' days'));
                        else $date_alert = $date->date_in;
                        $alert = date('Y-m-d',strtotime($date_alert.$task->alert->number.' days'))
                            .date(' H:i',strtotime($task->alert->hour));
                    }
                    //On parcourt le nombre de fois qu'on doit créer la tâche
                    for ($i=0;$i<$task->count;$i++){
                        //On crée le nombre d'élément associée à la tâche
                        Element::create([
                            'id_task' => $task->id,
                            'id_user' => $user->id,
                            'id_date' => $date->id,
                            'date_alert' => $alert,
                            'date' =>$date->date_in,
                            'deadline' => date('Y-m-d H:i',strtotime($date->date_in.$task->delai.' days'))
                        ]);
                    }
                    //On construit les informations pour la notification par mail
                    $informations = [
                        'task' => $task,
                        'name' => $user->name,
                        'url' => url('/todolist/list')
                    ];
                    //On envoie le mail
                    $user->notify(new CreateTask($informations));
                }
            }
        }
        return back();
    }

    public function deleteSkeleton($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Task::find($id)->update(['visibility'=>false]);
        return back()->with('success','Suppression avec sucess');
    }
}
