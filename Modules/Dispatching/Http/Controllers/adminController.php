<?php

namespace Modules\Dispatching\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Dispatching\Entities\CashierDispatch;
use Modules\Dispatching\Entities\Dispatch;
use Modules\Dispatching\Entities\FunctionAgencyDispatch;
use Modules\Dispatching\Entities\StaffAgencyDispatch;
use Modules\Dispatching\Entities\StaffRelaunch;
use Modules\Dispatching\Entities\TeamDispatch;
use Modules\Freak\Entities\Agence;
use Modules\Renseignements\Http\Controllers\RenseignementController;

class AdminController extends Controller
{
    //Admin controller of Dispatching module
    private $module = 'Admin-Dispatch';
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Admin function
    public function function()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = FunctionAgencyDispatch::all();
        return view('dispatching::admin.function',compact('items'));
    }

    public function savefunction(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        FunctionAgencyDispatch::create($request->only('name'));
        return back();
    }

    public function updatefunction(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        FunctionAgencyDispatch::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletefunction($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(StaffAgencyDispatch::Where('id_function',$id)->get()->all())&& empty(TeamDispatch::Where('id_function',$id)->get()->all())){
            FunctionAgencyDispatch::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }


    //Admin team
    public function team(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = self::filterTeamByRole(Auth::user()->load('role'))->get()->load('region','dex','agence','function');
        return view('dispatching::admin.team',compact('items'));
    }

    public function saveteam(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        TeamDispatch::create($request->only('name','id_region','id_dex','id_agence','id_function'));
        return back();
    }

    public function updateteam(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        TeamDispatch::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteteam($id){
    HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
        $_SERVER['REQUEST_URI'],'write');
        TeamDispatch::find($id)->update(['visibility'=>false]);
        return back()->with('success','Suppression avec sucess');
    }


    //Admin Staff Agency
    public function staffagency()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = self::filterStaffByRole(Auth::user()->load('role'))->Where('visibility',true)->get()->load('region','dex','agence','function');
        return view('dispatching::admin.staffagency',compact('items'));
    }

    public function savestaffagency(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        StaffAgencyDispatch::create($request->only('name','id_region','id_dex','id_agence','id_function'));
        return back();
    }

    public function updatestaffagency(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        StaffAgencyDispatch::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletestaffagency($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        StaffAgencyDispatch::find($id)->update(['visibility'=>false]);
        return back()->with('success','Suppression avec sucess');
    }

    //Admin Staff Email
    public function relaunch()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = self::filterRelaunchByRole()->Where('visibility',true)->get()->load('region','dex','agence');
        return view('dispatching::admin.relaunch',compact('items'));
    }

    public function saverelaunch(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(StaffRelaunch::Where('email',$request->email)->get()->all())){
            $arr = array_merge($request->only('name','id_region','id_dex','id_agence','email'),['created_by'=>Auth::id(),'updated_by'=>Auth::id()]);
            StaffRelaunch::create($arr);
        }else if(empty(StaffRelaunch::Where('email',$request->email)->Where('editable',false)->get()->all())){
            $arr = array_merge($request->only('name','id_region','id_dex','id_agence','email'),['visibility'=>true,'updated_by'=>Auth::id()]);
            StaffRelaunch::Where('email',$request->email)->update($arr);
        }
        return back();
    }

    public function updaterelaunch(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge($request->only('name'),['updated_by'=>Auth::id()]);
        StaffRelaunch::find($request->id)->update($arr);
        return back();
    }

    public function deleterelaunch($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
            StaffRelaunch::find($id)->update(['visibility'=>false]);
            return back()->with('success','Suppression avec sucess');
    }

    //Les fonctions annexes
    //La fonction qui permet de filter le rôle ou le niveau d'habilitation de l'utilisateur pour en ressortir les équipes de la zone
    public static function filterTeamByRole($user)
    {
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-dispatch']))return TeamDispatch::With('region');
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-dispatch']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return TeamDispatch::WhereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-dispatch']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return TeamDispatch::WhereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['agence-dispatch']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return TeamDispatch::WhereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return TeamDispatch::find(0);
        }
    }

    //La fonction qui permet de filter le rôle ou le niveau d'habilitation de l'utilisateur pour en ressortir le staff de la zone
    public static function filterStaffByRole($user)
    {

        if(RenseignementController::contient($user->load('role')->role,['admin','nation-dispatch']))return StaffAgencyDispatch::With('region');
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-dispatch']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return StaffAgencyDispatch::WhereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-dispatch']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return StaffAgencyDispatch::WhereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['agence-dispatch']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return StaffAgencyDispatch::WhereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return StaffAgencyDispatch::find(0);
        }
    }

    //La fonction qui permet de filter le rôle ou le niveau d'habilitation de l'utilisateur pour en ressortir les relances de la zone
    public static function filterRelaunchByRole()
    {
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-dispatch']))return StaffRelaunch::With('region');
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-dispatch']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return StaffRelaunch::WhereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-dispatch']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return StaffRelaunch::WhereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['agence-dispatch']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return StaffRelaunch::WhereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return StaffRelaunch::find(0);
        }
    }
}
