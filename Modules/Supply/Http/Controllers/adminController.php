<?php

namespace Modules\Supply\Http\Controllers;

use App\Http\Controllers\HomeController;
use App\Module;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Freak\Entities\ExtraUser;
use Modules\Supply\Entities\BuyerSupply;
use Modules\Supply\Entities\DirectionSupply;
use Modules\Supply\Entities\StatutSupply;
use Modules\Supply\Entities\Supply;

class adminController extends Controller
{

    private $module = 'Admin-Supply';
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Retourner tous les id des enfants rattachés à un parent donné
    private function children($parent){
        $id = [$parent->id];
        if(!$parent->load('children')->children->isEmpty())
            foreach ($parent->load('children')->children as $child){
                $id = array_merge($id,$this->children($child));
            }
        return $id;
    }

    //Admin Direction
    public function direction()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = SupplyController::myDirection()->get();
        return view('supply::admin.direction',compact('items'));
    }

    public function saveDirection(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = DirectionSupply::create($request->only('name','id_parent'));
        return compact('item');
    }

    public function updateDirection(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        DirectionSupply::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteDirection($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Supply::Where('id_direction',$id)->get()->all())){
            DirectionSupply::find($id)->update(['visibility'=>false]);
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Buyer
    public function buyer()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = BuyerSupply::Where('visibility',true)->get();
        return view('supply::admin.buyer',compact('items'));
    }

    public function saveBuyer(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = BuyerSupply::create($request->only('name'));
        return compact('item');
    }

    public function updateBuyer(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        BuyerSupply::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteBuyer($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Supply::Where('id_buyer',$id)->get()->all())){
            BuyerSupply::find($id)->update(['visibility'=>false]);
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Statut
    public function statut()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = StatutSupply::all();
        return view('supply::admin.statut',compact('items'));
    }

    public function saveStatut(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $level = StatutSupply::orderBy('level','DESC')->first()->level;
        $item = StatutSupply::create(array_merge($request->only('name'),['level'=>$level+3]));
        return compact('item');
    }

    public function updateStatut(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        StatutSupply::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteStatut($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Supply::Where('id_statut',$id)->get()->all()) && StatutSupply::find($id)->level>37){
            StatutSupply::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }
}
