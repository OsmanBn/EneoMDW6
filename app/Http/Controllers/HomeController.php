<?php

namespace App\Http\Controllers;

use App\Connexion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Modules\GC\Http\Controllers\GCController;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\Supply\Http\Controllers\SupplyController;
use MongoDB\BSON\Timestamp;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    //Le chemin de stockage de fichiers
    public static $directory = '/';
    //La distance de date en mois
    public static $distance = '3*12';
    //La limite de données à afficher
    public static $limit = '1000';
    //La couleur de la tâche par défaut
    public static $color = '#2C75FF';
    //Image de fond pour la tâche par défaut
    public static $fond = 'mydailywork.png';

    public function __construct()
    {
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(120);
        //On modifie la mémoire maximale demandée pour la requête à 1Go
        ini_set('memory_limit', '512M');
        $this->middleware('auth');
    }

    /**
     * Show the application  dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        self::saveSession('home',explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'connexion');
        $user = Auth::user()->load('role');
        if(RenseignementController::contient($user->role,['task'])) return redirect(route('list-task'));
        if(RenseignementController::contient($user->role,['prepaid'])) return redirect(route('token-prepaid'));
        if(RenseignementController::contient($user->role,['incident'])) return redirect(route('list'));
        if(RenseignementController::contient($user->role,['rh'])) return redirect(route('list-besoin'));
        if(RenseignementController::contient($user->role,['freak'])) return redirect(route('list-freak'));
        if(RenseignementController::contient($user->role,['program'])) return redirect(route('list-one'));
        if(RenseignementController::contient($user->role,['gc'])){
            $user = GCController::addRole(Auth::user());
            if($user->profil == 'manager-gc' || $user->profil == 'admin-gc') return redirect(route('list-gc'));
            if($user->profil == 'kam-gc') return redirect(route('assign-gc'));
            if($user->profil == 'tech-gc') return redirect(route('my-gc'));
            return redirect(route('list-gc'));
        }
        if(RenseignementController::contient($user->role,['supply'])){
            $user = SupplyController::addRole(Auth::user());
            if($user->profil == 'leader-supply') return redirect(route('leader-supply'));
            return redirect(route('list-supply'));
        }
        if(RenseignementController::contient($user->role,['monitoring'])) return redirect(route('billing-monitoring'));
        if(RenseignementController::contient($user->role,['customer'])) return redirect(route('info-customer'));
        if(RenseignementController::contient($user->role,['dispatch'])) return redirect(route('cashier-dispatch'));
        if(RenseignementController::contient($user->role,['feeder'])) return redirect(route('list-feeder'));
        if(RenseignementController::contient($user->role,['authorization'])) return redirect(route('list-electrician-auth',['type'=>'all']));
        if(RenseignementController::contient($user->role,['cut'])) return redirect(route('list-cut'));
//        return redirect(route('profile'));
        return redirect(route('token-prepaid'));
    }
    public function profile()
    {
        return view('profile');
    }
    public function updatePhoto(Request $request)
    {
        $file = $request->file('photo');
        if ($file) {
            $user = User::where('id', $request->id)->first();
            $url = $file->store('public/photo');
            $user->photo = Storage::url($url);
            $user->save();
        }
        return view('profile');
    }
    public function changeProfile(Request $request)
    {
        $this->validate($request, [
            'password' => 'required',
            'newpassword' => 'required|min:8',
            'c-newpassword' => 'required|min:8|same:newpassword'
        ]);

        $user = Auth::user();
        if (Hash::check($request->password, $user->password)) {
            $user->password = bcrypt($request->newpassword);
            $user->save();
            return Session::flash('success', 'Votre mot de passe a été modifié avec success');
        }
        return response(json_encode(["errors" => ["password" => "Mot de passe incorrect!"]]), 422);
    }
    private static function getIpAdress(){
        if(!empty($_SERVER['HTTP_CLIENT'])){
            //ip from share internet
            $ip = $_SERVER['HTTP_CLIENT'];
        }elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            //ip pass from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else{
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    public static function saveSession($module,$session=null,$link=null,$request=null){
        $arr = [
            'id_user'=>Auth::id(),
            'hour'=>now(),
            'ip_adress'=>self::getIpAdress(),
            'session'=>$session,
            'module'=>$module,
            'link'=>$link,
            'request'=>$request
        ];
        Connexion::create($arr);
    }
}
