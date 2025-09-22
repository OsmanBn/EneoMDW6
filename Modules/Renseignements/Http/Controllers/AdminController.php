<?php

namespace Modules\Renseignements\Http\Controllers;

use App\Base;
use App\Cable;
use App\CableSlide;
use App\Cause;
use App\Degat;
use App\Depart;
use App\Dex;
use App\Http\Controllers\HomeController;
use App\Isolateur;
use App\IsolateurSlice;
use App\Poteau;
use App\Incident;
use App\PoteauSlice;
use App\Region;
use App\Stateholder;
use App\Statut;
use App\Transfo;
use App\TransfoSlice;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class adminController extends Controller
{
    private $module = "Admin-DMIR";
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Admin degat
    public function degat()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Degat::all();
        return view('renseignements::admin.degat',compact('items'));
    }

    public function saveDegat(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Degat::create($request->only('name'));
        return back();
    }

    public function updateDegat(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Degat::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteDegat($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_degat',$id)->get()->all())){
            Degat::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Constructeur
    public function constructeur()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Statut::all();
        return view('renseignements::admin.constructeur',compact('items'));
    }

    public function saveConstructeur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Statut::create($request->only('name'));
        return back();
    }

    public function updateConstructeur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Statut::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteConstructeur($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_statut',$id)->get()->all())){
            Statut::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Stateholder
    public function stateholder()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Stateholder::all();
        return view('renseignements::admin.stateholder',compact('items'));
    }

    public function saveStateholder(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Stateholder::create($request->only('name'));
        return back();
    }

    public function updateStateholder(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Stateholder::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteStateholder($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_stateholder',$id)->get()->all())){
            Stateholder::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Cause
    public function cause()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Cause::all();
        return view('renseignements::admin.cause',compact('items'));
    }

    public function saveCause(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Cause::create($request->only('name'));
        return back();
    }

    public function updateCause(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Cause::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteCause($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_cause',$id)->get()->all())){
            Cause::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Poteau
    public function poteau()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Poteau::all();
        return view('renseignements::admin.poteau',compact('items'));
    }

    public function savePoteau(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Poteau::create($request->only('name','price','id_type_reseau'));
        return back();
    }

    public function updatePoteau(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Poteau::find($request->id)->update($request->only('name','price'));
        return back();
    }

    public function deletePoteau($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(PoteauSlice::Where('id_poteau',$id)->get()->all())){
            Poteau::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Transfo
    public function transfo()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Transfo::all();
        return view('renseignements::admin.transfo',compact('items'));
    }

    public function saveTransfo(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Transfo::create($request->only('name','price','id_type_reseau'));
        return back();
    }

    public function updateTransfo(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Transfo::find($request->id)->update($request->only('name','price'));
        return back();
    }

    public function deleteTransfo($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(TransfoSlice::Where('id_transfo',$id)->get()->all())){
            Transfo::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Isolateur
    public function isolateur()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Isolateur::all();
        return view('renseignements::admin.isolateur',compact('items'));
    }

    public function saveIsolateur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Isolateur::create($request->only('name','price','id_type_reseau'));
        return back();
    }

    public function updateIsolateur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Isolateur::find($request->id)->update($request->only('name','price'));
        return back();
    }

    public function deleteIsolateur($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(IsolateurSlice::Where('id_isolateur',$id)->get()->all())){
            Isolateur::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Isolateur
    public function cable()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Cable::all()->load('reseau');
        return view('renseignements::admin.cable',compact('items'));
    }

    public function saveCable(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Cable::create($request->only('name','price','id_type_reseau'));
        return back();
    }

    public function updateCable(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Cable::find($request->id)->update($request->only('name','price'));
        return back();
    }

    public function deleteCable($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(CableSlide::Where('id_cable',$id)->get()->all())){
            Cable::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Region
    public function region()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Region::all();
        return view('renseignements::admin.region',compact('items'));
    }

    public function saveRegion(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Region::create($request->only('name'));
        return back();
    }

    public function updateRegion(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Region::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteRegion($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_region',$id)->get()->all())){
            Region::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Dex
    public function dex()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Dex::Where('id_region','<>',0)->get()->load('region');
        return view('renseignements::admin.dex',compact('items'));
    }

    public function saveDex(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Dex::create($request->only('name','id_region'));
        return back();
    }

    public function updateDex(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Dex::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteDex($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_dex',$id)->get()->all())){
            Dex::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Depart
    public function depart()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Depart::Where('id_region','<>',0);
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['region-incident']))
            $items->Where('id_region',Region::Where('name',$user->town)->first()->id);
        elseif (RenseignementController::contient($user->load('role')->role,['dex-incident']))
            $items->Where('id_dex',Dex::Where('name',$user->town)->first()->id);
        $items = $items->get()->load('region','dex');
        return view('renseignements::admin.depart',compact('items'));
    }

    public function saveDepart(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Depart::create($request->only('name','id_dex','id_region'));
        return back();
    }

    public function updateDepart(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Depart::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteDepart($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_depart',$id)->get()->all())){
            Depart::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin Base
    public function base()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Base::Where('id_region','<>',0);
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['region-incident']))
            $items->Where('id_region',Region::Where('name',$user->town)->first()->id);
        elseif (RenseignementController::contient($user->load('role')->role,['dex-incident']))
            $items->Where('id_dex',Dex::Where('name',$user->town)->first()->id);
        elseif (RenseignementController::contient($user->load('role')->role,['depart-incident']))
            $items->Where('id_depart',Depart::Where('name',$user->town)->first()->id);
        $items = $items->get()->load('region','dex');
        return view('renseignements::admin.base',compact('items'));
    }

    public function saveBase(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Base::create($request->only('name','id_dex','id_region','id_depart'));
        return back();
    }

    public function updateBase(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Base::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteBase($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Incident::Where('id_base',$id)->get()->all())){
            Base::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }
}