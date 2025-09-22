<?php

namespace Modules\Feeder\Http\Controllers;

use App\Http\Controllers\HomeController;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Feeder\Entities\Leader;
use Modules\Renseignements\Http\Controllers\RenseignementController;

class AdminController extends Controller
{

    private $module = 'Admin-Feeder';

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
    public function list()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $leaders = self::filterLeaderByRole()->orderBy('name','ASC')->get()->load('feeder');
        return view('feeder::admin.list', compact('leaders'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('feeder::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
    }

    /**
     * Show the specified resource.
     * @return Response
     */
    public function show()
    {
        return view('feeder::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit()
    {
        return view('feeder::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request)
    {
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy()
    {
    }


    public static function filterLeaderByRole()
    {
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-feeder']))return Leader::Where('visibility',true)->orderBy('name','ASC');
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-feeder']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Leader::Where('region',$user->town)->Where('visibility',true)->orderBy('name','ASC');
                    }
                }
            return Leader::find(0);
        }
    }
}
