<?php

namespace App\Http\Controllers;


use App\Base;
use App\Cause;
use App\Degat;
use App\Depart;
use App\Dex;
use App\HRoleUser;
use App\Isolateur;
use App\Jobs\importExcelFile;
use App\Module;
use App\Password;
use App\Poteau;
use App\Region;
use App\Role;
use App\RoleUser;
use App\Rules\OldPassword;
use App\Stateholder;
use App\Statut;
use App\Transfo;
use App\User;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Freak\Entities\Agence;
use Modules\Freak\Entities\Equipe;
use Modules\Freak\Entities\ExtraUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\MailController;
use Modules\GC\Entities\GC;
use Modules\GC\Entities\Kam;
use Modules\Program\Http\Controllers\ProgramController;
use Modules\Supply\Entities\BuyerSupply;
use Modules\Supply\Entities\DirectionSupply;
use Modules\ToDoList\Entities\Group;
use Modules\ToDoList\Entities\GroupUser;

class UserController extends Controller
{
    use DispatchesJobs;
    private $module = 'Administration';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '1024M');
        $this->middleware('auth');
    }

    public function getData(){

        $item = $this->table();
        return compact('item');
    }

    private function table()
    {
        $item = new \stdClass();
        $item->regions = Region::all()->load('dex','agence','depart','base');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region','agence','depart','base');
        $item->agences = Agence::orderBy('name','ASC')->get()->load('region','dex');
        $item->departs = Depart::Where('id_region','!=',0)->get()->load('region','dex','base');
        $item->bases = Base::Where('id_region','!=',0)->get()->load('region','dex','depart');
        $item->equipes = Equipe::select(\DB::raw('MAX(id) as id'),'name')->groupBy('name')->orderBy('name','ASC')->get();
        $item->gestions = Kam::WhereIn('id',GC::select('id_kam'))->orderBy('name','ASC')->get();
        $item->directions = DirectionSupply::Where('visibility',true)->orderBy('name','ASC')->get();
        $item->buyers = BuyerSupply::Where('visibility',true)->orderBy('name','ASC')->get();
        $item->user = Auth::user()->load('role');
        return $item;
    }

    public function index(){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $users = User::Where('create',true)->get()->load('first','second','role.role');
        return view('users',compact('users'));
    }

    public function create (Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $create = true;
        $arr = array_merge(['create'=>$create,'updated_by'=>Auth::id()],$request->only('name','email','matricule','town'));
        $token = str_random('64');

        if(empty(User::Where('email',$request->email)->get()->all())){
            $user = User::create(array_merge($arr,['created_by'=>Auth::id()]));
            $user->password = bcrypt(\config('app.password'));
            $user->save();
        }else{
            User::Where('email',$request->email)->update($arr);
            $user = User::Where('email',$request->email)->first();
            //La déassignation de role de l'utilisateur dans l'application
            foreach ($user->load('role')->role as $bloc){
                $user->removeRole($bloc->role->name);
                $user->fresh()->roles;
            }
            //On supprime les anciens droits dans la base de données
            RoleUser::Where('id_user',$user->id)->delete();
        }
        //On log l'action
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'].'?id_user='.$user->id,'delete');
        //La consolidation des rôles de l'utilisateur dans la base de données
        $this->assign($user->id,$request);
        //L'assignation de role à l'utilisateur
        foreach ($user->load('role')->role as $bloc){
            $user->assignRole($bloc->role->name);
            $user->fresh()->roles;
        }
        //On génère un nouveau token pour vérification du mot de passe
        Password::create(['email' => $user->email, 'token' => Hash::make($token),'created_at'=>now()]);
        //On envoie un mail de confirmation
        $informations = [
            'role' => $user->role,
            'matricule' =>$user->matricule,
            'email' => $user->email,
            'name' => $user->name,
            'password' => \config('app.password'),
            'plateforme' =>url('/'),
            'link' => url('password/reset/' . $user->email . '/' . $token)
        ];
        $role_users = RoleUser::Where('id_user',$user->id)->get();
        foreach ($role_users as $role_user) HRoleUser::create(['id_user'=>$role_user->id_user,'id_role'=>$role_user->id_role]);
        new MailController($informations,'confirm');

        return back()->with('success','L\'utilisateur a bien été créé. Un mail de validation a été envoyé');

    }

    private function assign($id,$request){
        //On supprime d'abord tous les anciens privilèges avant d'y attribuer les nouveaux
        $this->deleteRight($id);
        //S'il lui a été donné le module de tâche, on lui assigne tous les roles adjoints
        if ($request->task['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','task')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->task['role']['hab'].'-task')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->task['role']['type'].'-task')->first()->id]);
            if($request->annex)foreach($request->task['role']['annex'] as $annex){
                HRoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$annex.'-task')->first()->id]);
            }
            $user = User::find($id);
            //Tous les groupes qu'on a créé et qu'il y'a une personne
            $item = Group::Where('name',strtoupper($user->name))->Where('id_create',$id)->Where('visibility',true)->get()->load('users')
                ->filter(function ($group){
                    return $group->users->count() == 1;
                });
            //On crée son groupe s'il n'existe pas.
            if(empty($item->all())){
                $group = new Group();
                $group->id_create = $id;
                $group->name = strtoupper($user->name);
                $group->comment = 'automatically generated group';
                $group->save();
                GroupUser::create(['id_group'=>$group->id,'id_user'=>$id]);
            }
        }
        //S'il lui a été donné le module de DMIR, on lui assigne tous les roles adjoints
        if ($request->incident['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','incident')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->incident['role']['hab'].'-incident')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->incident['role']['type'].'-incident')->first()->id]);
        }
        //S'il lui a été donné le module de Ressource Humaines, on lui assigne tous les roles adjoints
        if ($request->rh['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','rh')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->rh['role'].'-rh')->first()->id]);
        }
        //S'il lui a été donné le module de Fraudes, on lui assigne tous les roles adjoints
        if ($request->freak['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','freak')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->freak['role']['hab'].'-freak')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->freak['role']['type'].'-freak')->first()->id]);
            if($request->freak['role']['type'] == 'information'){
                ExtraUser::create(['id_module'=>Module::Where('name','freak')->first()->id,'id_user'=>$id,'param'=>$request->freak['role']['id_equipe']]);
            }
        }
        //S'il lui a été donné le module de Program 1-6, on lui assigne tous les roles adjoints
        if ($request->program['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','program')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->program['role']['hab'].'-program')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->program['role']['type'].'-program')->first()->id]);
        }
        //S'il lui a été donné le module de grands comptes, on lui assigne tous les roles adjoints
        if ($request->gc['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','gc')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->gc['role']['hab'].'-gc')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->gc['role']['type'].'-gc')->first()->id]);
            if($request->gc['role']['type'] == 'kam') {
                foreach ($request->gc['role']['id_kam'] as $kam) {
                    ExtraUser::create(['id_module' => Module::Where('name', 'gc')->first()->id, 'id_user' => $id, 'param' => $kam]);
                }
            }
        }
        //S'il lui a été donné le module de coupures-rémises, on lui assigne tous les roles adjoints
        if ($request->cut['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','cut')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->cut['role']['hab'].'-cut')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->cut['role']['type'].'-cut')->first()->id]);
        }
        //S'il lui a été donné le module d'Approvisionnement, on lui assigne tous les roles adjoints
        if ($request->supply['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','supply')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->supply['role']['hab'].'-supply')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->supply['role']['type'].'-supply')->first()->id]);
            if($request->supply['role']['type'] == 'buyer' || $request->supply['role']['type'] == 'leader') {
                foreach ($request->supply['role']['id_buyer'] as $buyer) {
                    ExtraUser::create(['id_module' => Module::Where('name', 'supply')->first()->id, 'id_user' => $id, 'param' => $buyer]);
                }
            }
            if($request->supply['role']['type'] == 'initiator') {
                foreach ($request->supply['role']['id_direction'] as $init) {
                    ExtraUser::create(['id_module' => Module::Where('name', 'supply')->first()->id, 'id_user' => $id, 'param' => $init]);
                }
            }
        }
        //S'il lui a été donné le module de Monitoring, on lui assigne tous les roles adjoints
        if ($request->monitoring['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','monitoring')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->monitoring['role']['hab'].'-monitoring')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->monitoring['role']['type'].'-monitoring')->first()->id]);
        }
        //S'il lui a été donné le module de Customer, on lui assigne tous les roles adjoints
        if ($request->customer['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','customer')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->customer['role']['hab'].'-customer')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->customer['role']['type'].'-customer')->first()->id]);
        }
        //S'il lui a été donné le module de Dispatching, on lui assigne tous les roles adjoints
        if ($request->dispatch['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','dispatch')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->dispatch['role']['hab'].'-dispatch')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->dispatch['role']['type'].'-dispatch')->first()->id]);
        }
        //S'il lui a été donné le module de Prepaid, on lui assigne ce role
        if ($request->prepaid['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','prepaid')->first()->id]);
//            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->prepaid['role']['hab'].'-prepaid')->first()->id]);
//            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->prepaid['role']['type'].'-prepaid')->first()->id]);
        }
        //S'il lui a été donné le module de Feeder, on lui assigne ce role
        if ($request->feeder['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','feeder')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->feeder['role']['hab'].'-feeder')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->feeder['role']['type'].'-feeder')->first()->id]);
        }
        //S'il lui a été donné le module des habilitation, on lui assigne ce role
        if ($request->auth['module']){
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name','authorization')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->auth['role']['hab'].'-authorization')->first()->id]);
            RoleUser::create(['id_user'=>$id,'id_role'=>Role::Where('name',$request->auth['role']['type'].'-authorization')->first()->id]);
        }
    }

    public function delete (User $user)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'].'?id_user='.$user->id,'delete');
        RoleUser::Where('id_user',$user->id)->delete();
        $user->update(['create'=>false]);
        return back()->with('success','La Suppression s\'est bien déroulée');
    }

    public function deleteGroup(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        //On sauvegarde le fichier qu'on vient de charger
        $path = ProgramController::writeFile($request->file,$request->extension);
        //On charge l'excel
        $this->handle($path);
        return back()->with('success','La Suppression de groupe s\'est bien déroulée');

    }

    public function update (Request $request)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        User::Where('email',$request->email)->update($request->only('matricule','name'));
        return back()->with('success','La Suppression s\'est bien déroulée');
    }

    public function profile()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('profile');
    }

    public function changeProfile(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $this->validate($request, [
            'oldpassword' => ['required',new OldPassword()],
            'password' => 'required|confirmed|min:8'
        ]);

        $user =Auth::user();
        $user->password = bcrypt($request->input('password'));
        $user->save();
        return back()->with('success','modification du mot de passe réussie');
    }

    private function deleteRight($id){
        //On supprime tous les droits pour une personne rattachées à une équipe de fraude
        ExtraUser::Where('id_module',Module::Where('name','freak')->first()->id)->Where('id_user',$id)->delete();
        //On supprime tous les droits des grands comptes pour une personne rattachées au KAM
        ExtraUser::Where('id_module', Module::Where('name', 'gc')->first()->id)->Where('id_user', $id)->delete();
        //On supprime tous les droits des approvisionnements pour une personne rattachées à une direction ou un acheteur
        ExtraUser::Where('id_module', Module::Where('name', 'supply')->first()->id)->Where('id_user', $id)->delete();
    }

    //La fonction d'exportation des utilisateurs dans un fichier EXCEL
    public function Excel(){
        //On modifie le temps d'attente de la requête
        set_time_limit(0);
        //On modifie la mémoire de limite
        ini_set('memory_limit', '2048M');
        //On crée l'object porteur
        $data = new \stdClass();
        //$lasts = \DB::select(\DB::raw("SELECT id_user, MAX(HOUR) LAST FROM connexions WHERE module !='home' GROUP BY id_user"));
        $data->actifs = User::Where('create',true)->Where('matricule','<>','admin')
            ->leftjoin(\DB::raw("(SELECT id_user, MAX(HOUR) 'last' FROM connexions WHERE module !='home' GROUP BY id_user) a")
                , 'id','=','id_user')
            ->get()->load('first','second','role.role');
        $data->inactifs = User::Where('create',false)->Where('matricule','<>','admin')->get()->load('first','second','role.role');
//        foreach ()
        //Actifs
        $items = [];
        foreach ($data->actifs as $item){
            $hab = "";
            foreach ($item->role as $role)$hab = $hab.$role->role->name.'; ';
            $items[] = ['Nom'=>$item->name, 'Email'=>$item->email,'Matricule'=>$item->matricule,'Zone'=>$item->town,
                'Créé le'=>($item->created_at)->format('d-m-Y'),'Mise à jour le'=>($item->updated_at)->format('d-m-Y'),
                'Créé par'=>$item->first->name, 'Mise à jour par'=>$item->second->name,
                'Dernière connexion'=>$item->last,'Rôle'=>$hab];
        }
        $data->actifs = $items;
        //Inactifs
        $items = [];
        foreach ($data->inactifs as $item){
            $hab = "";
            foreach ($item->role as $role)$hab = $hab.$role->role->name.'; ';
            $items[] = ['Nom'=>$item->name, 'Email'=>$item->email,'Matricule'=>$item->matricule,'Zone'=>$item->town,
                'Créé le'=>($item->created_at)->format('d-m-Y'),'Mise à jour le'=>($item->updated_at)->format('d-m-Y'),
                'Créé par'=>$item->first->name, 'Mise à jour par'=>$item->second->name,
                'Rôle'=>$hab];
        }
        $data->inactifs = $items;
        return Excel::create('Utilisateurs', function($excel) use ($data) {
            $excel->sheet('Actifs', function($sheet) use ($data){
                $sheet->fromArray($data->actifs);
            });
            $excel->sheet('Inactifs', function($sheet) use ($data){
                $sheet->fromArray($data->inactifs);
            });
        })->download('xlsx');
    }

    private function handle($path){
        //On charge l'excel
        try{
            $data = Excel::load($path)->get();
        }catch (\Exception $e){
            return back();
        }
        $success = [];
        foreach ($data as $item) {
            if(!isset($item['bt']) || $item['bt'] == ' ') continue;
            $success[] = $item['bt'];
        }
        if(count($success)  == 0) return back();
        $users = User::WhereIn('matricule',$success)->Where('create',true)->get();
        foreach ($users as $user){
            $user->update(['create'=>false]);
            $this->deleteRight($user->id);
            RoleUser::Where('id_user',$user->id)->delete();
            HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
                $_SERVER['REQUEST_URI'].'?id_user='.$user->id,'delete');
        }
        //On supprime le fichier qu'on vient de créer
        unlink($path);
        return back();
    }
}
