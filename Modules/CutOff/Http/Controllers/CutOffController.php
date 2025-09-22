<?php

namespace Modules\CutOff\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Region;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\CutOff\Entities\CompanyCut;
use Modules\CutOff\Entities\Cut;
use Modules\CutOff\Entities\TeamCut;
use Modules\Freak\Entities\Agence;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\CutOff\Http\Controllers\adminController;

class CutOffController extends Controller
{
    use DispatchesJobs;
    private $module = "Coupure/Rémise";
    private $group = ['COUPURE','REMISE'];
    private $nombre = 3;
    public function __construct()
    {
        $this->middleware('auth');

    }

    //La liste des affectations coupures/remises imprimées non assignées
    public function list(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $cuts = $this->filterByRole()->Where('id_team',0)
            ->Where('resolve','BEING PROCESSED')
            ->WhereIn('category',$this->group)
            ->orderBy('created_at','DESC')
            ->limit(HomeController::$limit*$this->nombre)->get()
            ->load('region','dex','agence','cut');
        return view('cutoff::pages.list',compact('cuts'));
    }

    //La liste des affectations coupures remises imprimées en cours
    public function processlist(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $cuts = $this->filterByRole()->Where('id_team','<>',0)
            ->Where('resolve','BEING PROCESSED')
            ->WhereIn('category',$this->group)
            ->orderBy('created_at','DESC')
            ->limit(HomeController::$limit*$this->nombre)->get()
            ->load('region','dex','agence','cut','team');
        return view('cutoff::pages.assignList',compact('cuts'));
    }

    //La liste des affectations coupures
    public function cutList(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $cuts = $this->filterByRole()
            ->Where('resolve','<>','RESOLVED')
            ->Where('category','COUPURE')
            ->orderBy('created_at','DESC')
            ->limit(HomeController::$limit*$this->nombre)->get()
            ->load('region','dex','agence','cut');
        return view('cutoff::pages.cutList',compact('cuts'));
    }

    //La liste des affectations remises
    public function discountList(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $cuts = $this->filterByRole()
            ->Where('resolve','<>','RESOLVED')
            ->Where('category','REMISE')
            ->orderBy('created_at','DESC')
            ->limit(HomeController::$limit*$this->nombre)->get()
            ->load('region','dex','agence','cut');
        return view('cutoff::pages.discountList',compact('cuts'));
    }

    //La liste des affectations coupures remises résolues
    public function resolve(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $cuts = $this->filterByRole()
            ->Where('resolve','RESOLVED')
            ->WhereIn('category',$this->group)
            ->orderBy('created_at','DESC')
            ->limit(HomeController::$limit*$this->nombre)->get()
            ->load('region','dex','agence','cut');
        return view('cutoff::pages.resolve',compact('cuts'));
    }

    public function assign(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('cutoff::pages.assign');
    }

    public function teamAssign(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        foreach ($request->id_cut as $id_cut){
            $cut = Cut::find($id_cut);
            if($cut->id_assign != 0) continue;
            $cut->update(['id_assigner'=>Auth::id(),'id_team'=>$request->id_team]);
        }
        return back()->with('success','assignation réussie');
    }
    //Les fonctions annexes
    //La fonction permettant de ressortir les données élementaires
    public function data(Request $request){
        $item = new \stdClass();
        $item->user = Auth::user()->load('extra','role');
        $item->regions = Region::all()->load('dex','agence');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region','agence');
        $item->agences = Agence::orderBy('name','ASC')->get()->load('region','dex');
        $item->companies = CompanyCut::orderBy('name','ASC')->get()->load('team');
        $item->teams = $this->team($item->user);
        $item->categories = Cut::select('category as name')->groupBy('category')->orderBy('category','ASC')->get();
        $item->types = Cut::select('type as name')->groupBy('type')->orderBy('type','ASC')->get();
        if($request->assign=='true'){
            $item->cuts = $this->filterByRole()->Where('id_team',0)
                ->Where('resolve','BEING PROCESSED')
                ->select(DB::raw('*, false as tink'))->orderBy('created_at','DESC')
                ->limit(HomeController::$limit*$this->nombre)->get()
                ->load('region','dex','agence','cut');
        }
        return compact('item');
    }

    //les équipes de la zone
    private function team($user){
        $my = AdminController::filterByRole()->orderBy('name','ASC');
        if(RenseignementController::contient($user->role,['region-cut'])){
            $my = $this->nation($my);
        }
        else if(RenseignementController::contient($user->role,['dex-cut'])){
            $my = $this->nation($my);
            $my = $this->region($my,$user);
        }
        else if(RenseignementController::contient($user->role,['agence-cut'])){
            $my = $this->nation($my);
            $my = $this->region($my,$user);
            $my = $this->dex($my,$user);
        }
        return $my->get()->load('region','dex','agence','company');
    }

    private function nation($my){
        $nation = TeamCut::Where('id_region',0)->Where('id_dex',0)->Where('id_agence',0);
        return $my->union($nation);
    }

    private function region($my,$user){
        $id = Agence::Where('name',$user->town)->first()->load('region')->region->id;
        $region = TeamCut::Where('id_dex',0)->Where('id_agence',0)->Where('id_region',$id);
        return $my->union($region);
    }

    private function dex($my,$user){
        $id = Agence::Where('name',$user->town)->first()->load('dex')->dex->id;
        $dex = TeamCut::Where('id_agence',0)->Where('id_dex',$id);
        return $my->union($dex);
    }

    //La fonction qui permet de filtrer les requêtes et reclammations GC
    private function filterByRole()
    {
        $user = Auth::user()->load('role');
        if(RenseignementController::contient($user->role,['admin','nation-cut']))return Cut::With('Cut');
        else{
            if(RenseignementController::contient($user->role,['region-cut']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Cut::With('Cut')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['dex-cut']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return Cut::With('Cut')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['agence-cut']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return Cut::With('Cut')->whereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return Cut::find(0);
        }
    }

    //La fonction d'exportation du fichier EXCEL des non assignées
    public function ExcelExportUnAssgin(){
        //On crée l'object porteur
        $data = new \stdClass();
        //Le profil de l'utilisateur
        $user = Auth::user();
        //List des non assignées
        $data->process = $this->filterByRole()->Where('id_team','<>',0)
            ->Where('resolve','BEING PROCESSED')
            ->WhereIn('category',$this->group)
            ->orderBy('created_at','DESC')
            ->limit(HomeController::$limit*$this->nombre)->get()
            ->load('region','dex','agence','cut','team');
        //On construit un objet avec les informations complémentaires qui s'y joignent
        //LES REQUETES
        $items = [];
        foreach ($data->request as $item){
            $items[] = [];
        }

        return Excel::create('Coupures/Rémises', function($excel) use ($data,$user) {
                $excel->sheet('Liste', function($sheet) use ($data){
                    $sheet->fromArray($data->request);
                });
        })->download('xlsx');
    }
}
