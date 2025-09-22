<?php

namespace Modules\Authorization\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Jobs\Urgent;
use App\Module;
use App\Region;
use App\User;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Authorization\Entities\Contractor;
use Modules\Authorization\Entities\Electrician;
use Modules\Authorization\Entities\ElectricianHabilitation;
use Modules\Authorization\Entities\ElectricianHealth;
use Modules\Authorization\Entities\ElectricianSanction;
use Modules\Authorization\Entities\ElectricianSession;
use Modules\Authorization\Entities\Exploitation;
use Modules\Authorization\Entities\FunctionElectrician;
use Modules\Authorization\Entities\Habilitation;
use Modules\Authorization\Entities\Health;
use Modules\Authorization\Entities\HElectrician;
use Modules\Authorization\Entities\HSession;
use Modules\Authorization\Entities\HTraining;
use Modules\Authorization\Entities\OrganeAuthorization;
use Modules\Authorization\Entities\PurposeTraining;
use Modules\Authorization\Entities\Result;
use Modules\Authorization\Entities\Session;
use Modules\Authorization\Entities\Training;
use Modules\Authorization\Entities\TypeTraining;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\ToDoList\Entities\MediaTask;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\TemplateProcessor;
use Rap2hpoutre\FastExcel\FastExcel;
use Spatie\Permission\Models\Role;

class AuthorizationController extends Controller
{
    use DispatchesJobs;
    private $module = 'Authorization';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
        $this->middleware('auth');
    }

    //Les DATA
    public function data(){
        $item = new \stdClass();
        $item->user = Auth::user()->load('role','extra');
        $item->regions = Region::all()->load('dex','exploitation','electrician','session');
        $item->exploitations = Exploitation::all()->load('region','dex');
        $item->dexes = Dex::Where('id_region','!=',0)->Where('id','<=',60)->Where('id','>=',7)->get()->load('region','exploitation','electrician');
        $item->functions = FunctionElectrician::all();
        $item->contractors = Contractor::all();
        $item->results = Result::orderBy('grade','ASC')->get();
        $item->types = TypeTraining::all();
        $item->purposes = PurposeTraining::all();
        $item->centers = OrganeAuthorization::all();
        $item->electricians = $this->filterElectricianByRole()->select(DB::raw('*,null as mark, false as tink'))->get()->load('region.session','dex','contractor');
        $item->trainings = Training::Where('visibility',true)->where('activate',true)->get()->load('type','purpose');
        $item->sessions = $this->filterSessionByRole()->get()->load('habilitation','training','region.dex','region.electrician')
            ->filter(function($query){return $query->active;})->values();
        $item->habilitations = Habilitation::orderBy('name','ASC')->get();
        $item->healths = Health::orderBy('name','ASC')->get();
        return compact('item');
    }

    //Functions route
    public function electrician($type="all"){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $this->recyclage();
        $electricians = $this->filterElectricianByRole()->get()
            ->load('region','dex','exploitation','contractor','function','session.session.training',
                'sanction.media','current.media','creer','modify','media');
        if($type=='yes'){
            $electricians = $electricians->filter(function ($electrician){
                return $electrician->habilitate;
            });
        }elseif ($type == 'no'){
            $electricians = $electricians->filter(function ($electrician){
                return !$electrician->habilitate;
            });

        }
        return view('authorization::pages.electrician',compact('electricians','type'));
    }

    public function create(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('authorization::pages.add-electrician');
    }

    public function edit($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $electrician = Electrician::find($id);
        return view('authorization::pages.edit-electrician',compact('electrician'));
    }

    public function save(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['created_by'=>Auth::id(),'updated_by'=>Auth::id()],
            $request->only('id_region','id_dex','id_contractor','id_function','id_exploitation','name',
                'matricule','born_at','email','town','comment'));
        $electrician = Electrician::create($arr);
        HElectrician::create(array_merge(['id_electrician'=>$electrician->id],$arr));

        $media = MediaTask::create(['id_task'=>$electrician->id,'type'=>'electrician']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');

        return view('authorization::pages.add-electrician');
    }

    public function update(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['updated_by'=>Auth::id()],
            $request->only('id_region','id_dex','id_contractor','id_function','id_exploitation','name',
                'matricule','born_at','email','town','comment'));
        $electrician = Electrician::find($request->id);
        $electrician->update($arr);
        HElectrician::create(array_merge(['created_by'=>Auth::id(),'id_electrician'=>$electrician->id],$arr));
        $media = MediaTask::create(['id_task'=>$electrician->id,'type'=>'electrician']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        return back()->with('success','Modification d\'un électricien réussie');
    }

    public function delete($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Electrician::find($id)->update(['visibility'=>false]);
        HElectrician::Where('id_electrician',$id)->OrderBy('updated_at','DESC')->first()->update(['visibility'=>false]);
        return back()->with('success','Suppression d\'un électricien réussie');
    }

    public function history($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $electrician = Electrician::find($id)->load('region','dex','exploitation','contractor','function','sanction.media',
            'current.media','getAll.habilitation','getAll.modify','getAll.media',
            'health.media','healths.health','healths.modify','healths.media',
            'session.session.media','session.session.habilitation','session.session.center',
            'session.session.training.type','session.modify','sanctions.result','sanctions.modify','sanctions.media','creer','modify','media','histories');
        $histories = HElectrician::Where('id_electrician',$id)->OrderBy('created_at','DESC')->get()
            ->load('region','dex','exploitation','contractor','function','creer','modify','media');
        return view('authorization::pages.history',compact('electrician','histories'));
    }

    public function savehabilitation(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['created_by'=>Auth::id()],
            $request->only('id_habilitation','id_electrician','ref','start_at','end_at','sign_at',
                'sign_by','place','comment'));
        $habilitation = ElectricianHabilitation::create($arr);
        $this->updatesanction($request);
        Electrician::find($request->id_electrician)->update(['id_habilitation'=>$habilitation->id]);
        $media = MediaTask::create(['id_task'=>$habilitation->id,'type'=>'habilitation']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        return back()->with('success','Mise à jour d\'une habilitation réussie');
    }

    private function updatesanction($request){
        $electrician = Electrician::find($request->id_electrician)->load('sanction.result');
        $id_result = 1;
        if($electrician->id_sanction !==0 &&
            ($electrician->sanction->result->grade===22 ||$electrician->sanction->result->grade===23)) $id_result = 2;
        $sanction = ElectricianSanction::create([
            'created_by'=>Auth::id(),
            'id_result'=>$id_result,
            'id_electrician'=>$electrician->id,
            'start_at'=>$request->sign_at,
            'end_at'=>$request->end_at,
            'sign_at'=>$request->sign_at,
            'sign_by'=>$request->sign_by,
            'comment'=>'Automatically generated'
        ]);
        Electrician::find($request->id_electrician)->update(['id_sanction'=>$sanction->id]);
    }

    public function savehealth(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['created_by'=>Auth::id()],
            $request->only('id_health','id_electrician','ref','start_at','end_at','sign_at',
                'sign_by','place','comment'));
        $health = ElectricianHealth::create($arr);
        Electrician::find($request->id_electrician)->update(['id_health'=>$health->id]);
        $media = MediaTask::create(['id_task'=>$health->id,'type'=>'health']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        return back()->with('success','Mise à jour d\'un bilan de santé réussie');
    }

    private function recyclage(){
        $electricians = Electrician::Where('id_sanction','<>',0)->Where('id_habilitation','<>',0)
            ->get()->load('current','sanction.result');
        foreach ($electricians as $electrician){
            if($electrician->sanction->result->grade===23 &&
                ((new \DateTime($electrician->sanction->end_at))->diff(now()->addHour(1))->format('%r%a')>0)){
                $sanction = ElectricianSanction::create([
                    'created_by'=>User::Where('matricule','admin')->first()->id,
                    'id_result'=>2,
                    'id_electrician'=>$electrician->id,
                    'start_at'=>$electrician->sanction->end_at,
                    'end_at'=>$electrician->current->end_at,
                    'sign_at'=>$electrician->sanction->end_at,
                    'sign_by'=>'Automatically generated',
                    'comment'=>'Automatically generated'
                ]);
                $electrician->update(['id_sanction'=>$sanction->id]);
            }
        }
    }

    public function savesanction(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['created_by'=>Auth::id()],
            $request->only('id_result','id_electrician','start_at','end_at','comment','correction',
                'decision','motif','sign_at','sign_by'));
        $sanction = ElectricianSanction::create($arr);
        $electrician = Electrician::find($request->id_electrician);
        $electrician->update(['id_sanction'=>$sanction->id]);
        $media = MediaTask::create(['id_task'=>$sanction->id,'type'=>'sanction']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        if($request->top && $request->id_result>2 && $electrician->id_habilitation !== 0)
            $this->dispatch((new Urgent($sanction,'top-auth',$electrician->id))->onQueue('high'));
        return back()->with('success','Mise à jour d\'une sanction réussie');
    }

    public function training(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $trainings = Training::Where('visibility',true)->get()->load('type','purpose','modify','creer','media');
        return view('authorization::pages.training',compact('trainings'));
    }

    public function createtraining(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('authorization::pages.addTraining');
    }

    public function edittraining($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $training = Training::find($id);
        return view('authorization::pages.modifyTraining', compact('training'));
    }

    public function savetraining(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['created_by'=>Auth::id(),'updated_by'=>Auth::id()],
            $request->only('id_type','id_purpose','code','name','validity','comment'));
        $training = Training::create($arr);
        HTraining::create(array_merge(['id_training'=>$training->id],$arr));
        $media = MediaTask::create(['id_task'=>$training->id,'type'=>'training']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        return back()->with('success','Création d\'une formation réussie');
    }

    public function updatetraining(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['updated_by'=>Auth::id()],$request->only('id_type','id_purpose','code','name','validity','comment'));
        $training = Training::find($request->id);
        $training->update($arr);
        HTraining::create(array_merge(['id_training'=>$training->id,'created_by'=>Auth::id()],$arr));
        $media = MediaTask::create(['id_task'=>$training->id,'type'=>'training']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        return back()->with('success','Modification d\'une formation réussie');
    }

    public function deletetraining($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Session::Where('id_training',$id)->get()->all())){
            Training::find($id)->update(['visibility'=>false,'activate'=>false]);
            HTraining::Where('id_training',$id)->orderBy('created_at','DESC')->first()->update(['visibility'=>false]);
            return back()->with('success','Suppression d\'une formation réussie');
        }else return back()->with('error','Cet élément est utilisé');
    }

    public function session(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $sessions = $this->filterSessionByRole()->get()->load('region','electricians','parent','children','center',
                            'habilitation','training.type','purpose','modify','creer','media');
        return view('authorization::pages.session',compact('sessions'));
    }

    public function createsession(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('authorization::pages.addSession');
    }

    public function savesession(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['created_by'=>Auth::id(),'updated_by'=>Auth::id()],
            $request->only('id_region','id_training','id_purpose','id_parent','id_habilitation','code','name','date',
                            'hour','duration','mark','trainer','id_center','place','start_at','end_at','comment'));
        $session = Session::create($arr);
        HSession::create(array_merge(['id_session'=>$session->id],$arr));
        $media = MediaTask::create(['id_task'=>$session->id,'type'=>'session']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        return back()->with('success','Création d\'une session réussie');
    }

    public function editsession($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $session = Session::find($id);
        return view('authorization::pages.editSession', compact('session'));
    }

    public function updatesession(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['updated_by'=>Auth::id()],
            $request->only('id_region','id_training','id_purpose','id_parent','id_habilitation','code','name','date',
                            'hour','duration','mark','trainer','id_center','place','start_at','end_at','comment'));
        $session = Session::find($request->id);
        $session->update($arr);
        HSession::create(array_merge(['id_session'=>$session->id,'created_by'=>Auth::id()],$arr));
        $media = MediaTask::create(['id_task'=>$session->id,'type'=>'session']);
        RenseignementController::saveFile($request,$media->id,Module::Where('name','authorization')->first()->id,'Authorization');
        return back()->with('success','Modification d\'une session réussie');
    }

    public function deletesession($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(ElectricianSession::Where('id_session',$id)->get()->all())){
            Session::find($id)->update(['visibility'=>false]);
            HSession::Where('id_training',$id)->orderBy('created_at','DESC')->first()->update(['visibility'=>false]);
            return back()->with('success','Suppression d\'une session formation réussie');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Les fonctions des associations
    public function associate(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $electrician_sessions = ElectricianSession::Where('visibility',true)->limit(10*HomeController::$limit)->get()
                                ->load('electrician.region','electrician.dex','session','modify')
                                ->filter(function ($item){
                                    $user = Auth::user()->load('role.role');
                                    if(RenseignementController::contient($user->role,['admin','nation-authorization']))return true;
                                    else{
                                        if(RenseignementController::contient($user->role,['region-authorization']))
                                            return $item->electrician->region->id === Region::Where('name',$user->town)->first()->id;
                                        if(RenseignementController::contient($user->role,['dex-authorization']))
                                            return $item->electrician->dex->id === Dex::Where('name',$user->town)->first()->id;
                                    }
                                })
                                ->values();
        return view('authorization::pages.associate-electrician',compact('electrician_sessions'));
    }

    public function createassociate($id=0){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $associate = Session::find($id);
        if($associate !== null)$associate->load('region');
        return view('authorization::pages.create-associate', compact('associate'));
    }

    public function saveassociate(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        foreach ($request->electricians as $item){
            $elements = ElectricianSession::Where('id_session',$request->id_session)
            ->Where('id_electrician',$item['id_electrician'])->Where('visibility',true)->get();
            foreach ($elements as $element) $element->update(['visibility'=>false]);
            ElectricianSession::create(['id_session'=>$request->id_session,'created_by'=>Auth::id(),
                'mark'=>$item['mark'],'id_electrician'=>$item['id_electrician']]);
        }
        return back()->with('success','Création d\'une association réussie');

    }

    public function updateassociate(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        ElectricianSession::find($request->id)->update($request->only('mark'));
        return back();
    }

    public function deleteassociate($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        ElectricianSession::find($id)->update(['visibility'=>false]);
        return back()->with('success','Suppression d\'une association formation réussie');
    }

    //Annexes functions
    private function filterElectricianByRole()
    {
        $user = Auth::user()->load('role');
        if(RenseignementController::contient($user->role,['admin','nation-authorization']))return Electrician::Where('visibility',true);
        else{
            if(RenseignementController::contient($user->role,['region-authorization']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Electrician::Where('visibility',true)->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['dex-authorization']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return Electrician::Where('visibility',true)->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return Electrician::find(0);
        }
    }

    private function filterSessionByRole(){
        $user = Auth::user()->load('role');
        if(RenseignementController::contient($user->role,['admin','nation-authorization']))return Session::Where('visibility',true);
        else{
            if(RenseignementController::contient($user->role,['region-authorization']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Session::Where('visibility',true)->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['dex-authorization']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return Session::Where('visibility',true)->Where('id_region',$dex->id_region);
                    }
                }
            return Session::find(0);
        }
    }

    private function getName($item,$attr='name'){
        if($item != null) return $item[$attr];
        return $item;
    }

    private function getProfName($item,$prof,$attr='name'){
        if($item != null) return $item[$prof][$attr];
        return $item;
    }

    //Fonction d'exportation
    public function excel($type){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $query = $this->filterElectricianByRole()->get()
            ->load('region','dex','exploitation','contractor','function','sanction.media','current.media','creer','modify','media');
        if($type=='yes') $query = $query->filter(function ($electrician){
                return $electrician->habilitate;
            });
        elseif ($type == 'no')  $query = $query->filter(function ($electrician) {
            return !$electrician->habilitate;
            });
        $data->list = $query;
        return (new FastExcel($data->list))->download('Electriciens - '.Auth::user()->town.'('.now()->addHour(1).').xlsx',function ($item){
            return  [
                'Region'=>$this->getName($item->region),'Délégation'=>$this->getName($item->dex),'Exploitation'=>$this->getName($item->exploitation),
                'Matricule'=>$item->matricule,'Est-il Habilité?'=>$item->habilitate?'OUI':'NON', 'Pourquoi?'=>$item->why,
                'Dernière Habilitation'=>$this->getProfName($item->current,'habilitation'),
                'Décision'=>$this->getProfName($item->sanction,'result'),'fonction'=>$this->getName($item->function),'Entreprise'=>$this->getName($item->contractor),
                'Date de prise d\'effet d\'habilitation'=>$this->getName($item->current,'start_at')===null?'':date('d/m/Y',strtotime($this->getName($item->current,'start_at'))),
                'Date de fin d\'habilitation'=>$this->getName($item->current,'end_at')===null?'':date('d/m/Y',strtotime($this->getName($item->current,'end_at'))),
                'Date de signature d\'habilitation'=>$this->getName($item->current,'sign_at')===null?'':date('d/m/Y',strtotime($this->getName($item->current,'sign_at'))),
                'Habilitation signé par'=>$this->getName($item->current,'sign_by'),
                'Date de prise d\'effet de décision'=>$this->getName($item->sanction,'start_at')===null?'':date('d/m/Y',strtotime($this->getName($item->sanction,'start_at'))),
                'Date de fin de décision'=>$this->getName($item->sanction,'end_at')===null?'': date('d/m/Y',strtotime($this->getName($item->sanction,'end_at'))),
                'Date de signature de décision'=>$this->getName($item->sanction,'sign_at')===null?'':date('d/m/Y',strtotime($this->getName($item->sanction,'sign_at'))),
                'Décision signé par'=>$this->getName($item->sanction,'sign_by'), 'Action Corrective'=>$this->getName($item->sanction,'correction'),
                'Décision de sanction'=>$this->getName($item->sanction,'decision'), 'Motif de sanction'=>$this->getName($item->sanction,'motif'),
                'Commentaire de sanction'=>$this->getName($item->sanction,'comment'), 'Ville'=>$item->town,'Email'=>$item->email,'Age (ans)'=>$item->age,
                'Date de naissance'=>date('d-m-Y',strtotime($item->born_at)),
                'Mise à jour par'=>$this->getName($item->modify),'Mise à jour le'=>date('d/m/Y h:m:s',strtotime($item->updated_at))
            ];
        });
    }

    public function excelAssociate(){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $electrician_sessions = ElectricianSession::Where('visibility',true)->get()
            ->load('electrician.region','electrician.dex','session','modify')
            ->filter(function ($item){
                $user = Auth::user()->load('role.role');
                if(RenseignementController::contient($user->role,['admin','nation-authorization']))return true;
                else{
                    if(RenseignementController::contient($user->role,['region-authorization']))
                        return $item->electrician->region->id === Region::Where('name',$user->town)->first()->id;
                    if(RenseignementController::contient($user->role,['dex-authorization']))
                        return $item->electrician->dex->id === Dex::Where('name',$user->town)->first()->id;
                }
            });
        $data->list = $electrician_sessions;
        return (new FastExcel($data->list))->download('Formation - Electriciens - '.Auth::user()->town.'('.now()->addHour(1).').xlsx',function ($item){
            return  [
                'Region'=>$this->getProfName($item->electrician,'region'),'Délégation'=>$this->getProfName($item->electrician,'dex'),'Note'=>$item->mark,
                'Nom de la formation'=>$this->getName($item->session),'Date de formation'=>date('d/m/Y',strtotime($this->getName($item->session,'date'))),
                'Matricule'=>$this->getName($item->electrician,'matricule'),'Nom Electricien'=>$this->getName($item->electrician),
                'Ref'=>$this->getName($item->session,'code'),'Mise à jour par'=>$this->getName($item->modify),
                'Mise à jour le'=>date('d/m/Y H:m:s',strtotime($item->created_at))
            ];
        });
    }

    public function excelSession(){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $sessions = $this->filterSessionByRole()->get()->load('region','electricians','parent','children',
            'habilitation','training.type','purpose','modify','creer');
        $data->list = $sessions;
        return (new FastExcel($data->list))->download('Session - '.Auth::user()->town.'('.now()->addHour(1).').xlsx',function ($item){
            return  [
                'Region'=>$this->getName($item->region),'Ref'=>$item->code,'Nom de la formation'=>$item->name,'Date de formation'=>date('d/m/Y',strtotime($item->date)),
                'Habilitation maximum'=>$this->getName($item->habilitation),'Validité'=>$item->active?'OUI':'NON',
                'Début de validité'=>date('d/m/Y',strtotime($item->start_at)),'Organe de formation'=>$item->place,
                'Nombre de participants'=>$item->electricians->count(),'Formateur'=>$item->trainer,'Population'=>$this->getProfName($item->training,'type','name'),
                'Objectif de formation'=>$this->getName($item->purpose),'Centre de formation'=>$item->center,
                'Barème de note'=>$item->mark,'Heure de formation'=>$item->hour,'Durée de formation'=>$item->duration,
                'Session de formation parent'=>$this->getName($item->parent).' - '.$this->getName($item->parent,'code'),
                'Schéma de formation'=>$this->getName($item->training),'Fin de validité'=>date('d/m/Y H:m:s',strtotime($item->end_at)),
                'Crée le'=>date('d/m/Y H:m:s',strtotime($item->created_at)),'Crée par'=>$this->getName($item->creer),
                'Modifié le'=>date('d/m/Y H:m:s',strtotime($item->updated_at)),'Modifié par'=>$this->getName($item->modify),
                'Commentaire'=>$item->comment
            ];
        });
    }

    //generate WORD mailing for Authorization
    public function publipostage($id){
        $electrician = Electrician::find($id)->load('current','function','contractor','region','exploitation','session.session.training');
        $docName = 'template-auth.docx';
        $path = HomeController::$directory.'template'.HomeController::$directory;
        $template = new TemplateProcessor(public_path().$path.$docName);
        $template->setValue('certification', 'Authorisation generated by the MYDAILYWORK platform');
        $template->setValue('name', $electrician->name);
        $template->setValue('matricule', $electrician->matricule);
        $template->setValue('function', str_replace('&','et',$electrician->function->name));
        $template->setValue('exploitation', $electrician->exploitation->name);
        $template->setValue('region', $electrician->region->name);
        $template->setValue('ref', $electrician->current->ref);
        $template->setValue('comment', $electrician->current->comment);
        $template->setValue('area', $electrician->current->area);
        $template->setValue('contractor', strtoupper($electrician->contractor->name));
        $template->setValue('hab', $electrician->current->habilitation->name);
        $template->setValue('sign_by', $electrician->current->sign_by);
        $template->setValue('sign_at', date('d/m/Y',strtotime($electrician->current->sign_at)));
        $template->setValue('start_at', date('d/m/Y',strtotime($electrician->current->start_at)));
        $template->setValue('end_at', date('d/m/Y',strtotime($electrician->current->end_at)));
        $template->setValue('place', $electrician->region->name);
        $template->setValue('center',$electrician->session->count()!==0?$electrician->session[0]->session->center->name:null);
        $template->setValue('last_training', $electrician->session->count()!==0?date('d/m/Y',strtotime($electrician->session[0]->session->date)):null);
        $template->setValue('session', $electrician->session->count()!==0?$electrician->session[0]->session->name:null);
        $template->setValue('begin_at', $electrician->session->count()!==0?date('d/m/Y',strtotime($electrician->session[0]->session->start_at)):null);
        $template->setValue('finish_at', $electrician->session->count()!==0?date('d/m/Y',strtotime($electrician->session[0]->session->end_at)):null);
        //B0H0
        if(count(explode('BO',$electrician->current->habilitation->name))>1){
            $template->setValue('b0', 'B0');
            $template->setValue('t0', $electrician->current->area);
        }
        if(count(explode('HO',$electrician->current->habilitation->name))>1){
            $template->setValue('h0', 'H0');
            $template->setValue('t0', $electrician->current->area);
        }
        //B1H1V
        if(count(explode('B1',$electrician->current->habilitation->name))>1){
            $template->setValue('b1', 'B1T');
            $template->setValue('t1', $electrician->current->area);
        }
        if(count(explode('H1',$electrician->current->habilitation->name))>1){
            $template->setValue('h1', 'H1V');
            $template->setValue('t1', $electrician->current->area);
        }
        //B2H2V
        if(count(explode('B2',$electrician->current->habilitation->name))>1){
            $template->setValue('b2', 'B2T');
            $template->setValue('t2', $electrician->current->area);
        }
        if(count(explode('H2',$electrician->current->habilitation->name))>1){
            $template->setValue('h2', 'H2V');
            $template->setValue('t2', $electrician->current->area);
        }
        //BCHC
        if(count(explode('BC',$electrician->current->habilitation->name))>1){
            $template->setValue('bc', 'BC');
            $template->setValue('tc', $electrician->current->area);
        }
        if(count(explode('HC',$electrician->current->habilitation->name))>1){
            $template->setValue('hc', 'HC');
            $template->setValue('tc', $electrician->current->area);
        }
        //BEHE
        if(count(explode('BE',$electrician->current->habilitation->name))>1){
            $template->setValue('be', 'BE');
            $template->setValue('te', $electrician->current->area);
        }
        if(count(explode('HE',$electrician->current->habilitation->name))>1){
            $template->setValue('he', 'HE');
            $template->setValue('te', $electrician->current->area);
        }
        //BXHX
        if(count(explode('B1X',$electrician->current->habilitation->name))>1||count(explode('B2X',$electrician->current->habilitation->name))>1){
            $template->setValue('bx', 'B2X');
            $template->setValue('tx', $electrician->current->area);
        }
        if(count(explode('H1X',$electrician->current->habilitation->name))>1||count(explode('H2X',$electrician->current->habilitation->name))>1){
            $template->setValue('hx', 'H2X');
            $template->setValue('tx', $electrician->current->area);
        }
        //nullable
        $template->setValue('b0', null);
        $template->setValue('h0', null);
        $template->setValue('t0', null);
        $template->setValue('b1', null);
        $template->setValue('h1', null);
        $template->setValue('t1', null);
        $template->setValue('b2', null);
        $template->setValue('h2', null);
        $template->setValue('t2', null);
        $template->setValue('bc', null);
        $template->setValue('hc', null);
        $template->setValue('tc', null);
        $template->setValue('be', null);
        $template->setValue('he', null);
        $template->setValue('te', null);
        $template->setValue('bx', null);
        $template->setValue('hx', null);
        $template->setValue('tx', null);
        $fileName = $electrician->matricule.'-'.$electrician->name.'-'.$electrician->region->name.'-'.$electrician->current->habilitation->name;
        $template->saveAs(public_path().$path.$fileName.'.docx');
        return response()->download(public_path().$path.$fileName.'.docx')->deleteFileAfterSend(true);
    }

}
