<?php

namespace Modules\CutOff\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\CutOff\Entities\CompanyCut;
use Modules\CutOff\Entities\Cut;
use Modules\CutOff\Entities\TeamCut;
use Modules\Freak\Entities\Agence;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use phpDocumentor\Reflection\Types\This;

class AdminController extends Controller
{
    private $module = "Admin-Cut";
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Admin des entreprises
    public function company()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = CompanyCut::orderBy('name','ASC')->get();
        return view('cutoff::admin.company',compact('items'));
    }


    public function saveCompany(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = CompanyCut::create($request->only('name'));
        return compact('item');
    }

    public function updateCompany(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        CompanyCut::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteCompany($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(TeamCut::Where('id_company',$id)->get()->all())){
            CompanyCut::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin des équipes
    public function team(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = self::filterByRole()->orderBy('name','ASC')->get();
        return view('cutoff::admin.team',compact('items'));
    }

    public function saveTeam(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = TeamCut::create($request->only('name','id_region','id_company','id_dex','id_agence'));
        if($item->id < 10) $item->update(['code'=>'TE00'.$item->id]);
        else if($item->id >= 10 and $item->id <100) $item->update(['code'=>'TE0'.$item->id]);
        else if($item->id >= 100 and $item->id <1000) $item->update(['code'=>'TE'.$item->id]);
        else if($item->id >= 1000) $item->update(['code'=>'T'.$item->id]);
        return compact('item');
    }

    public function editTeam($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $team = TeamCut::find($id)->load('company','region','agence','dex');
        return view('cutoff::admin.updateTeam',compact('team'));
    }

    public function updateTeam(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = TeamCut::find($request->id)
            ->update($request->only('name','id_region','id_company','id_dex','id_agence'));
        return compact('item');
    }

    public function deleteTeam($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Cut::Where('id_team',$id)->get()->all())){
            TeamCut::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //La fonction qui permet de filtrer les requêtes et reclammations GC
    public static function filterByRole()
    {
        $user = Auth::user()->load('role');
        if(RenseignementController::contient($user->role,['admin','nation-cut']))return TeamCut::With('Company');
        else{
            if(RenseignementController::contient($user->role,['region-cut']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return TeamCut::With('Company')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['dex-cut']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return TeamCut::With('Company')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['agence-cut']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return TeamCut::With('Company')->whereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return TeamCut::find(0);
        }
    }
}
