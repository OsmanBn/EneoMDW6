<?php

namespace Modules\ToDoList\Http\Controllers;

use App\Http\Controllers\HomeController;
use App\Module;
use App\Role;
use App\User;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\ToDoList\Entities\Visibility;
use Modules\ToDoList\Http\Controllers\adminController;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\ToDoList\Entities\Alert;
use Modules\ToDoList\Entities\Domaine;
use Modules\ToDoList\Entities\Element;
use Modules\ToDoList\Entities\Group;
use Modules\ToDoList\Entities\Icon;
use Modules\ToDoList\Entities\MediaTask;
use Modules\ToDoList\Entities\Secteur;
use Modules\ToDoList\Entities\Sequence;
use Modules\ToDoList\Entities\SequenceDate;
use Modules\ToDoList\Entities\Task;
use Modules\ToDoList\Notifications\CreateTask;
use MongoDB\BSON\Timestamp;
use phpDocumentor\Reflection\Types\Compound;
use Rap2hpoutre\FastExcel\FastExcel;

class ToDoListController extends Controller
{
    use DispatchesJobs;
    private $module = "Task";
    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     * @return Response
     */

    //THE TASK
    //La liste des tâches
    public function list(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.list');
    }

    public function convert($type = 'list'){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');

        if($type == 'list') $tasks = $this->getTask('convert')->list;
        if($type == 'supervisor') $tasks = $this->getSupervisorTask('convert')->list;
        if($type == 'history') $tasks = $this->getHistoryTask('convert')->list;
        if($type == 'team') $tasks = $this->getTeamTask('convert')->list;

        return view('todolist::pages.table', compact('tasks','type'));


    }

    //L'historique des tâches
    public function historylist(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.history');
    }

    //L'historique des tâches supervisées
    public function supervisorlist(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.supervisor');
    }

    //L'historique des tâches de toutes les personnes ayant une zone en dessous de vous.
    public function team(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.team');
    }

    //Créer une tâche
    public function create(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.create');
    }

    public function save(Request $request){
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
            $date_out = $this->addDate($id_frequence,$request->date);
        }
        foreach ($request->id_group as $id_group){
            $arr = array_merge(['id_user'=>Auth::id(), 'id_frequence'=>$id_frequence, 'id_alert'=>$id_alert,'current_deadline'=>$deadline,'id_group'=>$id_group],
                $request->only('name','id_processus','id_supervision','id_escalade','count','comment','delai','transfert'));
            $task = new Task();
            $task->id_user = Auth::id();
            $task->id_frequence = $id_frequence;
            $task->id_alert = $id_alert;
            $task->id_group = $id_group;
            $task->current_deadline = $deadline;
            $task->name = $request->name;
            $task->id_processus = $request->id_processus;
            $task->id_supervision = $request->id_supervision;
            $task->id_escalade = $request->id_escalade;
            $task->count = $request->count;
            $task->comment = $request->comment;
            $task->delai = $request->delai;
            $task->transfert = $request->transfert;
            $task->save();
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
                                'rank'=>$i+1,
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
        }
        return back();
    }

    public function delete($id){
        Task::find($id)->update(['visibility'=>false]);
        return back();
    }

    public static function addDate($id, $date){
        $number_day = Sequence::find($id)->number_day;
        $diff = $number_day - floor($number_day);
        $add = "";
        if(floor($number_day) !== 0) $add .= floor($number_day).' days';
        if($diff !== 0)$add .= (100*abs($diff)).' hours';
        return date('Y-m-d H:i',strtotime($date.$add));
    }

    //Voir la liste des secteur
    public function secteur(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $secteurs = Secteur::all()->load('icon','domaine');
        $icons = Icon::all()->load('secteur')->filter(function ($icon){ return $icon->secteur == null;});
        $domaines = Domaine::all();
        return view('todolist::pages.secteur',compact('secteurs','icons','domaines'));
    }

    //Update l'état d'une tâche
    public function update(Request $request){
        //Mise à jour
        $this->updateTreatment($request);
        $element = Element::find($request->id)->load('task','user');
//        Créer les autres tâches si le trantsfert existe
        if($request->transfert){
            foreach ($request->id_group as $id_group){
                $group = Group::find($id_group)->load('users.role.role');
                if($group->visibility)
                    //On parcourt tous les utilisateurs du groupe associée au transfert
                    foreach ($group->users as $user){
                        //On vérifie si l'utilisateur a l'habilitation des tâches
                        if (RenseignementController::contient($user->role, ['task'])) {
                            //On crée le nombre d'élément associée à la tâche
                            Element::create([
                                'id_task'=>$element->id_task,
                                'id_user'=>$user->id,
                                'id_date'=>$element->id_date,
                                'escalade'=>$element->escalade,
                                'cannot'=>$element->cannot,
                                'resolve'=>$element->resolve,
                                'alert'=>$element->alert,
                                'rank'=>$element->rank,
                                'date_alert'=>$element->date_alert,
                                'deadline'=>$element->deadline,
                                'date'=>$element->date,
                                'date_resolve'=>$element->date_resolve,
                                'comment'=>$element->comment
                            ]);
                            //On construit les informations pour la notification par mail
                            $informations = [
                                'task' => $element,
                                'name' => $user->name,
                                'url' => url('/todolist/list')
                            ];
                            //On envoie le mail
                            $user->notify(new CreateTask($informations, $element->user, true));
                        }
                    }
            }
        }

        //Si transférable
        if($element->task->transfert){
            $items = Element::Where('id_task',$element->task->id)->Where('id','<>',$element->id)
                ->Where('rank',$element->rank)->get()->load('task');
            foreach ($items as $item){
                $request->id = $item->id;
                $this->updateTreatment($request);
            }
        }
        return back();
    }

    private function updateTreatment(Request $request){
        $element = Element::find($request->id)->load('task.processus');
        if($request->statut == 'yes') $element->update(['resolve' => true, 'cannot' => false,'date_resolve'=>now()->addHour(1),'comment'=>$request->comment]);
        elseif($request->statut == 'no') $element->update(['resolve' => false, 'cannot' => true,'date_resolve'=>now()->addHour(1), 'comment'=>$request->comment]);
        else $element->update(['comment'=>$request->comment]);
        //On vérifie si oui ou non la tâche est en sourdine
        if($request->reject != null){
            $muet = false;
            $refus = false;
            if($request->task) {
                $id_task = $element->id_task;
                $type = 'task';
            }else{
                $id_task = $element->id;
                $type = 'element';
            }
            if($request->reject == 'muet') $muet = true;
            if($request->reject == 'refus') $refus = true;
            if(empty(Visibility::Where('id_user',Auth::id())->Where('id_task',$id_task)->Where('type',$type)->get()->all())){
                $item = Visibility::create(['id_user'=>Auth::id(),'id_task'=>$id_task,'muet'=>$muet,'refus'=>$refus,'type'=>$type]);
            }else{
                $item = Visibility::Where('id_user',Auth::id())->Where('id_task',$id_task)->Where('type',$type)->first();
                $item->update(['id_user'=>Auth::id(),'id_task'=>$id_task,'muet'=>$muet,'refus'=>$refus,'type'=>$type]);
            }
            $this->dispatch((new \App\Jobs\Alert('refus',null,$item->id))->onQueue('high'));
        }
        if($request->statut == 'no' && $element->task->id_supervision != 0){
            $this->dispatch((new \App\Jobs\Alert('escalade',$element))->onQueue('high'));
            $element->update(['escalade'=>true]);
        }
        $media = MediaTask::create(['id_task'=>$element->id,'type'=>'element']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','task')->first()->id,'Task');
    }

    public function saveSecteur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['id_icon' => Icon::Where('name',$request->id_icon)->first()->id],$request->only('name','id_domaine','comment'));
        Secteur::create($arr);
        return back();
    }

    public function updateSecteur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Secteur::find($request->id)->update($request->only('name','comment'));
        return back();
    }

    public function deleteSecteur($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Task::Where('id_processus',$id)->get()->all())){
            Secteur::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Les fonctions annexes
    public function getTask($type = 'cart'){
        $item = new \stdClass();
        $item->user = Auth::user()->load('reject');
        $rejects = $item->user->reject;
        $all = Element::Where('id_user',Auth::id())->Where('date','<=',\DB::raw('now()'))
            ->Where('resolve',false)->Where('cannot',false)->orderBy('deadline','ASC')
            ->get()->load('task.processus.icon','task.frequence','task.detail','task.contractant','task.create','task.media','task.user','task.processus.domaine',
                'user','task.alert','task.supervision','task.escalade','media')
            ->filter(function ($element) use ($rejects){
                foreach ($rejects as $reject){
                    if($reject->type == 'task'){
                        if($reject->refus && $reject->id_task == $element->id_task) return false;
                    }elseif($reject->type == 'element'){
                        if($reject->refus && $reject->id_task == $element->id) return false;
                    }
                }
                return $element->task->visibility;
            });
        $item->head = \DB::select(\DB::raw("SELECT SUM(nombre) AS nombre, SUM(oday) AS oday, SUM(hors) AS hors 
        FROM (SELECT COUNT(d.id) nombre, SUM(if(CURDATE()=DATE(d.deadline),1,0)) oday,
        SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN tasks t ON d.id_task = t.id 
        WHERE resolve = false AND cannot = false AND d.date <= now() AND t.visibility = true 
		  AND d.id NOT IN
		  (SELECT id_task 
		  	 FROM visibility_tasks v 
		  	 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
				UNION ALL
			 SELECT e.id 
			 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
			 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND d.`type` = 'create' AND d.id_user = {$item->user->id}
        UNION
        SELECT COUNT(d.id) nombre, SUM(if(CURDATE()=DATE(d.deadline),1,0)) oday,
        SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN import_tasks t ON d.id_task = t.id 
        WHERE resolve = false AND cannot = false AND d.date <= now() AND t.visibility = TRUE 
		  AND d.`type` = 'import' AND d.id_user = {$item->user->id}) t "))[0];
        //On parcours l'ensemble pour extraire les différrentes tâches jusqu'au détail près
        $list = [];
        foreach ($all as $detail){
            $tmp = new \stdClass();
            $tmp->detail = $detail;
            $tmp->type = $detail->type;
            $tmp->task = $detail->task;
            $tmp->media = $detail->media;
            $tmp->processus = $detail->task->processus;
            $tmp->processus->fond = $detail->task->processus->fond;
            $tmp->frequence = $detail->task->frequence;
            $tmp->name = $detail->task->name;
            $tmp->comment = $detail->task->comment;
            $tmp->id = $detail->id;
            $tmp->raison = $detail->comment;
            $tmp->date = date('d-m-Y',strtotime($detail->date));
            $tmp->created_at = date('d-m-Y',strtotime($detail->created_at));
            $tmp->date_line = date('d-m-Y',strtotime($detail->deadline));
            $tmp->reste = $detail->reste;
            $tmp->color = $detail->color;
            $list[] = $tmp;
        }
        $item->list = $list;
        if($type == 'cart') {
            //Tous les groupes qu'on a créé et qu'il y'a plus d'une personne
            $item->groups = Group::Where('id_create',1)->Where('visibility',true)->get()->load('users')->filter(function ($group){
                return $group->count > 1;
            });
            $item->persons = Group::Where('visibility',true)->get()->load('users')->filter(function ($group){
                return $group->count == 1;
            })->filter(function ($person) use ($item){
                return $person->users[0]->id != Auth::id() && $person->users[0]->create;
            });
            return compact('item');
        }
        else return $item;
    }

    public function getHistoryTask($type = 'cart', $download=false){
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        $item = new \stdClass();
        $id = Auth::id();
        $rejects = Auth::user()->load('reject')->reject;
        $all = Element::Where('id_user',Auth::id())->Where('date','<=',\DB::raw('now()'));
        if(!$download) $all = $all->limit(HomeController::$limit);
        $all = $all->orderBy('deadline','DESC')
            ->get()->load('task.processus.icon','task.frequence','task.detail','task.supervision','task.create','task.media','task.user','task.processus.domaine',
                'user','task.alert','task.supervision','task.escalade','media')
            ->filter(function ($element) use ($rejects){
                foreach ($rejects as $reject){
                    if($reject->type == 'task'){
                        if($reject->refus && $reject->id_task == $element->id_task) return false;
                    }elseif($reject->type == 'element'){
                        if($reject->refus && $reject->id_task == $element->id) return false;
                    }
                }
                return $element->task->visibility;
            });
        $item->head = \DB::select(\DB::raw("SELECT SUM(nombre) AS nombre, SUM(solve) AS solve, CONCAT(TRUNCATE(100*SUM(solve)/SUM(nombre),2),' %') psolve,
SUM(cannot) as cannot, CONCAT(TRUNCATE(100*SUM(cannot)/SUM(nombre),2),' %') pcannot,
SUM(hors) as hors, CONCAT(TRUNCATE(100*SUM(hors)/SUM(nombre),2),' %') phors
FROM (SELECT COUNT(d.id) nombre,SUM(if(d.resolve = TRUE,1,0)) solve, SUM(if(d.cannot = TRUE,1,0)) cannot, 
	SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN tasks t 
            ON d.id_task = t.id WHERE d.date <= now() AND t.visibility = TRUE AND d.type = 'create' AND d.id NOT IN
		  (SELECT id_task 
		  	 FROM visibility_tasks v 
		  	 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
				UNION ALL
			 SELECT e.id 
			 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
			 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND d.id_user = {$id}
			 
UNION 

SELECT COUNT(d.id) nombre,SUM(if(d.resolve = TRUE,1,0)) solve, SUM(if(d.cannot = TRUE,1,0)) cannot, 
	SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN import_tasks t 
            ON d.id_task = t.id WHERE d.date <= now() AND t.visibility = TRUE AND d.type = 'import' AND d.id NOT IN
		  (SELECT id_task 
		  	 FROM visibility_tasks v 
		  	 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
				UNION ALL
			 SELECT e.id 
			 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
			 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND d.id_user = {$id}) t"))[0];
        //On parcours l'ensemble pour extraire les différrentes tâches jusqu'au détail près
        $list = [];
        foreach ($all as $detail){
            $tmp = new \stdClass();
            $tmp->detail = $detail;
            $tmp->type = $detail->type;
            $tmp->processus = $detail->task->processus;
            $tmp->processus->fond = $detail->task->processus->fond;
            $tmp->frequence = $detail->task->frequence;
            $tmp->name = $detail->task->name;
            $tmp->comment = $detail->task->comment;
            $tmp->supervisor = $detail->task->supervision;
            $tmp->raison = $detail->comment;
            $tmp->id = $detail->id;
            $tmp->date = date('d-m-Y',strtotime($detail->date));
            $tmp->created_at = date('d-m-Y',strtotime($detail->created_at));
            $tmp->date_line = date('d-m-Y',strtotime($detail->deadline));
            $tmp->reste = $detail->reste;
            $tmp->color = $detail->color;
            $tmp->resolve = $detail->resolve;
            $list[] = $tmp;
        }
        $item->list = $list;
        if($type == 'cart') return compact('item');
        else return $item;
    }

    public function getSupervisorTask($type = 'cart'){
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        $item = new \stdClass();
        $id = Auth::id();
        $rejects = Auth::user()->load('reject')->reject;
        $all = Auth::user()->load('supervisor.task.processus.icon','supervisor.task.frequence','supervisor.user'
            ,'supervisor.task.create','supervisor.task.media','supervisor.task.create','supervisor.task.processus.domaine','supervisor.user','supervisor.task.alert',
            'supervisor.task.supervision','supervisor.task.escalade','supervisor.media')->supervisor
            ->filter(function ($item) use ($rejects){
                foreach ($rejects as $reject){
                    if($reject->type == 'task'){
                        if($reject->refus && $reject->id_task == $item->id_task) return false;
                    }elseif($reject->type == 'element'){
                        if($reject->refus && $reject->id_task == $item->id) return false;
                    }
                }
                return $item->task->visibility;
            });
        $item->head = \DB::select(\DB::raw("SELECT SUM(nombre) AS nombre, SUM(solve) AS solve, CONCAT(TRUNCATE(100*SUM(solve)/SUM(nombre),2),' %') psolve,
SUM(cannot) as cannot, CONCAT(TRUNCATE(100*SUM(cannot)/SUM(nombre),2),' %') pcannot,
SUM(hors) as hors, CONCAT(TRUNCATE(100*SUM(hors)/SUM(nombre),2),' %') phors
FROM (SELECT COUNT(d.id) nombre,SUM(if(d.resolve = TRUE,1,0)) solve, SUM(if(d.cannot = TRUE,1,0)) cannot, 
	SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN tasks t 
            ON d.id_task = t.id WHERE d.date <= now() AND t.visibility = TRUE AND d.type = 'create' AND d.id NOT IN
		  (SELECT id_task 
		  	 FROM visibility_tasks v 
		  	 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
				UNION ALL
			 SELECT e.id 
			 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
			 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND t.id_supervision = {$id}			 
UNION
SELECT COUNT(d.id) nombre,SUM(if(d.resolve = TRUE,1,0)) solve, SUM(if(d.cannot = TRUE,1,0)) cannot, 
	SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN import_tasks t 
            ON d.id_task = t.id WHERE d.date <= now() AND t.visibility = TRUE AND d.type = 'import' AND d.id NOT IN
		  (SELECT id_task 
		  	 FROM visibility_tasks v 
		  	 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
				UNION ALL
			 SELECT e.id 
			 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
			 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND t.id_supervision = {$id}) t"))[0];
        //On parcours l'ensemble pour extraire les différrentes tâches jusqu'au détail près
        $list = [];
        foreach ($all as $detail){
            $tmp = new \stdClass();
            $tmp->detail = $detail;
            $tmp->type = $detail->type;
            $tmp->processus = $detail->task->processus;
            $tmp->processus->fond = $detail->task->processus->fond;
            $tmp->frequence = $detail->task->frequence;
            $tmp->name = $detail->task->name;
            $tmp->comment = $detail->task->comment;
            $tmp->raison = $detail->comment;
            $tmp->id = $detail->id;
            $tmp->user = $detail->user;
            $tmp->date = date('d-m-Y',strtotime($detail->date));
            $tmp->created_at = date('d-m-Y',strtotime($detail->created_at));
            $tmp->date_line = date('d-m-Y',strtotime($detail->deadline));
            $tmp->reste = $detail->reste;
            $tmp->color = $detail->color;
            $list[] = $tmp;
        }
        $item->list = $list;
        if($type == 'cart') return compact('item');
        else return $item;
    }

    public function getTeamTask($type = 'cart', $download = false){
        set_time_limit(0);
        ini_set('memory_limit', '4096M');
        $item = new \stdClass();
        $rejects = Auth::user()->load('reject')->reject;
        $list_task_reject = [];
        $list_element_reject = [];
        foreach ($rejects as $reject){
            if($reject->refus && $reject->type == 'task') $list_task_reject[] = $reject->id_task;
            if($reject->refus && $reject->type == 'element') $list_element_reject[] = $reject->id_task;
        }

        $tmp = Element::Where('date','<=',\DB::raw('now()'))->orderBy('deadline','DESC')
            ->WhereNotIn('id_task',$list_task_reject)->WhereNotIn('id',$list_element_reject)
            ->WhereNotIn('id_task',Task::select('id')->Where('visibility',false)->get()->toArray());
            if($type == 'cart' && !$download) $tmp->limit(HomeController::$limit/5);
            if($type != 'cart' && !$download) $tmp = $tmp->limit(3*HomeController::$limit);
            $tmp = $tmp->get()->load('task.processus.icon','task.frequence','task.detail','user','task.contractant','task.create','task.media',
                'task.user','task.processus.domaine','task.alert','task.supervision','task.escalade','media');

            $users = AdminController::users();
        $all = $tmp->filter(function ($element) use ($users){
            foreach ($users as $user) if($element->id_user == $user->id) return true;
            return false;
        });
        $id = 0;
        foreach ($users as $user) $id .= ','.$user->id;
        $item->head = \DB::select(\DB::raw("SELECT SUM(nombre) AS nombre, SUM(solve) AS solve, CONCAT(TRUNCATE(100*SUM(solve)/SUM(nombre),2),' %') psolve,
SUM(cannot) as cannot, CONCAT(TRUNCATE(100*SUM(cannot)/SUM(nombre),2),' %') pcannot,
SUM(hors) as hors, CONCAT(TRUNCATE(100*SUM(hors)/SUM(nombre),2),' %') phors
FROM (SELECT COUNT(d.id) nombre,SUM(if(d.resolve = TRUE,1,0)) solve, SUM(if(d.cannot = TRUE,1,0)) cannot, 
	SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN tasks t 
            ON d.id_task = t.id WHERE d.date <= now() AND t.visibility = TRUE AND d.type = 'create' AND d.id NOT IN
		  (SELECT id_task 
		  	 FROM visibility_tasks v 
		  	 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
				UNION ALL
			 SELECT e.id 
			 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
			 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND d.id_user IN ({$id})			 
UNION
SELECT COUNT(d.id) nombre,SUM(if(d.resolve = TRUE,1,0)) solve, SUM(if(d.cannot = TRUE,1,0)) cannot, 
	SUM(if(ISNULL(d.date_resolve),if(CURDATE()>DATE(d.deadline),1,0),if(DATE(d.date_resolve)>DATE(d.deadline),1,0))) hors FROM detail_tasks d JOIN import_tasks t 
            ON d.id_task = t.id WHERE d.date <= now() AND t.visibility = TRUE AND d.type = 'import' AND d.id NOT IN
		  (SELECT id_task 
		  	 FROM visibility_tasks v 
		  	 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
				UNION ALL
			 SELECT e.id 
			 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
			 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND d.id_user IN ({$id})) t"))[0];
        //On parcours l'ensemble pour extraire les différrentes tâches jusqu'au détail près
        $list = [];
        foreach ($all as $detail){
            $tmp = new \stdClass();
            $tmp->detail = $detail;
            $tmp->task = $detail->task;
            $tmp->type = $detail->type;
            $tmp->media = $detail->media;
            $tmp->processus = $detail->task->processus;
            $tmp->processus->fond = $detail->task->processus->fond;
            $tmp->frequence = $detail->task->frequence;
            $tmp->name = $detail->task->name;
            $tmp->supervisor = $detail->task->supervision;
            $tmp->comment = $detail->task->comment;
            $tmp->raison = $detail->comment;
            $tmp->id = $detail->id;
            $tmp->user = $detail->user;
            $tmp->date = date('d-m-Y',strtotime($detail->date));
            $tmp->created_at = date('d-m-Y',strtotime($detail->created_at));
            $tmp->date_line = date('d-m-Y',strtotime($detail->deadline));
            $tmp->reste = $detail->reste;
            $tmp->color = $detail->color;
            $list[] = $tmp;
        }
        $item->list = $list;
        if($type == 'cart') return compact('item');
        else return $item;
    }

    public function getData(){
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        $item = new \stdClass();
        $item->user = Auth::user()->load('role.role');
        $item->secteurs = Secteur::all()->load('domaine');
        $item->users = Role::Where('name','task')->first()->load('same')->same->filter(function ($user){
            return $user->matricule != 'admin';
        });
        //Tous les groupes qu'on a créé et qu'il y'a plus d'une personne
        $item->groups = Group::Where('id_create',Auth::id())->Where('visibility',true)->get()->load('users')->filter(function ($group){
            return $group->count > 1;
        });
        //Tous les groupes singleton de la plateforme.
        $individuals = adminController::users();
        $item->persons = Group::Where('visibility',true)->get()->load('users')->filter(function ($group){
            return $group->count == 1;
        })->filter(function ($person) use ($individuals,$item){
            foreach ($individuals as $individual) if($person->users[0]->id == $individual->id) return true;
            return false;
        });
        $item->unique = !RenseignementController::contient($item->user->role,['team-task','admin-task']);
        $item->frequences = Sequence::Where('id','<>',24)->orderBy('number_day','ASC')->get();
        $item->alerts = Alert::orderBy('number','ASC')->orderBy('hour','ASC')->get();
        return compact('item');
    }

    //La fonction d'extraction de données en Excel
    public function Excel($type = 'list'){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        if($type == 'list') $tasks = $this->getTask('convert')->list;
        if($type == 'supervisor') $tasks = $this->getSupervisorTask('convert')->list;
        if($type == 'history') $tasks = $this->getHistoryTask('convert',true)->list;
        if($type == 'team') $tasks = $this->getTeamTask('convert',true)->list;
        $items = [];
        foreach ($tasks as $item){
            $status = $item->detail->cannot ? 'IMPOSSIBLE' : ($item->detail->resolve ? 'RESOLU' : 'INSTANCE');
            $supervisor = $item->detail->task->supervision != null?$item->detail->task->supervision->name:null;
            $escalade = $item->detail->task->escalade != null?$item->detail->task->escalade->name:null;
            $date_realisation = $item->detail->date_resolve !=null ? date('d-m-Y H:m',strtotime($item->detail->date_resolve)):null;
            $items[] = ['Zone'=>$item->detail->user->town,'Module'=>$item->processus->domaine->name,'Domaine'=>$item->processus->name,'Nom'=>$item->detail->task->name,
                'Responsable'=>$item->detail->user->name,'Statut'=>$status,'Retard'=>$item->reste,'Date_création'=>date('d-m-Y H:m',strtotime($item->detail->date)),
                'Durée (Jrs)'=>$item->detail->task->delai,'Date_limite'=>date('d-m-Y H:m',strtotime($item->detail->deadline)),
                'Date_alerte'=>date('d-m-Y H:m',strtotime($item->detail->date_alert)),'Superviseur'=>$supervisor,'Directeur'=>$escalade,
                'Créée par'=>$item->detail->task->create->name,'Date réalisation'=>$date_realisation,'Description tâche'=>$item->detail->task->comment,
                'Commentaire'=>$item->detail->comment];
        }
        $tasks = $items;

        return Excel::create('Tasks', function($excel) use($tasks, $type){
            if($type=='list') $title = 'Mes tâches';
            if($type == 'supervisor') $title = 'Mes tâches supervisées';
            if($type == 'history') $title = 'Mon historique';
            if($type == 'team') $title = 'My Team Task';
                $excel->sheet($title, function($sheet) use ($tasks){
                    $sheet->fromArray($tasks);
                });
        })->download('xlsx');
    }
}
