<?php

namespace Modules\GC\Http\Controllers;

use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\GC\Entities\RequestGC;
use Modules\GC\Entities\TypeRequest;

class AdminController extends Controller
{
    private $module = "Admin-GC";
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Admin type requête
    public function type()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $items = TypeRequest::all();
        return view('gc::admin.type',compact('items'));
    }

    public function saveType(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $item = TypeRequest::create($request->only('name'));
        return compact('item');
    }

    public function updateType(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        TypeRequest::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteType($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(empty(RequestGC::Where('id_type',$id)->get()->all())){
            TypeRequest::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }
}
