<?php

namespace Modules\Authorization\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Authorization\Entities\Contractor;
use Modules\Authorization\Entities\Electrician;
use Modules\Authorization\Entities\Exploitation;
use Modules\Authorization\Entities\FunctionElectrician;
use Modules\Authorization\Entities\Habilitation;
use Modules\Authorization\Entities\OrganeAuthorization;
use Modules\Authorization\Entities\PurposeTraining;
use Modules\Authorization\Entities\Session;
use Modules\Authorization\Entities\Top200;
use Modules\Authorization\Entities\Training;
use Modules\Authorization\Entities\TypeTraining;
use Modules\Renseignements\Http\Controllers\RenseignementController;

class AdminController extends Controller
{

    private $module = 'Admin-Authorization';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '1024M');
        $this->middleware('auth');
    }

    //Admin contractants
    public function contractor()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = Contractor::all();
        return view('authorization::admin.contractor', compact('items'));
    }

    public function savecontractor(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Contractor::create($request->only('name'));
        return back();
    }

    public function updatecontractor(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Contractor::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletecontractor($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        if (empty(Electrician::Where('id_contractor', $id)->get()->all())) {
            Contractor::find($id)->delete();
            return back()->with('success', 'Suppression avec sucess');
        } else return back()->with('error', 'Cet élément est utilisé');
    }

    //Admin contractants
    public function habilitation()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = Habilitation::all();
        return view('authorization::admin.habilitation', compact('items'));
    }

    public function savehabilitation(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Habilitation::create($request->only('name'));
        return back();
    }

    public function updatehabilitation(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Habilitation::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletehabilitation($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        if (empty(Session::Where('id_habilitation', $id)->get()->all())) {
            Habilitation::find($id)->delete();
            return back()->with('success', 'Suppression avec sucess');
        } else return back()->with('error', 'Cet élément est utilisé');
    }


    //Admin function
    public function function ()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = FunctionElectrician::all();
        return view('authorization::admin.function', compact('items'));
    }

    public function savefunction(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        FunctionElectrician::create($request->only('name'));
        return back();
    }

    public function updatefunction(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        FunctionElectrician::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletefunction($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        if (empty(Electrician::Where('id_function', $id)->get()->all())) {
            FunctionElectrician::find($id)->delete();
            return back()->with('success', 'Suppression avec sucess');
        } else return back()->with('error', 'Cet élément est utilisé');
    }


    //Admin Type
    public function type()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = TypeTraining::all();
        return view('authorization::admin.type', compact('items'));
    }

    public function savetype(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        TypeTraining::create($request->only('name'));
        return back();
    }

    public function updatetype(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        TypeTraining::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletetype($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        if (empty(Training::Where('id_type', $id)->get()->all())) {
            TypeTraining::find($id)->delete();
            return back()->with('success', 'Suppression avec sucess');
        } else return back()->with('error', 'Cet élément est utilisé');
    }


    //Admin Purpose
    public function purpose()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = PurposeTraining::all();
        return view('authorization::admin.purpose', compact('items'));
    }

    public function savepurpose(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        PurposeTraining::create($request->only('name'));
        return back();
    }

    public function updatepurpose(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        PurposeTraining::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletepurpose($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        if (empty(Training::Where('id_purpose', $id)->get()->all())) {
            PurposeTraining::find($id)->delete();
            return back()->with('success', 'Suppression avec sucess');
        } else return back()->with('error', 'Cet élément est utilisé');
    }

    //Admin Exploitation
    public function exploitation()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = $this->filterExploitationByRole()->get()->load('region', 'dex');
        return view('authorization::admin.exploitation', compact('items'));
    }

    public function saveexploitation(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Exploitation::create($request->only('id_region', 'id_dex', 'name','chief'));
        return back();
    }

    public function updateexploitation(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Exploitation::find($request->id)->update($request->only('name','chief'));
        return back();
    }

    public function deleteexploitation($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        if (empty(Electrician::Where('id_exploitation', $id)->get()->all())) {
            Exploitation::find($id)->delete();
            return back()->with('success', 'Suppression avec sucess');
        } else return back()->with('error', 'Cet élément est utilisé');
    }

    //Admin TOP 200
    public function top()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = Top200::all();
        return view('authorization::admin.top', compact('items'));
    }

    public function savetop(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Top200::create($request->only('name', 'email'));
        return back();
    }

    public function updatetop(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Top200::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deletetop($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        Top200::find($id)->delete();
        return back()->with('success', 'Suppression avec sucess');
    }

    //Admin Centre
    public function organe()
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'show');
        $items = OrganeAuthorization::all();
        return view('authorization::admin.organe', compact('items'));
    }

    public function saveorgane(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        OrganeAuthorization::create($request->only('name'));
        return back();
    }

    public function updateorgane(Request $request)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        OrganeAuthorization::find($request->id)->update($request->only('name'));
        return back();
    }

    public function deleteorgane($id)
    {
        HomeController::saveSession($this->module, explode('=', explode(';', $_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'], 'write');
        if (empty(Session::Where('id_center', $id)->get()->all())) {
            OrganeAuthorization::find($id)->delete();
            return back()->with('success', 'Suppression avec sucess');
        } else return back()->with('error', 'Cet élément est utilisé');
    }

    //Function Annexes

    private function filterExploitationByRole()
    {
        $user = Auth::user()->load('role');
        if (RenseignementController::contient($user->role, ['admin', 'nation-authorization'])) return Exploitation::OrderBy('created_at', 'ASC');
        else {
            if (RenseignementController::contient($user->role, ['region-authorization']))
                foreach (Region::all()->all() as $region) {
                    if ($region->name == $user->town) {
                        return Exploitation::whereHas('Region', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            if (RenseignementController::contient($user->role, ['dex-authorization']))
                foreach (Dex::all()->all() as $dex) {
                    if ($dex->name == $user->town) {
                        return Exploitation::whereHas('Dex', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            return Exploitation::find(0);
        }
    }
}
