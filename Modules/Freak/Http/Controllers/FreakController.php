<?php

namespace Modules\Freak\Http\Controllers;

use App\Http\Controllers\HomeController;
use App\Dex;
use App\Media;
use App\Module;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Feeder\Entities\Feeder;
use Modules\Freak\Entities\Action;
use Modules\Freak\Entities\Activity;
use Modules\Freak\Entities\Agence;
use Modules\Freak\Entities\Equipe;
use Modules\Freak\Entities\Anomalie;
use Modules\Freak\Entities\Fil;
use Modules\Freak\Entities\Fraude;
use Modules\Freak\Entities\FraudesGroup;
use Modules\Freak\Entities\Freak;
use Modules\Freak\Entities\HFreak;
use Modules\Freak\Entities\Type;
use Modules\Freak\Entities\TypeCms;
use Modules\Freak\Entities\ExtraUser;
use Modules\Freak\Entities\Fraudes;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Rap2hpoutre\FastExcel\FastExcel;
use function foo\func;

class FreakController extends Controller
{

    private $module = 'Fraude';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
//        redirect(\config('app.url_redirect'));
        $this->middleware('auth');
    }

    //Les données
    public function getData(){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 1Go
        ini_set('memory_limit', '1024M');
        $item = new \stdClass();
        $item->user = Auth::user()->load('role','extra');
        $item->regions = Region::all()->load('dex');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region');
        $item->agences = Agence::all()->load('region');
        $item->types = Type::orderBy('name','ASC')->get();
        $item->equipes = self::filterTeamByRole()->orderBy('name','ASC')->get();
        $item->activities = Activity::orderBy('name','ASC')->get();
        $item->type_cms = TypeCms::orderBy('name','ASC')->get();
        $item->fils = Fil::all();
        $item->anomalies = Anomalie::orderBy('name','ASC')->get();
        $item->actions = Action::Where('type',1)->orderBy('name','ASC')->get();
        $item->entreprises = Action::Where('type',2)->orderBy('name','ASC')->get();
        return compact('item');
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */

    private function role(){
        foreach(Auth::user()->load('role')->role as $role)if($role->role->name == 'admin') return false;
        foreach(Auth::user()->load('role')->role as $role)if($role->role->name == 'information-freak') return true;
        return false;
    }

    private function equipe(){
        if($this->role()){
            return $this->filterByRole()
                ->Where('id_equipe',ExtraUser::Where('id_module',4)->Where('id_user',Auth::id())->first()->param);
        }
        return $this->filterByRole();
    }

    public function list()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->Where(\DB::raw('YEAR(date)'),'>=',\DB::raw('YEAR(SYSDATE())-1'))//->orderBy('id_statut_freak','ASC')
            ->limit(HomeController::$limit)->get()
            ->load('region','dex','action','norme','types','statut','equipe','entreprise','fraudes',
                'fil','type_cms','media','activity','user');

        return view('freak::pages.list',compact('freaks'));
    }

    public function billing()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->orderBy('id_statut_freak','ASC')->Where(\DB::raw('YEAR(date)'),'>=',\DB::raw('YEAR(SYSDATE())-1'))
            ->where('paiment',false)->limit(HomeController::$limit)->get()
            ->load('region','dex','action','norme','types','statut','equipe','fraudes',
                'entreprise','fil','type_cms','media','activity');
        return view('freak::pages.facturation',compact('freaks'));
    }

    public function pay()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->orderBy('id_statut_freak','ASC')
            ->where('paiment',true)->Where(\DB::raw('YEAR(date_paiement)'),'>=',\DB::raw('YEAR(SYSDATE())-1'))
            ->where('reglement','<>',0)->limit(HomeController::$limit)->get()
            ->load('region','dex','action','types','statut','norme','equipe','entreprise','fraudes',
                'fil','type_cms','media','activity');
        return view('freak::pages.pay',compact('freaks'));
    }

    public function normaliser()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->orderBy('date_normalize','DESC')
            ->Where(\DB::raw('YEAR(date)'),'>=',\DB::raw('YEAR(SYSDATE())-1'))//->orderBy('id_statut_freak','ASC')
            ->where('normal','<>','RESOLVED')->Where('service_no','LIKE','2%')->limit(HomeController::$limit)->get()
            ->load('region','dex','action','types','statut','norme','equipe','entreprise','fil','fraudes',
                'type_cms','media','activity');
        return view('freak::pages.normalisation',compact('freaks'));
    }

    public function fiftynormaliser()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->leftjoin('fraude_groups', 'service_no','=','nis_rad')//->orderBy('date_normalize','DESC')
            ->where('normal','<>','RESOLVED')->Where('service_no','LIKE','2%')->Where(function($query){
                    $query->WhereNotNull('montant_total')->WhereNotNull('paiement_total')->Where('montant_total','<>',0)->Where('facture','<>',0)
                    ->Where(\DB::Raw('paiement_total/montant_total'),'>=',0.5);
            })->orderBy(\DB::Raw('paiement_total/montant_total'),'DESC')
            ->limit(HomeController::$limit)->get()
            ->load('region','dex','action','types','statut','norme','equipe','entreprise','fil','fraudes',
                'type_cms','media','activity');
        return view('freak::pages.fiftynormalisation',compact('freaks'));
    }

    public function ok()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()//->orderBy('id_statut_freak','ASC')
            ->where('normal','RESOLVED')->limit(HomeController::$limit)->get()
            ->load('region','dex','action','types','statut','norme','equipe','entreprise','fil','fraudes',
                'type_cms','media','activity');
        return view('freak::pages.ok',compact('freaks'));
    }

    public function unpay()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()//->orderBy('id_statut_freak','ASC')
            ->where('paiment',true)->Where(\DB::raw('YEAR(date_facture)'),'>=',\DB::raw('YEAR(SYSDATE())-1'))
            ->where('reglement',0)->limit(HomeController::$limit)->get()
            ->load('region','dex','action','types','statut','equipe','norme','entreprise','fraudes',
                'fil','type_cms','media','activity');
        return view('freak::pages.unpay',compact('freaks'));
    }

    public function my()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->where('resolve',false)->where('id_user',Auth::id())
            ->limit(HomeController::$limit)->get()
            ->load('region','dex','action','types','norme','statut','fil','type_cms','media','activity');
        return view('freak::pages.my',compact('freaks'));
    }

    public function resolve()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->where('resolve',true)->get()
            ->load('region','dex','action','types','statut','fil','type_cms','media','activity');
        return view('freak::pages.resolve',compact('freaks'));
    }

    public function focus()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->where('foyer',true)
            ->orderBy('id_statut_freak','ASC')->limit(HomeController::$limit)->get()
            ->load('region','dex','action','norme','types','statut','equipe','entreprise','fraudes',
                'fil','type_cms','media','activity','user');
        return view('freak::pages.focus',compact('freaks'));
    }

    //On affiche tous les constats qui ont des pièces jointes en attaché
    public function file()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->WhereIn('id',Media::select('id_incident')->Where('id_module',Module::Where('name','freak')->first()->id)->get())
            ->orderBy('id_statut_freak','ASC')->get()->load('region','dex','action','norme','fraudes','types','statut','equipe','entreprise',
                'fil','type_cms','media','activity','user');
        return view('freak::pages.file',compact('freaks'));
    }

    public function recent()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->orderBy('created_at','DESC')->limit(HomeController::$limit)->get()
            ->load('region','dex','action','norme','types','statut','equipe','entreprise','fraudes',
                'fil','type_cms','media','activity','user');
        return view('freak::pages.recent',compact('freaks'));
    }

    public function incomplet(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freaks = $this->equipe()->Where('service_no',null)->orderBy('created_at','DESC')->limit(HomeController::$limit)->get()
            ->load('region','dex','action','norme','types','statut','equipe','entreprise','fraudes',
                'fil','type_cms','media','activity','user');
        return view('freak::pages.incomplet',compact('freaks'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('freak::pages.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['id_user'=>Auth::id(),'id_statut_freak'=>1,'normal'=>'ND','paiment'=>false,'id_dex_normal'=>$request->id_dex],
            $request->only('id_region','id_dex','service_no','date','id_equipe','comment','compteur',
                'id_type_cms','id_fil','puissance_cms','puissance','intensite','index','name_cms','name','id_activity',
                'phone','type','activity_cms','id_type','fraude','anomalie','gps','gps_cms','premise_cms','x','y','foyer',
                'id_type','id_anomalie','compteur_cms','agence'));
        $freak = Freak::create($arr);
        HFreak::create(array_merge(['id_freak'=>$freak->id],$arr));
        self::cms_update($freak);
        RenseignementController::saveFile($request,$freak->id,Module::Where('name','freak')->first()->id,'Freak');
        return back()->with('success','Création d\'une fraudes réussie');
    }

    /**
     * Show the specified resource.
     * @return Response
     */
    public function update($id)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freak = Freak::find($id)->load('region','dex','type_cms','types','fil','activity','norme');
        self::cms_update($freak);
        return view('freak::pages.update',compact('freak'));
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit($id)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $freak = Freak::find($id)->load('region','dex','type_cms','types','fil','activity','norme');
        self::cms_update($freak);
        return view('freak::pages.edit',compact('freak'));
    }

    public function editFreak(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if($request->normal == 'RESOLVED') $resolve = true;
        else $resolve = false;
        if($request->facture == 0){
            $statut = 1;
        }else{
            if($request->reglement != $request->facture && $request->reglement != 0) $statut = 3;
            if($request->reglement == $request->facture) $statut = 4;
            if($request->reglement == 0) $statut = 2;
        }
        $arr = array_merge(['id_user'=>Auth::id(),'resolve'=>$resolve,'id_statut_freak'=>$statut,'paiment'=>false],
            $request->only('facture','reglement','normal','id_action','id_entreprise','service_no','agence','name_cms',
                'gps_cms','id_activity','conso_cms'));
        $freak = Freak::find($request->id);
        $freak->update($arr);
        HFreak::create(array_merge(['id_freak'=>$freak->id],$arr));
        self::cms_update($freak);
        return back()->with('success','Facturation fraudes modifiée');
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function updateFreak(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['id_user'=>Auth::id()],$request->only('id_region','id_dex','date','id_equipe','comment',
            'compteur','compteur_cms','id_type_cms','id_fil','puissance_cms','puissance','intensite','index','name_cms',
            'name','phone','conso_cms', 'type','activity_cms','service_no','fraudes','anomalie','gps','gps_cms','bill_no',
            'premise_cms','id_type','id_anomalie','activity_cms','id_activity','normal','x','y','foyer'));
        $freak = Freak::find($request->id);
        HFreak::create(array_merge(['id_freak'=>$freak->id],$arr));
        $freak->update($arr);
        self::cms_update($freak);
        RenseignementController::saveFile($request,$freak->id,Module::Where('name','freak')->first()->id,'Freak');
        return back()->with('success','Modification de fraudes réussie');
    }

    //Fonctions annexes
    //La fonction qui permet de filter le rôle ou le niveau d'habilitation de l'utilisateur
    private function filterByRole()
    {
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-freak']))return Freak::Where('visibility',true);
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-freak']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Freak::Where('visibility',true)->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-freak']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return Freak::Where('visibility',true)->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['agence-freak']))
                return Freak::Where('visibility',true)->Where('agence',$user->town);
            return Freak::find(0);
        }
    }
    //La fonction qui permet de filter le rôle ou le niveau d'habilitation de l'utilisateur pour en ressortir son équipe
    public static function filterTeamByRole()
    {
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-freak']))return Equipe::With('region');
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-freak']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Equipe::WhereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-freak']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return Equipe::WhereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return Equipe::find(0);
        }
    }
    //Fonction qui permet de donner les informations d'un contrat
    public function getCms(Request $request){
        $item = \DB::select(\DB::raw('SELECT s.agence AS agence, s.name AS name_cms, s.gps AS gps_cms, s.compteur, s.power FROM sumcons s WHERE s.nis_rad = '.$request->service_no.' ORDER BY s.num_sum DESC'));
        $repris = \DB::select(\DB::raw('select service_no from freaks where visibility = true and service_no = '.$request->service_no));
        if($repris != []) $repris = Freak::Where('visibility',true)->Where('service_no',$request->service_no)->first()->load('dex','user');
        return compact('item','repris');
    }

    //Fonction qui permet de donner les informations de facture
    private function cms_update($freak){
        $item = Fraude::Where('nis_rad',$freak->service_no)->Where('created_at','>=',$freak->date)->first();
        if($item == null) return;
        if($item->facture == 0){
            $paiment = false;
            $statut = 1;
        }else{
            $paiment = true;
            if($item->reglement != $item->facture && $item->reglement != 0) $statut = 3;
            if($item->reglement == $item->facture) $statut = 4;
            if($item->reglement == 0) $statut = 2;
        }
        $freak->update(['facture'=>$item->facture,'reglement'=>$item->reglement,'bill_no'=>$item->num_rec,
            'paiment'=>$paiment,'id_statut_freak'=>$statut,'conso_cms'=>$item->consommation,'date_facture'=>$item->created_at,
            'date_paiement'=>$item->updated_at,'type_facture'=>'fraudes']);
        return;
    }

    //Fonction boolean
    private function boolean($val){
        if($val) return "OUI";
        else return "NON";
    }

    //Fonction de vérification de nom
    private function getName($item){
        if($item != null) return $item->name;
        return $item;
    }

    //Fonction de vérification de changement de compteur
    private function getChgCpt($item,$hors_cms){
        if($hors_cms=='hors mydailywork') return 'ND';
        if($item == null) return 'OUI';
        return $item->changement;
    }

    //Fonctions de téléchargement du fichier EXCEL
    public function Excel($type){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 9Go
        ini_set('memory_limit', '9216M');
        $query = $this->equipe()->leftjoin('fraude_groups', 'service_no','=','nis_rad');//->orderBy('id_statut_freak','ASC');
        if($type=='billing') $query->where('paiment',false)->Where(\DB::raw('YEAR(date)'),'>=',\DB::raw('YEAR(SYSDATE())-1'));
        elseif($type=='pay') $query->where('paiment',true)->where('reglement','<>',0)->Where(\DB::raw('YEAR(date_paiement)'),'>=',\DB::raw('YEAR(SYSDATE())-1'));
        elseif($type=='unpay') $query->where('paiment',true)->where('reglement',0)->Where(\DB::raw('YEAR(date_facture)'),'>=',\DB::raw('YEAR(SYSDATE())-1'));
        elseif($type=='normalize') $query->where('normal','<>','RESOLVED')->Where('service_no','LIKE','2%')->Where(\DB::raw('YEAR(date)'),'>=',\DB::raw('YEAR(SYSDATE())-1'));
        elseif($type=='fifty-normalize') $query->where('normal','<>','RESOLVED')
            ->Where('service_no','LIKE','2%')->Where(function($query){
            $query->WhereNotNull('montant_total')->WhereNotNull('paiement_total')->Where('montant_total','<>',0)->Where('facture','<>',0)
                ->Where(\DB::Raw('paiement_total/montant_total'),'>=',0.5);
        })->orderBy(\DB::Raw('paiement_total/montant_total'),'DESC')->orderBy('montant_total','DESC');
        elseif($type=='ok') $query->where('normal','RESOLVED')->Where('service_no','LIKE','2%')->Where(\DB::raw('YEAR(date_normalize)'),'>=',\DB::raw('YEAR(SYSDATE())-1'));
        elseif($type=='my') $query->where('id_user',Auth::id());
        elseif($type=='focus') $query->where('foyer',true);
        elseif($type=='incomplet') $query->where('service_no',null);
        else $query->Where(\DB::raw('YEAR(date)'),'>=',\DB::raw('YEAR(SYSDATE())-1'));
        $data->list = $query->get()->load('region','dex', 'unicom','dex_normal','action','types','statut','equipe','user','entreprise',
            'fil','type_cms','norme','activity');
        return (new FastExcel($data->list))->download('Contrôle PNT - '.Auth::user()->town.'('.now()->addHour(1).').xlsx',function ($item){
            return  [
               'Region client'=>$this->getName($item->region),'Region contrôle'=>$this->getName($item->dex->region),'DEC contrôle'=>$this->getName($item->dex),'DEC Client'=>$item->unicom != null ? $item->unicom->nom_dex : null,'Agence CMS' =>$item->agence,
                'Contrat'=>$item->service_no,'N° Facture'=> $item->bill_no,'Date'=>$item->date,'Type compteur'=>$this->getName($item->type_cms),
                'Statut'=>$this->getName($item->statut),'compteur terrain'=>$item->compteur,'Nom utilisateur terrain'=>$item->name, 'GPS terrain'=>$item->gps,
                'Premise terrain'=>$item->premise_cms,
                'Equipe'=>$this->getName($item->equipe),'Compteur CMS'=>$item->compteur_cms, 'GPS CMS'=>$item->gps_cms,
                'Nom CMS'=>$item->name_cms,'Fil'=>$this->getName($item->fil), 'Puissance CMS'=>$item->puissance_cms,
                'Puissance terrain'=>$item->puissance,'Intensite'=>$item->intensite,'Index'=>$item->index,
                'Facture'=>$item->facture,'Règlement'=>$item->reglement,'Consommation'=>$item->conso_cms,'Date facture'=>$item->date_facture,
                'Montant Total'=>$item->montant_total, 'Règlement Total'=>$item->paiement_total,'Nbr de Factures'=>$item->nbr_total,
                'Type facture'=>$item->type_facture,'Compte CMS Factureur'=>$item->matricule_factureur,'Nom Factureur'=>$item->nom_factureur,
                'Date paiement'=>$item->date_paiement,'Action à entreprendre'=>$this->getName($item->action),'Action entreprise'=>$this->getName($item->entreprise),
                'Activité'=>$item->activity->name,'En fraude'=>$this->boolean($item->fraude),'Type de fraude'=>$this->getName($item->types),'Irregularité'=>$this->getName($item->norme),
                'Chg. Cpt'=>$item->type_cms->id==43?'OUI': $this->getChgCpt($item->norme,$item->compteur),
                'En anomalie'=>$this->boolean($item->anomalie),'Foyer de fraude'=>$this->boolean($item->foyer),'Normalisation'=>$item->normal,
                'Type de normalisation'=>$item->type_normal,'DEC Normalisation'=>$this->getName($item->dex_normal),'Fiabilité'=>$item->fiability,
                'Compte CMS Normalisation'=>$item->matricule_normal,'Nom Agent Normalisation'=>$item->name_normal,
                'Date Normalisation'=>$item->date_normalize,'Coordonnée X'=>$item->x,'Coordonnée Y'=>$item->y,'Agent créateur'=>$this->getName($item->user)
            ];
        });
    }
}
