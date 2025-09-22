<?php

namespace Modules\Prepaid\Http\Controllers;

use App\Http\Controllers\HomeController;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Freak\Entities\Sumcon;
use Modules\Prepaid\Entities\Token;

class PrepaidController extends Controller
{
    use DispatchesJobs;
    private $module = 'Prepaid';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '164M');
        $this->middleware('auth');
    }

    public function token()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('prepaid::pages.token');
    }


    //Les fonctions annexes
    public function getRefill(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $item = new \stdClass();
        $infos = new \stdClass();
        $purshages = Token::Where(function ($query) use ($request){
            if($request->nis_rad !== null) $query->Where('nis_rad',$request->nis_rad);
            if($request->num_apa !== null) $query->Where('num_apa',$request->num_apa);
            if($request->token !== null) $query->Where('token',$request->token);
        })->limit(HomeController::$limit)->orderBy('date','DESC')
            ->get();
        if($request->nis_rad !== null ||  $request->num_apa !== null || count($purshages)!= 0){
            $infos = Sumcon::Where(function ($query) use($request){
                if($request->nis_rad !== null) $query->Where('nis_rad',$request->nis_rad);
                if($request->num_apa !== null) $query->Where('compteur',$request->num_apa);
            })->orWhere(function ($query) use ($purshages) {
                if(count($purshages)!= 0) $query->orWhere('nis_rad',$purshages[0]->nis_rad);
            })->first();
        }

        $item->infos = $infos;
        $item->purshages = $purshages;
        return compact('item');
    }

}
