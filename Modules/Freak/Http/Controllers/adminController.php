<?php

namespace Modules\Freak\Http\Controllers;

use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Freak\Entities\Anomalie;
use Modules\Freak\Entities\Action;
use Modules\Freak\Entities\Activity;
use Modules\Freak\Entities\Fil;
use Modules\Freak\Entities\Freak;
use Modules\Freak\Entities\Type;
use Modules\Freak\Entities\Equipe;
use Modules\Freak\Entities\TypeCms;

class adminController extends Controller
{

    private $module = 'Admin-Fraude';
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Admin Compteur
    public function compteur()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = TypeCms::all();
        return view('freak::admin.compteur',compact('items'));
    }

    public function saveCompteur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = TypeCms::create($request->only('name'));
//        return compact('item');
        return back();
    }

    public function updateCompteur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        TypeCms::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteCompteur($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Freak::Where('id_type_cms',$id)->get()->all())){
            TypeCms::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin anomalie
    public function anomalie()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Anomalie::all();
        return view('freak::admin.anomalie',compact('items'));
    }

    public function saveAnomalie(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = Anomalie::create($request->only('name'));
        return compact('item');
        //return back();
    }

    public function updateAnomalie(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Anomalie::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteAnomalie($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Freak::Where('id_anomalie',$id)->get()->all())){
            Anomalie::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin fil
    public function fil()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Fil::all();
        return view('freak::admin.fil',compact('items'));
    }

    public function saveFil(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = Fil::create($request->only('name'));
        return compact('item');
        //return back();
    }

    public function updateFil(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Fil::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteFil($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Freak::Where('id_fil',$id)->get()->all())){
            Fil::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Type
    public function type()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Type::all();
        return view('freak::admin.type',compact('items'));
    }

    public function saveType(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = Type::create($request->only('name'));
        return compact('item');
        //return back();
    }

    public function updateType(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Type::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteType($id){
        if(empty(Freak::Where('id_type',$id)->get()->all())){
            Type::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Equipe
    public function equipe()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');

        $items = FreakController::filterTeamByRole()->orderBy('name','ASC')->get()->load('region','dex');
        return view('freak::admin.equipe',compact('items'));
    }

    public function saveEquipe(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = Equipe::create($request->only('name','id_region','id_dex'));
        return compact('item');
    }

    public function updateEquipe(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Equipe::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteEquipe($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Freak::Where('id_equipe',$id)->get()->all())){
            Equipe::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Action
    public function action()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Action::all();
        return view('freak::admin.action',compact('items'));
    }

    public function saveAction(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = Action::create($request->only('name','type'));
        return compact('item');
        //return back();
    }

    public function updateAction(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Action::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteAction($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Freak::Where('id_action',$id)->get()->all()) && empty(Freak::Where('id_entreprise',$id)->get()->all())){
            Action::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Activity
    public function activity()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Activity::all();
        return view('freak::admin.activity',compact('items'));
    }

    public function saveActivity(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = Activity::create($request->only('name'));
        return compact('item');
        //return back();
    }

    public function updateActivity(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Activity::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteActivity($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Freak::Where('id_activity',$id)->get()->all())){
            Activity::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }
}
