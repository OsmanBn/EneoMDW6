<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Role;
use App\RoleUser;
use App\User;
//use App\Http\Controllers\Auth\ActiveDirectory;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/profile';

    protected $username = "matricule";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //On modifie le temps d'attente de la requête à 3 Min
        set_time_limit(180);
        //On modifie la mémoire maximale demandée pour la requête à 512Mo
        ini_set('memory_limit', '512M');
        $this->middleware('guest')->except('logout');
    }

    protected function accountType(Request $request)
    {
        if ($request->has('matricule')) {
            $this->username = "matricule";
        }
    }

    protected function redirect($link)
    {
        $this->redirectTo = $link;
    }

    public function login(Request $request)
    {
        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    public function username()
    {
        return $this->username;
    }

    /**
     * Validate the user login request.
     *
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    protected function validateLogin(Request $request)
    {
        $this->validate($request, [
            $this->username() => ['required', 'string'],
            'password' => 'required|string',
        ]);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    protected function attemptLogin(Request $request): bool
    {
        $credentials = $this->credentials($request);
        //Ajout/Modification/Vérification du module Prepaid
        $this->prepaid($credentials);
        //En cas de non soucis, on revient à la normale
        $user = User::where($this->username(), $credentials[$this->username()])->Where('create',true)->get();

        //On vérifie si le compte existe dans notre plateforme
        if (empty($user->all())) return false;

        $user = $user->first();
        //L'assignation de role de l'utilisateur
        $user->syncRoles([]);
        $user->syncPermissions([]);
        foreach ($user->load('role')->role as $bloc) {
            $user->assignRole($bloc->role->name);
            $user->fresh()->roles;
        }
        //On vérifie si l'utilisateur est un administrateur et a saisi le bon mot de passe
        if ($user->matricule === \config('app.admin') && Hash::check($credentials['password'], $user->password)) {
            $this->guard()->login($user, false);
            return true;
        } else
            //On vérifie avec l'annuaire des agents Eneo pour savoir si oui ou non l'utilisateur existe et il se connecte avec le compte agent Eneo.
            if ($this->connect_user(substr($user->email, 0, strpos($user->email, '@')), $credentials['password'])) {
//            if($user && Hash::check($credentials['password'], $user->password)) {
            $user->update(['password'=>bcrypt($credentials['password'])]);
            $this->guard()->login($user, false);
            return true;
        }
        return false;
    }


    private function connect_user($UserId, $pwd)
    {
        // Connexion au serveur
        $server = "ldap://10.250.90.8"; //"camlight.cm"; //"10.250.90.207";
        $port = '389';
        $connexion_serveur = ldap_connect($server, $port);
        if (!$connexion_serveur) return false;

        if ($connexion_serveur) {
            ldap_set_option($connexion_serveur, LDAP_OPT_PROTOCOL_VERSION, 3);
            ldap_set_option($connexion_serveur, LDAP_OPT_REFERRALS, 0);

            $userDn = trim($UserId) . "@camlight.cm";
            $userPw = $pwd;

            //Connexion identifiée au serveur
            try {
                $result = ldap_bind($connexion_serveur, $userDn, $userPw);
            } catch (\Exception $e) {
                return false;
            }

            if (!$result) {
                ldap_close($connexion_serveur);
                return false;
            } else {
                //Récupération des informations personnel de l'utilisateur
                //Definition du compte AD à chercher
                $samaccount = $UserId;
                $dn = "OU=Guests,OU=Cameroon,Dc=camlight,DC=cm";  //nom du domaine de recherche
                $filter = "(&(objectCategory=person)(objectclass=user)(sAMAccountName=$samaccount))";
                $attr = array("mail", "givenname", "sn"); //attributs à récuperer
                $results = ldap_search($connexion_serveur, $dn, $filter, $attr);

                $display = ldap_get_entries($connexion_serveur, $results);

                if ($display["count"] == 0) {
                    $dn = "OU=Eneo People,OU=People,OU=Cameroon,Dc=camlight,DC=cm";  //nom du domaine de recherche
                    $results = ldap_search($connexion_serveur, $dn, $filter, $attr);

                    $display = ldap_get_entries($connexion_serveur, $results);

                    if ($display["count"] == 0) return false;
                }
                //Ferméture du serveur
                ldap_close($connexion_serveur);
                return true;
            }
        } else return false;
        /******************* Fin de recherche dans l'active directory ******************/
    }

    //Permettre à tous les agents Eneo de pouvoir se connecter pour suivre le module Prepaid
    private function prepaid($credentials){
        //On supprime tous les utilisateurs qui se sont connectés sans module
        $this->deleteTmpUser();
        //On vérifie si l'utilisateur existe et est actif
        $user = User::where($this->username(), $credentials[$this->username()])->Where('create',true)->get();
        //Au cas où l'utilisateur est actif dans le système
        if(!empty($user->all())) return;
        //En cas où il n'est pas actif, nous vérifions s'il existe même inactif
        $user = User::where($this->username(), $credentials[$this->username()])->get();
        //Au cas où l'utilisateur a déjà été créé dans le système
        if(!empty($user->all())) return $user->first()->update(['create'=>true]);
        //Au cas où le client n'a jamais été dans la plateforme, on vérifie s'il est agent Eneo
        $agent = \DB::select(\DB::Raw("SELECT mail, sAMAccountName, cn, description
                                        FROM active_directories 
                                        WHERE (distinguishedName LIKE '%OU=Eneo People%') 
                                        AND (ISNULL(employeeID) OR employeeID = DESCRIPTION) 
                                        AND !ISNULL(DESCRIPTION)
                                        AND !ISNULL(mail)
                                        AND DESCRIPTION='{$credentials[$this->username()]}'"));
        //Au cas où il n'existe pas, on le crée ainsi que le profil prepaid
        if(!empty($agent)) return User::create([
                'name' => $agent[0]->cn,
                'town' => 'CAMEROUN',
                'create'=> true,
                'email' => $agent[0]->mail,
                'matricule' => $credentials[$this->username()],
                'password' => bcrypt($agent[0]->description),
            ]);
        return;
    }

    //Pour toutes connexions, nous supprimons tous ceux qui n'ont pas de role
    private function deleteTmpUser(){
        $users = User::Where('create',true)->Where('updated_at','<=',\DB::raw('SYSDATE() + INTERVAL -1 DAY'))->get()->load('role');
        foreach ($users as $user){
            if($user->role->count() == 0) $user->update(['create'=>false]);
        }
        return;

    }
}
