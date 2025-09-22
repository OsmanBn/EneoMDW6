<?php

namespace Modules\RH\Http\Controllers;

use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\RH\Entities\Ast;
use Modules\RH\Entities\Besoin;
use Modules\RH\Entities\Categorie;
use Modules\RH\Entities\Feuille;
use Modules\RH\Entities\Grade;

class adminController extends Controller
{
    private $module = "Admin-RH";
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Admin organisation
    public function organisation()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Feuille::orderBy('id_parent','ASC')->get()->load('children','region');
        return view('rh::admin.organisation',compact('items'));
    }

    public function saveOrganisation(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Feuille::create($request->only('name','id_parent','id_region'));
        return back();
    }

    public function updateOrganisation(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Feuille::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteOrganisation($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Besoin::Where('id_feuille',$id)->get()->all()) && empty(Feuille::Where('id_parent',$id)->get()->all())){
            Feuille::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin cadre
    public function grade()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Grade::all();
        return view('rh::admin.grade',compact('items'));
    }

    public function saveGrade(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Grade::create($request->only('name'));
        return back();
    }

    public function updateGrade(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Grade::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteGrade($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Besoin::Where('id_grade',$id)->get()->all())){
            Grade::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin categorie
    public function categorie()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Categorie::all();
        return view('rh::admin.categorie',compact('items'));
    }

    public function saveCategorie(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Categorie::create($request->only('name'));
        return back();
    }

    public function updateCategorie(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Categorie::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteCategorie($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Besoin::Where('id_categorie',$id)->get()->all())){
            Categorie::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    //Admin ast
    public function ast()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = Ast::all();
        return view('rh::admin.ast',compact('items'));
    }

    public function saveAst(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Ast::create($request->only('name'));
        return back();
    }

    public function updateAst(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Ast::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteAst($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(Besoin::Where('id_ast',$id)->get()->all())){
            Ast::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }
}
