<?php

namespace Modules\GC\Http\Controllers;

use App\Base;
use App\Depart;
use App\Dex;
use App\Http\Controllers\HomeController;
use App\Jobs\Alert;
use App\Jobs\Urgent;
use App\Module;
use App\Region;
use App\Role;
use App\RoleUser;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Freak\Entities\Agence;
use Modules\Freak\Entities\ExtraUser;
use Modules\GC\Entities\Assign;
use Modules\GC\Entities\ClientGC;
use Modules\GC\Entities\Complaint;
use Modules\GC\Entities\GC;
use Modules\GC\Entities\Kam;
use Modules\GC\Entities\KamClient;
use Modules\GC\Entities\RequestGC;
use Modules\GC\Entities\TypeRequest;
use Modules\GC\Notifications\AlertGC;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use phpDocumentor\Reflection\Types\Compound;

class GCController extends Controller
{
    use DispatchesJobs;
    private $module = "GC";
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
    //La distinction entre un kam, un admin et les autres
    private function detail(){
        $gcs = $this->filterByRole();
        $user = Auth::user()->load('role');
        //Si nous sommes un KAM
        if(RenseignementController::contient($user->role,['kam-gc']) && !RenseignementController::contient($user->role,['admin']))
            $gcs = $gcs->WhereIn('id_kam',$this->getIdKam());
        return $gcs;
    }

    //La liste des requêtes non assignées
    public function list(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $gcs = $this->detail()->Where('id_assign',0)->Where('resolve','<>','RESOLU')
            ->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client','media');
        $gcs = $this->getVisibility($gcs);
        return view('gc::pages.list',compact('gcs'));
    }

    //La liste de mes tâches en cours
    public function my()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $gcs = $this->detail()->Where('id_assign',Auth::id())->Where('resolve','<>','RESOLU')
            ->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client','media');
        $gcs = $this->getVisibility($gcs);
        return view('gc::pages.my',compact('gcs'));
    }

    //La liste de mes tâches terminées
    public function myResolve()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $gcs = $this->detail()->Where('id_assign',Auth::id())->Where('resolve','RESOLU')
            ->Where('created_at','>=', DB::raw("'".NOW()."' - INTERVAL ".HomeController::$distance." MONTH"))
            ->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client','media');
        $gcs = $this->getVisibility($gcs);
        return view('gc::pages.myResolve',compact('gcs'));
    }

    //La liste des tâches assignées à mon équipe
    public function assign()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $gcs = $this->detail()->Where('id_assign','<>',Auth::id())->Where('id_assign','<>',0)
            ->Where('resolve','<>','RESOLU')->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client','user.role','assign','media');
        $gcs = $this->getVisibility($gcs);
        return view('gc::pages.assign',compact('gcs'));
    }

    //La liste des tâches résolues assignées à mon équipe
    public function assignResolve()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $gcs = $this->detail()->Where('id_assign','<>',Auth::id())->Where('id_assign','<>',0)
            ->Where('created_at','>=', DB::raw("'".NOW()."' - INTERVAL ".HomeController::$distance." MONTH"))
            ->Where('resolve','RESOLU')->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client','user.role','media');
        $gcs = $this->getVisibility($gcs);
        return view('gc::pages.assignResolve',compact('gcs'));
    }

    //Les requêtes des grands comptes
    //La liste des requêtes
    public function listRequest(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $fin = $this->detail()->Where('type','request')->Where('resolve','RESOLU')->orderBy('created_at','DESC');
        $middle = $this->detail()->Where('type','request')->Where('resolve','TERMINE')->orderBy('created_at','DESC');
        $global = $this->detail()->Where('type','request')->Where('resolve','INSTANCE')->orderBy('created_at','DESC')
            ->union($middle)->union($fin);
        $gcs = $global->get()->load('region','dex','agence','user','complaint','kam','client','assign','media');
        $gcs = $this->getVisibility($gcs);
        return view('gc::request.list',compact('gcs'));
    }
    //Créer une nouvelle requête
    public function createRequest(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('gc::request.create');
    }
    //Editer une requête
    public function editRequest($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $gc = GC::find($id)->load('region','dex','agence','complaint','kam','client');
        return view('gc::request.edit',compact('gc'));
    }
    //Supprimer une requête
    public function deleteRequest($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        RequestGC::find(GC::find($id)->id_complaint)->update(['visibility'=>false]);
        return back()->with('success', 'La suppression c\'est bien déroulée');
    }
    //les relances faites aux agents pour les requêtes.
    public function listRelaunch(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $own = self::addRole(Auth::user());
        if($own->profil != 'kam-gc'){
            return redirect(route('list-gc'));
        }
        return view('gc::pages.relaunch');
    }

    //La fonction de relance aux régions
    public function teamRelaunch(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $this->dispatch((new Urgent($request->id_gc,'relaunch',$request->id_user,null,null,
            $request->id_copie,$request->comment))->onQueue('high'));
        return back();
    }

    //La fonction d'assignation du travail à soit même
    public function myAssign(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $gc = GC::find($request->id)->load('user');
        if($gc->id_assign != 0){
            $result = "echec";
            return compact('result');
        }
        $gc->update(['id_assign'=>Auth::id()]);
        Assign::create([
            'id_gc'=>$gc->id,
            'id_assign'=>Auth::id(),
            'id_treat'=>Auth::id(),
            'limit'=>now()->addDay(10)
        ]);
        $result = "success";
        return compact('result');
    }
    //La fonction de déassignation du travail à soit même
    public function myUnAssign(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $gc = GC::find($request->id)->update(['id_assign'=>0]);

        Assign::Where('id_gc',$request->id)->Where('id_treat',$request->my)->first()->update(['id_treat'=>0]);
        return back()->with('success','La requête m\'est déassignée');
    }

    //Affichage d'assignation collective
    public function assignTeam(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $own = self::addRole(Auth::user());
        if($own->profil != 'manager-gc' && $own->profil != 'admin-gc'){
            return redirect(route('list-gc'));
        }
        return view('gc::pages.assignTeam');
    }
    //Assignation de plusieurs requêtes et reclammation à son équipe
    public function teamAssign(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $this->dispatch((new Urgent(null,'assign',$request->id_user,$request->count,
            $request->limit))->onQueue('high'));
        foreach ($request->id_gc as $id_gc){
            $gc = GC::find($id_gc);
            if($gc->id_assign != 0) continue;
            $gc->update(['id_assign'=>$request->id_user]);
            Assign::create([
                'id_gc'=>$gc->id,
                'id_assign'=>Auth::id(),
                'id_treat'=>$request->id_user,
                'limit'=>$request->limit
            ]);
        }
        return back()->with('success','assignation réussie');
    }

    //La fonction qui permet de créer une nouvelle request
    public function storeRequest(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['create'=>Auth::user()->name,'complaint_type'=>strtoupper(TypeRequest::find($request->id_type)->name),
            'region'=>$this->getName(Region::find($request->id_region)),'division'=>$this->getName(Dex::find($request->id_dex)),
            'agence'=>$this->getName(Agence::find($request->id_agence))],
            $request->only('service_no','costumer_type','date','id_type','date_update','client','comment','phone'));
        $complaint = RequestGC::create($arr);
        $arr = array_merge(['id_kam'=> KamClient::WhereIn('id_kam',$this->getIdKam())->Where('id_client',$request->id_client)->first()->id_kam,
            'id_complaint'=>$complaint->id,'type'=>'request','resolve'=>'INSTANCE'],$request->only('id_region','id_dex','id_agence','id_client'));
        $gc = GC::create($arr);
        $this->dispatch((new Urgent($gc))->onQueue('high'));
        RenseignementController::saveFile($request,$gc->id,Module::Where('name','gc')->first()->id,'GC');

        return back();
    }
    //La fonction qui permet de mettre à jour la requête
    public function updateRequest(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $gc = GC::find($request->id);
        $gc->update($request->only('id_region','id_dex','id_agence','id_client','resolve'));
        if($request->resolve ==='TERMINE')$this->dispatch((new Urgent($gc,'update'))->onQueue('high'));
        elseif(strlen($request->comment) > strlen($request->old) && strlen(substr($request->comment,strlen($request->old))) != 0) {
            $gc->comment = substr($request->comment,strlen($request->old));
            $this->dispatch((new Urgent($gc, 'notify'))->onQueue('high'));
        }
        $arr = array_merge(['etat'=>$request->resolve,
            'complaint_type'=>strtoupper(TypeRequest::find($request->id_type)->name),
            'region'=>$this->getName(Region::find($request->id_region)),
            'division'=>$this->getName(Dex::find($request->id_dex)),'agence'=>$this->getName(Agence::find($request->id_agence))],
            $request->only('service_no','costumer_type','date','id_type','date_update','client','comment','phone'));
        RequestGC::find($gc->id_complaint)->update($arr);
        RenseignementController::saveFile($request,$gc->id,Module::Where('name','gc')->first()->id,'GC');
        return back();
    }

    //Les fonctions annexes des grands comptes
    //On retourne les utilisateurs éligibles
    private function users(){
        $own = self::addRole(Auth::user());
        $users = Role::Where('name','gc')->first()->load('same')->same;
        for($i=0;$i<count($users);$i++) $users[$i] = self::addRole($users[$i]);
        if($own->hab == 'agence-gc'){
            $users = $users->filter(function ($user){
                return $user->profil == 'tech-gc' && Auth::user()->town == $user->town && $user->id != Auth::id();
            });
        }else{
            $users = $users->filter(function ($user){
                return ($user->profil == 'manager-gc' || $user->profil == 'admin-gc') && $user->id != Auth::id();
            });
            $users = $users->filter(function ($user) use($own){
                return $this->echelle($user,$own);
            });

        }
        return $users;
    }
    //Une fonction qui détermine si oui ou non un utilisateur est en dessous d'un autre au niveau hiérachique aux grands comptes
    private function echelle($user,$own){
        if($own->hab == 'admin') return true;
        if($user->hab == 'admin') return false;
        if($own->hab == 'nation-gc') return true;
        if($own->hab == 'region-gc') {
            if ($user->hab == 'region-gc') return self::hieraRole('region', 'region', $user->town, $own->town);
            else if ($user->hab == 'dex-gc') return self::hieraRole('dex', 'region', $user->town, $own->town);
            else if ($user->hab == 'agence-gc') return self::hieraRole('agence', 'region', $user->town, $own->town);
            else return false;
        }
        if($own->hab == 'dex-gc') {
            if ($user->hab == 'dex-gc') return self::hieraRole('dex', 'dex', $user->town, $own->town);
            else if ($user->hab == 'agence-gc') return self::hieraRole('agence', 'dex', $user->town, $own->town);
            else return false;
        }
        if($own->hab == 'agence-gc') {
            if ($user->hab == 'agence-gc') return self::hieraRole('agence', 'agence', $user->town, $own->town);
            else return false;
        }
    }
    //La fonction qui filtre le role
    //La hierachie de role est vérifiée
    public static function hieraRole($zone2,$zone1, $town2, $town1){
        if($zone1 == $zone2){
            if($town1 == $town2) return true;
            else return false;
        }else{
            if($zone2 == 'region'){
                if(Region::Where('name',$town2)->first()->load($zone1)[$zone1]['name'] == $town1) return true;
                else false;
            }
            if($zone2 == 'dex'){
                if(Dex::Where('name',$town2)->first()->load($zone1)[$zone1]['name'] == $town1) return true;
                else false;
            }
            if($zone2 == 'agence'){
                if(Agence::Where('name',$town2)->first()->load($zone1)[$zone1]['name'] == $town1) return true;
                else false;
            }
            if($zone2 == 'depart'){
                if(Depart::Where('name',$town2)->first()->load($zone1)[$zone1]['name'] == $town1) return true;
                else false;
            }
            if($zone2 == 'base'){
                if(Base::Where('name',$town2)->first()->load($zone1)[$zone1]['name'] == $town1) return true;
                else false;
            }
        }
    }
    //La fonction qui permet de filtrer les requêtes et reclammations GC
    private function filterByRole()
    {
        $user = Auth::user()->load('role');
        if(RenseignementController::contient($user->role,['admin','nation-gc']))return GC::With('User');
        else{
            if(RenseignementController::contient($user->role,['region-gc']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return GC::With('User')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['dex-gc']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return GC::With('User')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['agence-gc']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return GC::With('User')->whereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return GC::find(0);
        }
    }
    //La fonction d'exportation du fichier EXCEL
    public function ExcelExport(){
        //On crée l'object porteur
        $data = new \stdClass();
        //Le profil de l'utilisateur
        $user = self::addRole(Auth::user());
        //List des requêtes
        $data->request = $this->getVisibility($this->detail()->Where('type','request')
            ->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client'));
        //List non assignés
        $data->list = $this->getVisibility($this->detail()->Where('id_assign',0)->Where('resolve','<>','RESOLU')
            ->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client'));
        //List de mes tâches personnelles
        $data->my = $this->getVisibility($this->detail()->Where('id_assign',Auth::id())->Where('resolve','<>','RESOLU')
            ->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client'));
        //Liste de mes tâches résolues
        $data->myResolve = $this->getVisibility($this->detail()->Where('id_assign',Auth::id())->Where('resolve','RESOLU')
            ->Where('created_at','>=', DB::raw("'".NOW()."' - INTERVAL ".HomeController::$distance." MONTH"))
            ->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client'));
        //Liste des tâches non résolues de mon équipe
        $data->assign = $this->getVisibility($this->detail()->Where('id_assign','<>',Auth::id())->Where('id_assign','<>',0)
            ->Where('resolve','<>','RESOLU')->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client','user.role'));
        //Liste des tâches résolues de mon équipe
        $data->assignResolve = $this->getVisibility($this->detail()->Where('id_assign','<>',Auth::id())->Where('id_assign','<>',0)
            ->Where('created_at','>=', DB::raw("'".NOW()."' - INTERVAL ".HomeController::$distance." MONTH"))
            ->Where('resolve','RESOLU')->orderBy('created_at','DESC')->get()
            ->load('region','dex','agence','user','complaint','kam','client','user.role'));
        //On construit un objet avec les informations complémentaires qui s'y joignent
        //LES REQUETES
        $items = [];
        foreach ($data->request as $item){
            $items[] = ['region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),'agence'=>$this->getName($item->agence),
                'date'=>$item->complaint->date,'retard'=>$item->remind,'service_no'=>$item->complaint->service_no,'type'=>$item->complaint->complaint_type,
                'etat'=>$item->complaint->etat,'groupe'=>$this->getName($item->client),'client'=>$item->complaint->client,
                'Constat'=>$item->complaint->statut,'Type client'=>$item->complaint->costumer_type,'KAM'=>$this->getName($item->kam),
                'Agent déclaration'=>$item->complaint->create,'N° reclamation'=>$item->complaint->numero_rec,
                'commentaire'=>$item->complaint->comment];
        }
        $data->request = $items;
        //LES NON ASSIGNEES
        $items = [];
        foreach ($data->list as $item){
            $items[] = ['region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),'agence'=>$this->getName($item->agence),
                'date'=>$item->complaint->date,'retard'=>$item->remind,'service_no'=>$item->complaint->service_no,'type'=>$item->complaint->complaint_type,
                'etat'=>$item->complaint->etat,'groupe'=>$this->getName($item->client),'client'=>$item->complaint->client,
                'Constat'=>$item->complaint->statut,'Type client'=>$item->complaint->costumer_type,'KAM'=>$this->getName($item->kam),
                'Agent déclaration'=>$item->complaint->create,'N° reclamation'=>$item->complaint->numero_rec,
                'commentaire'=>$item->complaint->comment];
        }
        $data->list = $items;
        //MES TACHES NON RESOLUES
        $items = [];
        foreach ($data->my as $item){
            $items[] = ['region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),'agence'=>$this->getName($item->agence),
                'date'=>$item->complaint->date,'retard'=>$item->remind,'service_no'=>$item->complaint->service_no,'type'=>$item->complaint->complaint_type,
                'etat'=>$item->complaint->etat,'groupe'=>$this->getName($item->client),'client'=>$item->complaint->client,
                'Constat'=>$item->complaint->statut,'Type client'=>$item->complaint->costumer_type,'KAM'=>$this->getName($item->kam),
                'Agent déclaration'=>$item->complaint->create,'N° reclamation'=>$item->complaint->numero_rec,
                'commentaire'=>$item->complaint->comment];
        }
        $data->my = $items;
        //MON EQUIPES NON RESOLUES
        $items = [];
        foreach ($data->assign as $item){
            $items[] = ['region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),'agence'=>$this->getName($item->agence),
                'date'=>$item->complaint->date,'retard'=>$item->remind,'service_no'=>$item->complaint->service_no,'type'=>$item->complaint->complaint_type,
                'etat'=>$item->complaint->etat,'groupe'=>$this->getName($item->client),'client'=>$item->complaint->client,
                'Constat'=>$item->complaint->statut,'Maître d\'oeuvre'=>$this->getName($item->user),'Type client'=>$item->complaint->costumer_type,'KAM'=>$this->getName($item->kam),
                'Agent déclaration'=>$item->complaint->create,'N° reclamation'=>$item->complaint->numero_rec,
                'commentaire'=>$item->complaint->comment];
        }
        $data->assign = $items;
        //MES TACHES RESOLUES
        $items = [];
        foreach ($data->myResolve as $item){
            $items[] = ['region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),'agence'=>$this->getName($item->agence),
                'date'=>$item->complaint->date,'retard'=>$item->remind,'date clôture'=>$item->complaint->date_update,'service_no'=>$item->complaint->service_no,
                'type'=>$item->complaint->complaint_type,'etat'=>$item->complaint->etat,'groupe'=>$this->getName($item->client),'client'=>$item->complaint->client,
                'Constat'=>$item->complaint->statut,'Maître d\'oeuvre'=>$this->getName($item->user),'Type client'=>$item->complaint->costumer_type,'KAM'=>$this->getName($item->kam),
                'Agent déclaration'=>$item->complaint->create,'N° reclamation'=>$item->complaint->numero_rec,
                'commentaire'=>$item->complaint->comment];
        }
        $data->myResolve = $items;
        //MON EQUIPES RESOLUES
        $items = [];
        foreach ($data->assignResolve as $item){
            $items[] = ['region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),'agence'=>$this->getName($item->agence),
                'date'=>$item->complaint->date,'retard'=>$item->remind,'date clôture'=>$item->complaint->date_update,'service_no'=>$item->complaint->service_no,
                'type'=>$item->complaint->complaint_type,'etat'=>$item->complaint->etat,'groupe'=>$this->getName($item->client),'client'=>$item->complaint->client,
                'Constat'=>$item->complaint->statut,'Maître d\'oeuvre'=>$this->getName($item->user),'Type client'=>$item->complaint->costumer_type,'KAM'=>$this->getName($item->kam),
                'Agent déclaration'=>$item->complaint->create,'N° reclamation'=>$item->complaint->numero_rec,'commentaire'=>$item->complaint->comment];
        }
        $data->assignResolve = $items;

        return Excel::create('Grands Comptes', function($excel) use ($data,$user) {
            if($user->profil == 'kam-gc'){
                $excel->sheet('Requêtes créées', function($sheet) use ($data){
                    $sheet->fromArray($data->request);
                });
                $excel->sheet('Non assignées', function($sheet) use ($data){
                    $sheet->fromArray($data->list);
                });
                $excel->sheet('En cours', function($sheet) use ($data){
                    $sheet->fromArray($data->assign);
                });
                $excel->sheet('Résolues', function($sheet) use ($data){
                    $sheet->fromArray($data->assignResolve);
                });

            }else if($user->profil == 'manager-gc' || $user->profil == 'admin-gc'){
                $excel->sheet('Non assignées', function($sheet) use ($data){
                    $sheet->fromArray($data->list);
                });
                $excel->sheet('En cours', function($sheet) use ($data){
                    $sheet->fromArray($data->my);
                });
                $excel->sheet('Myteam request no resolve', function($sheet) use ($data){
                    $sheet->fromArray($data->assign);
                });
                $excel->sheet('Résolues', function($sheet) use ($data){
                    $sheet->fromArray($data->myResolve);
                });
                $excel->sheet('Myteam request resolve', function($sheet) use ($data){
                    $sheet->fromArray($data->assignResolve);
                });
            }else{
                $excel->sheet('En cours', function($sheet) use ($data){
                    $sheet->fromArray($data->my);
                });
                $excel->sheet('Résolues', function($sheet) use ($data){
                    $sheet->fromArray($data->myResolve);
                });
            }
        })->download('xlsx');
    }

    //Renvoi le nom si l'objet existe
    private function getName($objet){
        if($objet != null) return $objet->name;
        return $objet;
    }
    //Les données annexes pour les différents filtre lors de l'assignation
    public function data(Request $request){
        $item = new \stdClass();
        $item->user = self::addRole(Auth::user()->load('extra'));
        $item->regions = Region::all()->load('dex','agence');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region','agence');
        $item->agences = Agence::orderBy('name','ASC')->get()->load('region','dex');
        $item->clients = $this->clientManager($item->user->hab,$item->user->profil,$item->user->town,$request->assign);
        if($request->assign=='true'){
            set_time_limit(0);
            ini_set('memory_limit', '512M');
            $item->users = $this->users();
            $item->copies = Role::Where('name','gc')->Where('id','<>',Auth::id())->first()->load('same')->same;
            $query = $this->detail();
            if($item->user->profil ==='manager-gc' || $item->user->profil ==='admin-gc') $query->Where('id_assign',0);
            $item->gcs = $this->getVisibility($query->Where('resolve','<>','RESOLU')->select(DB::raw('*, false as tink'))
                ->orderBy('created_at','DESC')->get()->load('region','dex','agence','user','complaint','kam','client'));
        }else{
            $item->types = TypeRequest::all();
            $item->kam = $item->user->profil == 'kam-gc'?true:false;
            $item->costumers = Complaint::select('costumer_type as name')->groupBy('costumer_type')->orderBy('costumer_type','ASC')->get();
        }
        //On détermine
        return compact('item');
    }
    //Ajouter les informations complémentaires à l'utilisateur
    public static function addRole($user){
        $user = $user->load('role');
        if(RenseignementController::contient($user->role,['admin'])) $hab="admin";
        else if(RenseignementController::contient($user->role,['nation-gc'])) $hab="nation-gc";
        else if(RenseignementController::contient($user->role,['region-gc'])) $hab="region-gc";
        else if(RenseignementController::contient($user->role,['dex-gc'])) $hab="dex-gc";
        else $hab="agence-gc";

        if(RenseignementController::contient($user->role,['admin-gc'])) $role="admin-gc";
        else if(RenseignementController::contient($user->role,['manager-gc'])) $role="manager-gc";
        else if(RenseignementController::contient($user->role,['tech-gc'])) $role="tech-gc";
        else $role="kam-gc";

        $count = GC::Where('id_assign',$user->id)->Where('resolve','<>','RESOLU')->count();

        $user->profil = $role;
        $user->hab = $hab;
        $user->count = $count;
        return $user;
    }
    //Fonction pour avoir les clients ayant les instances dans la zone d'un manager
    public function clientManager($hab,$profil,$town,$assign){
        if($assign != 'true'){
            if($profil == 'kam-gc'){
                $kams = Kam::WhereIn('id',$this->getIdKam())->get()->load('client');
                $clients = new Collection();
                foreach ($kams as $kam)$clients = $clients->merge($kam->client);

            }
            else $clients = ClientGC::orderBy('name','ASC')->get();
        }else{
            if($hab == 'admin' || $hab == 'nation-gc'){
                $second = ClientGC::select('name')->WhereIn('id',GC::select('id_client as id')->Where('type','request')
                    ->Where('resolve','<>','RESOLU')->WhereIn('id_complaint',RequestGC::select('id')->get()
                        ->toArray())->get()->toArray());
                $first = Complaint::Select('costumer as name')->Where('etat','<>','RESOLU')->union($second);
                $clients = $first->groupBy('name')->orderBy('name','ASC')->get();
            }else{
                if($hab == 'region-gc') $city = "region";
                else if($hab == 'dex-gc') $city = "division";
                else $city = "agence";
                $second = ClientGC::Select('name')->WhereIn('id',GC::Select('id_client as id')->Where('type','request')
                    ->Where('resolve','<>','RESOLU')->WhereIn('id_complaint',RequestGC::select('id')->Where($city,$town)
                        ->get()->toArray())->get()->toArray());
                $first = Complaint::Select('costumer as name')->Where('etat','<>','RESOLU')->Where($city,$town)->union($second);
                $clients = $first->groupBy('name')->orderBy('name','ASC')->get();
            }
        }
        return $clients;
    }
    //Fonction qui permet de donner les informations venant de CMS d'un contrat
    public function getCms(Request $request){
        $item = \DB::select(\DB::raw('select a.id as agence, s.name as name
              from sumcons s join agences a on s.agence = a.name where s.nis_rad='.$request->service_no.' ORDER BY s.num_sum DESC'));
        return compact('item');
    }

    //La fonction qui permet de renvoyer l'id du kam ayant son nom
    public static function getIdKam(){
        return Kam::WhereIn('name',
            ExtraUser::Where('id_module',
                Module::Where('name','gc')->first()->id
            )->Where('id_user',Auth::id())->select('param')->get()->toArray()
        )->select('id')->get()->toArray();
    }

    //On affiche la visibilité des réclamations et requêtes
    private function getVisibility($gcs){
        return $gcs->filter(function ($gc){
            return $gc->complaint->visibility;
        })->values();
    }
}
