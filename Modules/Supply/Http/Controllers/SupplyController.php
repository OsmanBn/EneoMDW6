<?php

namespace Modules\Supply\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Jobs\Urgent;
use App\Module;
use App\Region;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Freak\Entities\ExtraUser;
use Modules\Supply\Entities\BuyerSupply;
use Modules\Supply\Entities\DirectionSupply;
use Modules\Supply\Entities\HistoryStatutSupply;
use Modules\Supply\Entities\HistorySupply;
use Modules\Supply\Entities\ReplySupply;
use Modules\Supply\Entities\StatutSupply;
use Modules\Supply\Entities\Supply;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Rap2hpoutre\FastExcel\FastExcel;

class SupplyController extends Controller
{
    use DispatchesJobs;
    private $module = "Supply";
    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
        $this->middleware('auth');
    }
    //Ajouter les informations complémentaires à l'utilisateur
    public static function addRole($user){
        $user = $user->load('role');
        if(RenseignementController::contient($user->role,['admin'])) $hab="admin";
        else if(RenseignementController::contient($user->role,['nation-supply'])) $hab="nation-supply";
        else if(RenseignementController::contient($user->role,['region-supply'])) $hab="region-supply";
        else if(RenseignementController::contient($user->role,['dex-supply'])) $hab="dex-supply";

        if(RenseignementController::contient($user->role,['leader-supply'])) $role="leader-supply";
        else if(RenseignementController::contient($user->role,['dispach-supply'])) $role="dispach-supply";
        else if(RenseignementController::contient($user->role,['buyer-supply'])) $role="buyer-supply";
        else if(RenseignementController::contient($user->role,['initiator-supply'])) $role="initiator-supply";
        else $role="read-supply";
        $user->profil = $role;
        $user->hab = $hab;
        return $user;
    }

    //Obtention de données
    public function getData(Request $request){
        $item = new \stdClass();
        $item->user = self::addRole(Auth::user()->load('extra'));
        $item->directions = $this->myDirection()->get()->load('supplies','children','parent','responsable');
        $item->regions = Region::all()->load('dex');
        $item->statuts = StatutSupply::all();
        $item->dexes = Dex::all()->load('region');
        $item->buyers = BuyerSupply::Where('visibility',true)->get()->load('supplies','responsable');
        if($request->type == 'assign') return $this->getDataAssign($item);
        if($request->type == 'relaunch') return $this->getDataRelaunch($item);
        return compact('item');
    }

    private function getDataAssign($item){
        $item->supplies = $this->filterByRole()->Where('id_buyer',0)->where('visibility',true)->Where('resolve',false)->Where('reply',false)
            ->select(DB::raw('*, false as tink'))->get()->load('buyer','region','dex','direction','statut','user');
        return compact('item');
    }

    private function getDataRelaunch($item){
        $item->supplies = $this->filterByRole()->Where('id_buyer','<>',0)->where('visibility',true)->Where('resolve',false)->Where('reply',false)
            ->select(DB::raw('*, false as tink'))->get()->load('buyer','region','dex','direction','statut','user');
        return compact('item');
    }

    public static function myDirection(){
        $user = Auth::user();
        $items = DirectionSupply::Where('visibility',true);
        if(RenseignementController::contient($user->load('role')->role,['admin'])) return $items;
        if(RenseignementController::contient($user->load('role')->role,['initiator-supply'])){
            $directions = DirectionSupply::find(ExtraUser::Where('id_module',Module::Where('name','supply')->first()->id)
                ->Where('id_user',Auth::id())->select('param')->get())->load('children');
            if(!empty($directions)) {
                $arr = [];
                foreach ($directions as $direction) {
                    $arr = array_merge($arr, self::children($direction));
                }
                $items->WhereIn('id',$arr);
            }else $items->WhereIn('id',0);
        }
        return $items;
    }

    //La liste des appels d'offre
    public function list(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $supplies = $this->filterByDirection()->Where('resolve',false)->Where('reply',false)
            ->get()->load('buyer','region','dex','direction','statut','user','media');
        $assign = $this->filterByDirection()->Where('resolve',false)->Where('reply',false)->Where('id_buyer',0)->count();
        $relaunch = $this->filterByDirection()->Where('resolve',false)->Where('reply',false)->Where('id_buyer','<>',0)->count();
        return view('supply::pages.list',compact('supplies','assign','relaunch'));
    }

    //La liste des appels d'offre de leader
    public function leader(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $supplies = $this->filterByDirection()->WhereIn('id_buyer',BuyerSupply::select('id')->WhereIn('id',ExtraUser::Where('id_module',
            Module::Where('name','supply')->first()->id)->Where('id_user',Auth::id())->select('param')->get()))
            ->Where('resolve',false)->Where('reply',false)
            ->get()->load('buyer','region','dex','direction','statut','user','media');
        return view('supply::pages.leader',compact('supplies'));
    }

    //La liste des appels d'offre incomplet
    public function incomplete(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $supplies = $this->filterByDirection()->Where('resolve',false)->Where('reply',true)
            ->get()->load('buyer','region','dex','direction','statut','user','refus','media');
        return view('supply::pages.incomplet',compact('supplies'));
    }

    //La liste de tous les appels d'offre rejecté
    public function reject(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $supplies = $this->filterByDirection()->Where('resolve',false)->Where('reply',true)->Where('begin_date','<>',null)
            ->get()->load('buyer','region','dex','direction','statut','user','media');
        return view('supply::pages.reject',compact('supplies'));
    }

    //La liste des appels d'offre resolus
    public function resolve(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $supplies = $this->filterByDirection()->Where('resolve',true)
            ->get()->load('buyer','region','dex','direction','statut','user','refus','media');
        return view('supply::pages.resolve',compact('supplies'));
    }

    //Ouvrir une page pour un nouvel appel d'offre
    public function create(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('supply::pages.create');
    }

    //On modifie un Appel d'offre
    public function modify($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $supply = Supply::find($id)->load('buyer','region','dex','direction','statut','user','refus','media');
        return view('supply::pages.modify',compact('supply'));
    }

    //On complète les informations sur l'appel d'offre
    public function complete($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $supply = Supply::find($id)->load('buyer','region','dex','direction','statut','user','refus','media');
        return view('supply::pages.complete',compact('supply'));
    }

    //La page d'assigner des appels d'offre aux acheteurs
    public function assign(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('supply::pages.assign');
    }

    //La page de relance des appels d'offre aux acheteurs
    public function relaunch(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('supply::pages.relaunch');
    }

    //Assigner des appels d'offre aux acheteurs
    public function assignUp(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $this->dispatch((new Urgent(null,'assign-supply',$request->id_buyer,$request->count))->onQueue('high'));
        foreach ($request->id_supply as $id_supply){
            $supply = Supply::find($id_supply);
            if($supply->id_buyer != 0) continue;
            $supply->update(['id_buyer'=>$request->id_buyer]);
        }
        return back()->with('success','assignation réussie');
    }

    //Assigner des appels d'offre aux acheteurs
    public function relaunchUp(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $this->dispatch((new Urgent($request->id_supply,'relaunch-supply',$request->id_buyer,null,null,
            null,$request->comment))->onQueue('high'));
        return back()->with('success','relance réussie');
    }

    //Assigner des appels d'offre aux acheteurs
    public function completeUp(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge($request->only('id_statut','analyse_date','buyer_date','cadrage_date','mount_date','sign_date','valid_date','approve_date',
                'launch_date','receive_date','assign_date','end_date','comment','prev','actual','next','resolve','reply'));
        $supply = Supply::find($request->id);
        $supply->update($arr);
        //On historise les différents statuts
        $arr = array_merge(['id_user'=>Auth::id(),'id_supply'=>$supply->id],$request->only('id_statut'));
        HistoryStatutSupply::create($arr);
        $this->history($supply->id);
        RenseignementController::saveFile($request,$supply->id,Module::Where('name','supply')->first()->id,'Supply');
        //En cas de refus
        if($request->reply){
            //On insère le refus dans la base de données
            //On verifie si la mise à jour n'existe pas
            $reply = ReplySupply::Where('id_supply',$supply->id)->Where('reply',false)->first();
            if($reply == null)ReplySupply::create(['id_supply'=>$supply->id,'id_user'=>Auth::id(),'comment'=>$request->detail]);
            else $reply->update(['id_user'=>Auth::id(),'comment'=>$request->detail]);
            //On envoie le mail aux directions avec la personne en copie pour leur informer les responsables de l'unité la raison du refus
            $this->dispatch((new Urgent($supply->load('direction.responsable','statut'),'reply-supply',
                null,null,null,null,$request->detail))->onQueue('high'));
        }
        return back()->with('success','assignation réussie');
    }

    //Désassigner un appel d'offre à un acheteur
    public function remove(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $supply = Supply::find($request->id);
        $supply->update(['id_buyer'=>0]);
        $this->history($supply->id);
        return back()->with('success','Désassignation réussite');
    }

    //Créer un appel d'offre
    public function save(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $prev = null;
        $actual = null;
        $next = null;
        $reply = false;
        if($request->begin_date != null){
            $actual = 'begin_date';
            $prev = 'begin_date';
            $next = 'analyze_prev_date';
        }else{
            $next = 'begin_date';
            $reply = true;
        }
        $arr = array_merge(['created_by'=>Auth::id(),'prev'=>$prev,'actual'=>$actual,'next'=>$next,'reply'=>$reply],
            $request->only('id_region','id_dex','id_direction','name','invest','code','chief','id_statut','begin_date',
                'description','comment'));
        $supply = Supply::create($arr);
        $this->prevDate($supply->id,$request->begin_date);
        //On historise les différents statuts
        $arr = array_merge(['id_user'=>Auth::id(),'id_supply'=>$supply->id],$request->only('id_statut'));
        HistoryStatutSupply::create($arr);
        //On historise la transaction
        $this->history($supply->id);
        RenseignementController::saveFile($request,$supply->id,Module::Where('name','supply')->first()->id,'Supply');
        //On estime toutes les dates après que la date begin_date existe
        $this->prevDate($supply->id,$request->begin_date);
        //On envoie les mails en cas de documents attaché
        if($request->begin_date != null)$this->dispatch((new Urgent($supply->load('direction'),'create-supply'))->onQueue('high'));
        return back()->with('success',"La création d'un appel d'offre réussie");
    }

    //La modification d'un appel d'offre
    public function edit(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $supply = Supply::find($request->id);
        $next = $supply->next;
        $reply = $supply->reply;
        if($request->begin_date == null){
            $next = 'begin_date';
            $reply = true;
        }
        if($request->mail) $reply = false;
        $arr = array_merge(['next'=>$next,'reply'=>$reply],
            $request->only('id_region','id_dex','id_direction','name','invest','code','chief','id_statut','begin_date',
                'description','comment'));
        if($request->begin_date != $supply->begin_date){
            //On envoie les mails en cas de documents attaché
            $this->dispatch((new Urgent($supply->load('direction'),'create-supply'))->onQueue('high'));
            //On estime toutes les dates après que la date begin_date existe
            if($request->begin_date != $supply->begin_date)$this->prevDate($supply->id,$request->begin_date);
        }
        //On fait la mise à jour des autres données
        $supply->update($arr);
        //On historise les différents statuts
        $arr = array_merge(['id_user'=>Auth::id(),'id_supply'=>$supply->id],$request->only('id_statut'));
        HistoryStatutSupply::create($arr);
        //On attache les documents
        RenseignementController::saveFile($request,$supply->id,Module::Where('name','supply')->first()->id,'Supply');
        //On historise la transaction
        $this->history($supply->id);
        //En cas de résolution de motif de refus
        if($request->mail){
            //On met à jour le motif de refus
            //On verifie si la mise à jour n'existe pas
            $reply = ReplySupply::Where('id_supply',$supply->id)->Where('reply',false)->first();
            $reply->update(['comment'=>$request->detail,'reply'=>true]);
            //On envoie le mail à l'acheteur pour lui dire que le refus est corrigé
            $this->dispatch((new Urgent($supply->load('buyer','statut'),'mail-reply-supply',
                null,null,null,null,$request->detail))->onQueue('high'));
        }
        return back()->with('success',"La modification d'un appel d'offre réussie");
    }

    //Fonctions annexes
    //La fonction qui permet de remplir les informations d'historisation
    private function history($id){
        $supply = Supply::find($id);
        $arr = array_merge(['updated_by'=>Auth::id(),'id_supply'=>$id],$supply->only('name','id_region','id_dex','id_direction','invest','code','chief','id_statut','id_buyer','begin_date','analyze_date','buyer_date','cadrage_date',
            'mount_date','sign_date','valid_date','approve_date','launch_date','receive_date','assign_date','end_date','analyze_prev_date','buyer_prev_date','cadrage_prev_date',
            'mount_prev_date','sign_prev_date','valid_prev_date','approve_prev_date','launch_prev_date','receive_prev_date','assign_prev_date','end_prev_date',
            'created_by','description','comment','resolve','visibility'));
        HistorySupply::create($arr);
    }
    //La fonction qui permet d'ajouter toutes les dates prévisionnelles d'échéances
    private function prevDate($id,$begin_date){
        if($begin_date == null) return;
        $analyze_prev_date = date('Y-m-d',strtotime($begin_date.' 1 days'));
        $buyer_prev_date = date('Y-m-d',strtotime($begin_date.' 1 days'));
        $cadrage_prev_date = date('Y-m-d',strtotime($begin_date.' 5 days'));
        $mount_prev_date = date('Y-m-d',strtotime($begin_date.' 10 days'));
        $sign_prev_date = date('Y-m-d',strtotime($begin_date.' 11 days'));
        $valid_prev_date = date('Y-m-d',strtotime($begin_date.' 11 days'));
        $approve_prev_date = date('Y-m-d',strtotime($begin_date.' 12 days'));
        $launch_prev_date = date('Y-m-d',strtotime($begin_date.' 13 days'));
        $receive_prev_date = date('Y-m-d',strtotime($begin_date.' 28 days'));
        $assign_prev_date = date('Y-m-d',strtotime($begin_date.' 53 days'));
        $end_prev_date = date('Y-m-d',strtotime($begin_date.' 54 days'));

        $supply = Supply::find($id);
        $supply->update(['analyze_prev_date'=>$analyze_prev_date,'buyer_prev_date'=>$buyer_prev_date,'cadrage_prev_date'=>$cadrage_prev_date,
            'mount_prev_date'=>$mount_prev_date,'sign_prev_date'=>$sign_prev_date,'valid_prev_date'=>$valid_prev_date,'approve_prev_date'=>$approve_prev_date,
            'launch_prev_date'=>$launch_prev_date,'receive_prev_date'=>$receive_prev_date,'assign_prev_date'=>$assign_prev_date,'end_prev_date'=>$end_prev_date]);
        return;
    }
    //La fonction qui permet de filtrer le rôle ou le niveau d'habilitation de l'utilisateur
    private function filterByRole()
    {
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-supply']))return Supply::Where('visibility',true);
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-supply']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Supply::Where('visibility',true)->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-supply']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return Supply::Where('visibility',true)->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return Supply::find(0);
        }
    }
    //La fonction qui permet de filtrer la direction de l'utilisateur
    private function filterByDirection(){
        $user = Auth::user();
        $result = $this->filterByRole();
        if(RenseignementController::contient($user->load('role')->role,['admin'])) return $result;
        if(RenseignementController::contient($user->load('role')->role,['initiator-supply'])){
            $directions = DirectionSupply::find(ExtraUser::Where('id_module',Module::Where('name','supply')->first()->id)
                ->Where('id_user',Auth::id())->select('param')->get())->load('children');
            if(!empty($directions)){
                $arr = [];
                foreach ($directions as $direction){
                    $arr = array_merge($arr,$this->children($direction));
                }
                $result->WhereIn('id_direction',$arr);
            }
        }elseif (RenseignementController::contient($user->load('role')->role,['buyer-supply'])){
            $result->WhereIn('id_buyer',BuyerSupply::select('id')->WhereIn('id',ExtraUser::Where('id_module',
                Module::Where('name','supply')->first()->id)->Where('id_user',Auth::id())->select('param')->get()));

        }
        return $result;
    }
    //Retourner tous les id des enfants rattachés à un parent donné
    private static function children($parent){
        $id = [$parent->id];
        if(!$parent->load('children')->children->isEmpty())
        foreach ($parent->load('children')->children as $child){
            $id = array_merge($id,self::children($child));
        }
        return $id;
    }
    //La fonction qui permet de vérifier si le code investissement existe déjà
    public function getCode(Request $request){
        $item = Supply::Where('code','LIKE','%'.$request->code.'%')->orderBy('id','DESC')->first();
        return compact('item');
    }
    //Une fonctionq qui permet de retourner le nom d'une extension si elle existe
    private function getName($item){
        if($item == null) return null;
        return $item->name;
    }
    //Fonction pour exporter en fichier excel
    public function Excel($type){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $query = $this->filterByDirection();
        if($type=='leader') $query->WhereIn('id_buyer',BuyerSupply::select('id')->WhereIn('id',ExtraUser::Where('id_module',
            Module::Where('name','supply')->first()->id)->Where('id_user',Auth::id())->select('param')->get()))
            ->Where('resolve',false)->Where('reply',false);
        elseif($type=='incomplet') $query->Where('resolve',false)->Where('reply',true);
        elseif($type=='reject') $query->Where('resolve',false)->Where('reply',true)->Where('begin_date','<>',null);
        elseif($type=='resolve') $query->where('resolve',true);
        $data->list = $query->get()->load('buyer','region','dex','direction','statut','refus','user');
        return (new FastExcel($data->list))->download('Appels d\'Offre - '.Auth::user()->name.'.xlsx',function ($item){
            return  [
                'Direction'=>$this->getName($item->direction),'Zone'=>$item->zone,'Nom Projet'=>$item->name,'Code AO'=>$item->code,'Date debut'=>$item->begin_date,
                'Retard (Jrs)'=>$item->retard, 'Statut'=>$this->getName($item->statut),'Date prochain contrôle'=>$item[$item->next],'Code CAPEX'=>$item->invest,
                'Chef projet'=>$item->chief,'Acheteur en cours'=>$this->getName($item->buyer),'Description projet'=>$item->description,"Processus gélé"=>$item->reply?"OUI":"NON",
                "Date d'analyse"=>$item->analyze_date,
                'Date acheteur'=>$item->buyer_date,'Date de cadrage'=>$item->cadrage_date,'Date de montage'=>$item->mount_date,'Date de visage document'=>$item->sign_date,
                'Date de validation'=>$item->valid_date,"Date d'approbation"=>$item->approve_date,'Date de lancement'=>$item->launch_date,'Date de reception'=>$item->receive_date,
                "Date d'assignation"=>$item->assign_date,'Date de clôture'=>$item->end_date,"Date prévue d'analyse"=>$item->analyze_prev_date,'Date prévue acheteur'=>$item->buyer_prev_date,
                'Date prévue de cadrage'=>$item->cadrage_prev_date,'Date prévue de montage'=>$item->mount_prev_date,'Date prévue de visage document'=>$item->sign_prev_date,
                'Date prévue de validation'=>$item->valid_prev_date,"Date prévue d'approbation"=>$item->approve_prev_date,'Date prévue de lancement'=>$item->launch_prev_date,
                'Date prévue de reception'=>$item->receive_prev_date,"Date prévue d'assignation"=>$item->assign_prev_date,'Date prévue de clôture'=>$item->end_prev_date,
                'Motif refus'=>empty($item->refus->all())?'':$item->refus[0]->comment
            ];
        });
    }
}
