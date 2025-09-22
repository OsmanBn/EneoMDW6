<?php

namespace Modules\ToDoList\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Jobs\Urgent;
use App\Region;
use App\Role;
use App\User;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Freak\Entities\Agence;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\ToDoList\Entities\Contractant;
use Modules\ToDoList\Entities\ContractantMatching;
use Modules\ToDoList\Entities\ContractantTeam;
use Modules\ToDoList\Entities\Element;
use Modules\ToDoList\Entities\ImportTask;
use Modules\ToDoList\Entities\SequenceDate;
use Modules\ToDoList\Entities\Task;
use Modules\ToDoList\Notifications\CreateTask;

class ModuleController extends Controller
{
    use DispatchesJobs;
    private $module = "Sous-Task";
    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
        $this->middleware('auth');
    }

    //Les fonctions rattachées au module APB
    public function billingList(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
            $imports = $this->filterByRole()->Where('code','EC014')->orderBy('date_abonnement','DESC')
            ->limit(HomeController::$limit)->get()->load('region','agence','agence');
        return view('todolist::pages.modules.billing.list', compact('imports'));
    }

    public function billingCurrent(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.modules.billing.current');
    }

    public function billingResolve(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.modules.billing.resolve');
    }

    //Les fonctions secondaires
    //La fonction qui permet de voir la page d'assignation
    public function billingAssign(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.modules.billing.assign');
    }

    //L'assignation d'un contractant
    public function billingAssignTeam(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        foreach ($request->id_import as $id_import){
            $import = ImportTask::find($id_import)->load('detail');
            if(empty($import->detail)) continue;
            $deadline =  $import->current_deadline;
            while ((new \DateTime($deadline))->diff(now()->addHour(1))->format('%r%a')>-1)
                $deadline = date('Y-m-d H:i',strtotime($deadline.$import->delai.' days'));
            $date = SequenceDate::create([
                'id_frequence'=>$import->id_frequence,
                'id_task'=>$import->id,
                'date_in'=>$import->current_deadline,
                'date_out'=>$deadline
            ]);
            $user = User::find($request->id_user)->load('role.role');
            //On vérifie si l'utilisateur a l'habilitation des tâches
            if(RenseignementController::contient($user->role,['billing-task'])){
                //On identifie l'alerte
                //Si l'alerte n'existe pas.
                if($import->alert == null) $alert = null;
                else{
                    if($import->alert->number < 0) $date_alert = date('Y-m-d H:i',strtotime($date->date_in.$import->delai.' days'));
                    else $date_alert = $date->date_in;
                    $alert = date('Y-m-d',strtotime($date_alert.$import->alert->number.' days'))
                        .date(' H:i',strtotime($import->alert->hour));
                }
                //On parcourt le nombre de fois qu'on doit créer la tâche
                for ($i=0;$i<$import->count;$i++){
                    //On crée le nombre d'élément associée à la tâche
                    Element::create([
                        'id_task' => $import->id,
                        'id_user' => $user->id,
                        'id_date' => $date->id,
                        'date_alert' => $alert,
                        'date' =>$date->date_in,
                        'type'=>'import',
                        'deadline' => $deadline
                    ]);
                }
                //On met à jour la date limite
                $import->update(['current_deadline' => $date->date_out]);
                //On construit les informations pour la notification par mail
                $informations = [
                    'task' => $import,
                    'name' => $user->name,
                    'url' => url('/todolist/list')
                ];
                //On envoie le mail
                $user->notify(new CreateTask($informations, Auth::user()));
            }
        }
        return back()->with('success','Assignation réussie');
    }

    //Les fonctions rattachées au module de branchements
    public function newList(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $imports = $this->filterByRole()->Where('code','EC050')->orderBy('date_abonnement','ASC')
            ->limit(HomeController::$limit)->get()->load('region','agence','agence');
        return view('todolist::pages.modules.new.list', compact('imports'));
    }

    public function newCurrent(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.modules.new.current');
    }

    public function newResolve(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.modules.new.resolve');
    }

    public function incoherence(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $imports = $this->filterByRole()->WhereIn('id',Element::select('id_task')->Where('type','import')->get()->toArray())
            ->Where('code','EC050')->orderBy('date_abonnement','ASC')
            ->get()->load('region','dex','agence','detail.user','detail.task','contractant','agence')
            ->filter(function ($import){
                if(empty($import->contractant->toArray())) return false;
                else return $import->compteur !== null && $import->compteur !== $this->getName($import->contractant[0]) && $import->date_resiliation <= now();
            });
        return view('todolist::pages.modules.new.incoherence', compact('imports'));
    }

    //Les fonctions secondaires
    //La fonction qui permet de voir la page d'assignation
    public function newAssign(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('todolist::pages.modules.new.assign');
    }

    //L'assignation d'un contractant
    public function newAssignTeam(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        foreach ($request->id_import as $id_import){
            $import = ImportTask::find($id_import)->load('detail');
            if(empty($import->detail)) continue;
            $deadline =  $import->current_deadline;
            while ((new \DateTime($deadline))->diff(now()->addHour(1))->format('%r%a')>-1)
                $deadline = date('Y-m-d H:i',strtotime($deadline.$import->delai.' days'));
            $date = SequenceDate::create([
                'id_frequence'=>$import->id_frequence,
                'id_task'=>$import->id,
                'date_in'=>$import->current_deadline,
                'date_out'=>$deadline
            ]);
            $user = User::find($request->id_user)->load('role.role');
            //On vérifie si l'utilisateur a l'habilitation des tâches
            if(RenseignementController::contient($user->role,['new-task'])){
                //On identifie l'alerte
                //Si l'alerte n'existe pas.
                if($import->alert == null) $alert = null;
                else{
                    if($import->alert->number < 0) $date_alert = date('Y-m-d H:i',strtotime($date->date_in.$import->delai.' days'));
                    else $date_alert = $date->date_in;
                    $alert = date('Y-m-d',strtotime($date_alert.$import->alert->number.' days'))
                        .date(' H:i',strtotime($import->alert->hour));
                }
                //On parcourt le nombre de fois qu'on doit créer la tâche
                for ($i=0;$i<$import->count;$i++){
                    //On crée le nombre d'élément associée à la tâche
                    Element::create([
                        'id_task' => $import->id,
                        'id_user' => $user->id,
                        'id_date' => $date->id,
                        'date_alert' => $alert,
                        'date' =>$date->date_in,
                        'type'=>'import',
                        'deadline' => $deadline
                    ]);
                }
                //On met à jour la date limite
                $import->update(['current_deadline' => $date->date_out]);
                //On construit les informations pour la notification par mail
                $informations = [
                    'task' => $import,
                    'name' => $user->name,
                    'url' => url('/todolist/list')
                ];
                //On envoie le mail
                $user->notify(new CreateTask($informations, Auth::user()));
                //On applique dans la base de données le contractants demandé
                if($request->contract !== null && $import->name === 'PAID'){
                    $contractant = ContractantMatching::Where('id_contractant',Contractant::Where('name',$request->contract)->first()->id)
                        ->Where('id_task',$id_import)->first();
                    //Si l'affectation existe déjà, on la supprime
                    if($contractant !== null) $contractant->delete();
                    //On créé le nouveau matching
                    ContractantMatching::create(['id_contractant'=>Contractant::Where('name',$request->contract)->first()->id,
                        'id_task'=>$id_import]);
                }
            }
        }
        return back()->with('success','Assignation réussie');
    }

    //Le groupe de fonction des contractants
    //La liste des contractants
    public function contractant(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $this->filterByRole()->select('compteur')
            ->Where('code','EC050')->Where('compteur','<>',null)
            ->groupBy('compteur')->get()->toArray();
        $tmp = Contractant::select('name')->get()->toArray();
        $contractants = $this->filterContractantByRole()->WhereHas('Contractant',function ($query) use ($tmp){
            $query->WhereIn('name',$tmp);
        })->Where('visibility',true)->get()->load('region','dex','contractant');
        return view('todolist::pages.modules.new.contractant', compact('contractants'));
    }

    //La fonction qui permet de créer les contractants
    public function saveContractant(Request $request){
        $arr = array_merge($request->only('id_region','id_dex','id_contractant','nombre'),['id_user'=>Auth::id()]);
        ContractantTeam::create($arr);
        return back()->with('success','Contractant créé');
    }

    public function updateContractant(Request $request){
        $contractant = ContractantTeam::find($request->id);
        $contractant->update(['nombre'=>$request->name]);
        return back();
    }

    public function deleteContractant(Request $request){
        $contractant = ContractantTeam::find($request->id);
        $contractant->update(['visibility'=>false]);
        return back();
    }

    //La fonction annexe des contractants
    public function contractantdata(){
        $item = new \stdClass();
        $item->user = Auth::user()->load('role');
        $item->regions = Region::all()->load('dex');
        $item->dexes = Dex::all()->load('region');
        $item->contractants = Contractant::all();
        return compact('item');
    }

    //Les fonctions annexes
    //La fonction principale de filtre des différents modules
    private function filterByRole()
    {
        $result = ImportTask::With('User');
        return $this->ByRole($result);
    }

    private function filterContractantByRole(){
        $result = ContractantTeam::With('User');
        return $this->ByRole($result);
    }

    private function ByRole($result){
        $user = Auth::user()->load('role');
        if(RenseignementController::contient($user->role,['admin','nation-task']))return $result;
        else{
            if(RenseignementController::contient($user->role,['region-task']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return $result->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['dex-task']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return $result->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['agence-task']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return $result->whereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return $result->Where('id',0);
        }
    }
    //La fonction de retour des données
    public function data($module){
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        $item = new \stdClass();
        $item->user = Auth::user()->load('role');
        $item->regions = Region::all()->load('dex','agence');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region','agence');
        $item->agences = Agence::orderBy('name','ASC')->get()->load('region','dex');
        $query = $this->filterByRole()->select(\DB::raw('*, false as tink'))->limit(HomeController::$limit)
        ->WhereNotIn('id',Element::select('id_task')->Where('type','import')->get()->toArray());
            if($module == 'new')$item->imports = $query->Where('code','EC050')->orderBy('date_abonnement','ASC');
            if($module == 'billing')$item->imports = $query->where('code','EC014')->Where('type_compteur','POSTPAID')
                ->orderBy('date_abonnement','DESC');
            if($module == 'inactive')$item->imports = $query->Where('code','EC028')->orderBy('date_resiliation','DESC');
            if($module == 'without')$item->imports = $query->where('code','EC020')->orderBy('date_abonnement','ASC');
            if($module == 'connection')$item->imports = $query->Where('code','EC011')->orderBy('date_abonnement','DESC');
            if($module == 'subscription')$item->imports = $query->Where('code','EC040')->orderBy('date_abonnement','ASC');
            if($module == 'claim')$item->imports = $query->Where(function ($query){
                $query->Where('code','ZQ003')->orWhere('code','ZQ004');
            })->orderBy('date_abonnement','DESC');
        $item->statuts = $this->filterByRole()->select('name')->Where('code','EC050')->groupBy('name')->get();
        $item->imports = $item->imports->get()->load('region','dex','agence');
        $own = $item->user->load('role.role');
        //On retourne uniquement nos collaborateurs
        $item->users = Role::Where('name',$module.'-task')->first()->load('same.role.role')->same;
        for ($i = 0; $i<count($item->users);$i++){
            $item->users[$i]->count = Element::Where('id_user',$item->users[$i])->Where('resolve',false)
                ->Where('cannot',false)->Where('type','import')->count();
        }
        $item->users = $item->users->filter(function ($user) use ($own): bool{
            if($own->id == $user->id) return false;
            if(RenseignementController::contient($own->role,['admin','nation-task'])) return true;
            if(RenseignementController::contient($own->role,['region-task'])){
                if(RenseignementController::contient($user->role,['region-task'])) return $own->town == $user->town;
                if(RenseignementController::contient($user->role,['dex-task'])) return $own->town == Region::find(Dex::Where('name',$user->town)->first()->id_region)->name;
                if(RenseignementController::contient($user->role,['agence-task'])) return $own->town == Region::Where('name',
                        Agence::Where('name',$user->town)->first()->nom_region)->first()->name;
            }
            if(RenseignementController::contient($own->role,['dex-task'])){
                if(RenseignementController::contient($user->role,['dex-task'])) return $own->town == $user->town;
                if(RenseignementController::contient($user->role,['agence-task'])) return $own->town == Dex::Where('name',
                        Agence::Where('name',$user->town)->first()->nom_dex)->first()->name;
            }
            if(RenseignementController::contient($own->role,['agence-task']))if(RenseignementController::contient($user->role,['agence-task'])) return $own->town == $user->town;
            return false;
        })->load('role.role');
        $item->user->count = Element::Where('id_user',Auth::id())->Where('resolve',false)
            ->Where('cannot',false)->Where('type','import')->count();
        $zone = "";
        if(RenseignementController::contient($own->role,['admin','nation-task']))$zone = "";
        if(RenseignementController::contient($own->role,['region-task']))$zone = " AND id_region = ".Region::Where('name',Auth::user()->town)->first()->id;
        if(RenseignementController::contient($own->role,['dex-task']))$zone = " AND id_dex = ".Dex::Where('name',Auth::user()->town)->first()->id;
        if(RenseignementController::contient($own->role,['agence-task']))$zone = " AND id_agence = ".Agence::Where('name',Auth::user()->town)->first()->id;
        $item->contracts = \DB::select(\DB::raw("SELECT i.compteur AS name, SUM(i.nombre) AS nombre, if(ISNULL(SUM(t.nombre)),0,SUM(t.nombre)) AS equipe
                                                    FROM 
                                                    (SELECT id_region, id_dex, compteur, COUNT(id) AS nombre
                                                    FROM `import_tasks` 
                                                    WHERE code = 'EC050' AND !ISNULL(compteur) {$zone}
                                                    GROUP BY id_region, id_dex, compteur
                                                    ORDER BY COUNT(id) DESC
                                                    )  i 
                                                    LEFT JOIN
                                                    (SELECT id_region, id_dex, NAME, nombre
                                                    FROM `contractant_team_tasks` tt JOIN `contractant_tasks` t ON tt.id_contractant = t.id) t
                                                    ON i.id_region = t.id_region AND i.id_dex = t.id_dex AND i.compteur = t.name
                                                    GROUP BY i.compteur
                                                    ORDER BY SUM(i.nombre) DESC"));
        $item->moments = ImportTask::select('moment as name')->GroupBy('moment')->get();
        return compact('item');
    }
    //La fonction qui renvoie toutes les tâches en cours du module
    public function getCurrentTask($module, $boolean){
        set_time_limit(0);
        ini_set('memory_limit', '4096M');
        $item = new \stdClass();
        $item->user = Auth::user();
        //On sort tous les éléments qui sont en cours et possible à résoudre dont la date de traitement est arrivée et on ordonne par dela le plus proche
        $tmp = Element::Where('date','<=',\DB::raw('now()'))->Where('type','import')->orderBy('deadline','ASC');
        if($boolean === 'true') $tmp->Where(function ($query){
            $query->Where('resolve',true)->orWhere('cannot',true);
        });
        else $tmp->Where('resolve',false)->Where('cannot',false);
        //On exporte les identificiants des modules et on trie suivant le module
        $query = ImportTask::select('id');
        $type = "";
        if($module == 'new'){
            $query->Where('code','EC050');
            $type = "'EC050'";
        }
        if($module == 'billing'){
            $query->where('code','EC014')->Where('type_compteur','POSTPAID');
            $type = "'EC014'";
        }
        if($module == 'inactive'){
            $query->Where('code','EC028');
            $type = "'EC028'";
        }
        if($module == 'without'){
            $query->where('code','EC020');
            $type = "'EC020'";
        }
        if($module == 'connection'){
            $query->Where('code','EC011');
            $type = "'EC011'";
        }
        if($module == 'subscription'){
            $query->Where('code','EC040');
            $type = "'EC040'";
        }
        if($module == 'claim'){
            $query->Where(function ($query){
                $query->Where('code','ZQ003')->orWhere('code','ZQ004');
            });
            $type = "'ZQ003','ZQ003'";
        }
        //On ressort tous les utilisateurs qui sont en dessous de nous
        $users = AdminController::users();
        $id = 0;
        $id_list = [];
        //On extrait les identifiants de ces utilisateurs
        foreach ($users as $user){
            $id .= ','.$user->id;
            $id_list[] = $user->id;
        }
        $all = $tmp->WhereIn('id_task',$query->get()->toArray())->WhereIn('id_user',$id_list)->get()
            ->load('task.processus.icon','task','task.detail','task.region','task.agence','task.dex','task.contractant','task.create','task.media','media');
        $item->head = \DB::select(\DB::raw("SELECT SUM(nombre) AS nombre, SUM(solve) AS solve, CONCAT(TRUNCATE(100*SUM(solve)/SUM(nombre),2),' %') psolve,
            SUM(cannot) as cannot, CONCAT(TRUNCATE(100*SUM(cannot)/SUM(nombre),2),' %') pcannot, SUM(oday) as oday,
            SUM(hors) as hors, CONCAT(TRUNCATE(100*SUM(hors)/SUM(nombre),2),' %') phors
            FROM (SELECT COUNT(d.id) nombre,SUM(if(d.resolve = TRUE,1,0)) solve, SUM(if(d.cannot = TRUE,1,0)) cannot, SUM(if(CURDATE()=DATE(d.deadline),1,0)) oday,
                SUM(if(if(ISNULL(date_resolve),CURDATE(),DATE(d.date_resolve))> DATE(d.deadline),1,0)) hors FROM detail_tasks d JOIN import_tasks t 
            ON d.id_task = t.id WHERE d.date <= now() AND t.visibility = TRUE AND d.type = 'import' AND t.code IN ({$type}) AND d.id NOT IN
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
            $tmp->type = $detail->type;
            $tmp->task = $detail->task;
            $tmp->processus = $detail->task->processus;
            $tmp->processus->fond = $detail->task->processus->fond;
            $tmp->name = $detail->task->name;
            $tmp->supervisor = $detail->task->supervision;
            $tmp->comment = $detail->task->comment;
            $tmp->raison = $detail->comment;
            $tmp->id = $detail->id;
            $tmp->user = $detail->user;
            $tmp->date = date('d-m-Y',strtotime($detail->date));
            $tmp->created_at = date('d-m-Y',strtotime($detail->created_at));
            $tmp->updated_at = date('d-m-Y',strtotime($detail->updated_at));
            $tmp->date_line = date('d-m-Y',strtotime($detail->deadline));
            $tmp->reste = $detail->reste;
            $tmp->color = $detail->color;
            $list[] = $tmp;
        }
        $item->list = $list;
        return compact('item');
    }

    //La fonction d'extraction de données en Excel
    public function Excel($type){
        //On crée l'object porteur
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $current = $this->filterByRole()->WhereNotIn('id',Element::select('id_task')->Where('type','import')->get()->toArray());
        $assign = $this->filterByRole()->WhereIn('id',Element::select('id_task')->Where('type','import')->Where('resolve',false)->Where('cannot',false)->get()->toArray());
        $resolve = $this->filterByRole()->WhereIn('id',Element::select('id_task')->Where('type','import')
            ->Where(function ($query){$query->Where('resolve',true)->orWhere('cannot',true);})->get()->toArray());
        if($type=='billing'){
            //On créé la requête et les exporter
            $data->current = $this->arr_billing($current->where('code','EC014')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()
                ->load('region','dex','agence','detail.user','detail.task','contractant','agence'),'instance');
            $data->assign = $this->arr_billing($assign->where('code','EC014')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()
                ->load('region','dex','agence','detail.user','detail.task','contractant','agence'),'assign');
            $data->resolve = $this->arr_billing($resolve->where('code','EC014')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()
                ->load('region','dex','agence','detail.user','detail.task','contractant','agence'),'resolve');
        }
        if($type=='inactive'){
            //On créé la requête et les exporter
            $data->current = $this->arr_inactivation($current->Where('code','EC028')->orderBy('date_resiliation','DESC')->get()->load('agence'));
        }
        if($type=='without'){
            //On créé la requête et les exporter
            $data->current = $this->arr_without($current->where('code','EC020')->orderBy('date_abonnement','ASC')->get()->load('agence'));
        }
        if($type=='connection'){
            //On créé la requête et les exporter
            $data->current = $this->arr_connection($current->Where('code','EC011')->orderBy('date_abonnement','DESC')->get()->load('agence'));
        }
        if($type=='subscription'){
            //On créé la requête et les exporter
            $data->current = $this->arr_subscription($current->Where('code','EC040')->orderBy('date_abonnement','ASC')->get()->load('agence'));
        }
        if($type=='claim'){
            //On créé la requête et les exporter
            $data->current = $this->arr_claim($current->Where(function ($query){
                $query->Where('code','ZQ003')->orWhere('code','ZQ004');
            })->orderBy('date_abonnement','DESC')->get()->load('agence'));
        }
        if($type=='new'){
            //On créé la requête et les exporter
            $data->current = $this->arr_new($current->Where('code','EC050')->orderBy('date_abonnement','DESC')->get()
                ->load('region','dex','agence','agence'),'instance');
            $data->assign = $this->arr_new($assign->Where('code','EC050')->orderBy('date_abonnement','DESC')->get()
                ->load('region','dex','agence','detail.user','detail.task','contractant','agence'),'assign');
            $data->resolve = $this->arr_new($resolve->Where('code','EC050')->orderBy('date_abonnement','DESC')->get()
                ->load('region','dex','agence','detail.user','detail.task','contractant','agence'),'resolve');
        }
        return Excel::create('Monitoring', function($excel) use ($data) {
            $excel->sheet('Non Assignées', function($sheet) use ($data){
                $sheet->fromArray($data->current);
            });
            $excel->sheet('Assignées', function($sheet) use ($data){
                $sheet->fromArray($data->assign);
            });
            $excel->sheet('Résolues', function($sheet) use ($data){
                $sheet->fromArray($data->resolve);
            });
        })->download('xlsx');
    }

    //L'Array de APB
    private function arr_billing($items,$type):array {
        $tmp = [];
        if($type == 'instance')
            foreach ($items as $item){
                $tmp[] = [
                    'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Contrat'=>$item->contrat,
                    'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->name,'Nom client'=>$item->cust_name,
                    'GPS'=>$item->gps, 'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                    'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment
                ];
            }
        if($type == 'assign')
            foreach ($items as $item){
                $tmp[] = [
                    'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Contrat'=>$item->contrat,
                    'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->name,'Nom client'=>$item->cust_name,
                    'Responsable'=>empty($item->detail->toArray())?null:$this->getName($item->detail[0]->user),
                    'Date assignation'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->created_at)), 'Retard'=>empty($item->detail->toArray())?null:$item->detail[0]->reste,
                    'Date limite'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->deadline)),
                    'GPS'=>$item->gps, 'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                    'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment
                ];
            }
        if($type == 'resolve')
            foreach ($items as $item){
                $tmp[] = [
                    'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Contrat'=>$item->contrat,
                    'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->name,'Nom client'=>$item->cust_name,
                    'Responsable'=>empty($item->detail->toArray())?null:$this->getName($item->detail[0]->user),
                    'Date assignation'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->created_at)), 'Retard'=>empty($item->detail->toArray())?null:$item->detail[0]->reste,
                    'Date limite'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->deadline)),
                    'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                    'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment
                ];
            }
        return $tmp;
    }

    //L'Array des Inactivations In Process
    private function arr_inactivation($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Date de résiliation'=>$item->date_resiliation,'Statut'=>$item->name,
                'Nom client'=>$item->cust_name,'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,
                'Date installation'=>$item->date_compteur,'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment
            ];
        }
        return $tmp;
    }

    //L'Array des Customers Without Meter
    private function arr_without($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->name,'Nom client'=>$item->cust_name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Ancien Compteur'=>$item->compteur,'Date dépose'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment
            ];
        }
        return $tmp;
    }

    //L'Array des Pendings Connection
    private function arr_connection($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->name,'Nom client'=>$item->cust_name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment
            ];
        }
        return $tmp;
    }

    //L'Array des Pendings Subscription
    private function arr_subscription($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Work request'=>$item->work_request,
                'Date Paiement'=>$item->date_abonnement,'Dernière MAJ'=>$item->date_resiliation,'Statut'=>$item->name,
                'Nom client'=>$item->cust_name,'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Type compteur'=>$item->type_compteur,
                'Ancienneté'=>$item->moment
            ];
        }
        return $tmp;
    }

    //L'Array des réclamations
    private function arr_claim($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Contrat'=>$item->contrat,
                'Date'=>$item->date_abonnement,'Statut'=>$item->name,'Type Complaint'=>$item->type_complaint,
                'Numéro réclamation'=>$item->num_os,'Numéro Facture'=>$item->bill_no!=0?$item->bill_no:'','Nom client'=>$item->cust_name,'GPS'=>$item->gps,
                'Cycle'=>$item->cycle,'Compteur'=>$item->compteur, 'Date installation'=>$item->date_compteur,'Type compteur'=>$item->type_compteur,
                'Ancienneté'=>$item->moment,'Commentaire'=>$item->comment
            ];
        }
        return $tmp;
    }

    //L'Array des new Connection
    private function arr_new($items,$type):array {
        $tmp = [];
        if($type == 'instance')
            foreach ($items as $item){
                $tmp[] = [
                    'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Work request'=>$item->work_request,
                    'Numéro OS'=>$item->num_os,'Date Paiement'=>$item->date_abonnement,'Statut'=>$item->name,
                    'Nom client'=>$item->cust_name,'GPS'=>$item->gps, 'Contractant'=>$item->compteur,'Date assignation Contractant'=>$item->date_resiliation,
                    'Type branchement'=>$item->type_complaint,'Téléphone'=>$item->comment,'Ancienneté'=>$item->moment
                ];
            }
        if($type == 'assign')
                foreach ($items as $item){
                $tmp[] = [
                    'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Work request'=>$item->work_request,
                    'Numéro OS'=>$item->num_os,'Date Paiement'=>$item->date_abonnement,'Statut'=>$item->name,'Responsable'=>empty($item->detail->toArray())?null:$this->getName($item->detail[0]->user),
                    'Date assignation'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->created_at)), 'Retard'=>empty($item->detail->toArray())?null:$item->detail[0]->reste,
                    'Date limite'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->deadline)),'Nom client'=>$item->cust_name,'GPS'=>$item->gps,
                    'Contractant'=>$item->compteur,'Contractant Proposé'=>empty($item->contractant->toArray())?null:$this->getName($item->contractant[0]),
                    'Date assignation Contractant'=>$item->date_resiliation,'Type branchement'=>$item->type_complaint,'Téléphone'=>$item->comment,'Ancienneté'=>$item->moment
                ];
            }
        if($type == 'resolve')
            foreach ($items as $item){
                $tmp[] = [
                    'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),'Work request'=>$item->work_request,
                    'Numéro OS'=>$item->num_os,'Date Paiement'=>$item->date_abonnement,'Statut'=>$item->name,'Responsable'=>empty($item->detail->toArray())?null:$this->getName($item->detail[0]->user),
                    'Date assignation'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->created_at)), 'Retard'=>empty($item->detail->toArray())?null:$item->detail[0]->reste,
                    'Date limite'=>empty($item->detail->toArray())?null:date('d-m-Y',strtotime($item->detail[0]->deadline)),'Nom client'=>$item->cust_name,'GPS'=>$item->gps,
                    'Contractant'=>$item->compteur,'Contractant Proposé'=>empty($item->contractant->toArray())?null:$this->getName($item->contractant[0]),
                    'Date assignation Contractant'=>$item->date_resiliation,'Type branchement'=>$item->type_complaint,'Téléphone'=>$item->comment,'Ancienneté'=>$item->moment
                ];
            }
        return $tmp;
    }

    //On retourne le nom d'un object
    private function getName($item){
        if($item === null) return '';
        return $item->name;
    }

}
