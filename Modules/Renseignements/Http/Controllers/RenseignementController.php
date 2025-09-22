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
use App\Http\Controllers\MailController;
use App\Reseau;
use App\Role;
use App\RoleUser;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Freak\Entities\Agence;
use Modules\Freak\Entities\Equipe;
use App\Incident;
use App\Isolateur;
use App\IsolateurSlice;
use App\Module;
use App\Poteau;
use App\PoteauSlice;
use App\Region;
use App\Stateholder;
use App\Statut;
use App\Transfo;
use App\TransfoSlice;
use App\User;
use App\Media;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\GC\Entities\Kam;
use Modules\Renseignements\Entities\ArrondissementAdmin;
use Modules\Renseignements\Entities\DepartementAdmin;
use Modules\Renseignements\Entities\RegionAdmin;


class RenseignementController extends Controller
{
    private $module = 'DMIR';
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '164M');
        $this->middleware('auth');
    }

    /**
     * Show the application  dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $this->authorize('create-incident');
        return view('renseignements::pages.create');
    }

    public function getData(){

        $item = $this->table();
        return compact('item');
    }

    private function table()
    {
        $item = new \stdClass();
        $item->regions = Region::all()->load('dex','agence','depart','base','region_admin');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region','agence','depart','base');
        $item->agences = Agence::orderBy('name','ASC')->get()->load('region','dex');
        $item->departs = Depart::Where('id_region','!=',0)->get()->load('region','dex','base');
        $item->bases = Base::Where('id_region','!=',0)->distinct()
            ->WhereIn('id',Base::select(\DB::raw('MIN(id) as id'))->groupBy('name','id_region','id_dex')->orderBy('name','ASC')->get()->toArray())
            ->get()->load('region','dex','depart');
        $item->region_admins = RegionAdmin::orderBy('name','ASC')->get()->load('arrondissement','departement','region');
        $item->departements = DepartementAdmin::orderBy('name','ASC')->get()->load('arrondissement','region_admin');
        $item->arrondissements = ArrondissementAdmin::orderBy('name','ASC')->get()->load('region_admin','departement');
        $item->degats = Degat::orderBy('name','ASC')->get();
        $item->statuts = Statut::all();
        $item->equipes = Equipe::select(\DB::raw('MAX(id) as id'),'name')->groupBy('name')->orderBy('name','ASC')->get();
        $item->gestions = Kam::orderBy('name','ASC')->get();
        $item->stateholders = Stateholder::all();
        $item->transfos = Transfo::all();
        $item->poteaux = Poteau::all();
        $item->isolateurs = Isolateur::all();
        $item->cables = Cable::all();
        $item->causes = Cause::all();
        $item->reseaux = Reseau::all()->load('cable','isolateur','transfo','poteau');
        $item->user = Auth::user()->load('role');
        return $item;
    }

    public function list()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $incidents = $this->filterByRole()->Where('resolu',false)->orderBy('date_incident','DESC')
            ->get()->load('user','region','dex','base','cause','depart','degat','region_admin','departement','arrondissement',
                'poteau','isolateur','statut','stateholder','transfo','cable','reseau','media');
        return view('renseignements::pages.list', compact('incidents'));
    }

    public function resolu()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $incidents = $this->filterByRole()->Where('resolu',true)->orderBy('date_incident','DESC')
            ->get()->load('user','region','dex','base','cause','depart','degat','poteau','isolateur','region_admin','departement','arrondissement'
                ,'statut','stateholder','transfo','cable','reseau','media');
        return view('renseignements::pages.resolu', compact('incidents'));
    }

    function mylist()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $incidents = Incident::Where('id_user',Auth::id())->orderBy('date_incident','DESC')
            ->get()->load('user','region','dex','base','cause','depart','degat','poteau','isolateur','region_admin','departement','arrondissement'
                ,'statut','stateholder','transfo','cable','reseau','media');
        return view('renseignements::pages.mylist', compact('incidents'));
    }

    public function showUpdate($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $incident = Incident::find($id)->load('region','dex','base','cause','depart','degat','poteau','region_admin','departement','arrondissement',
            'reseau','cable','isolateur','statut','transfo','media');
        $incident->item = $this->table();
        $incident->user = $incident->item->user;
        return view('renseignements::pages.edit', compact(  'incident'));
    }

    public static function contient($user_roles,$lists){
        foreach ($lists as $list){
            foreach ($user_roles as $user_role){
                if($user_role->role->name==$list) return true;
            }
        }
        return false;
    }

    private function filterByRole()
    {
        $user = Auth::user();
        if(self::contient($user->load('role')->role,['admin'])||(self::contient($user->load('role')->role,['nation-incident'])))
            return Incident::With('User')->where('visibility',true);
        elseif(self::contient($user->load('role')->role,['region-incident']))
            return Incident::with('User')->whereHas('Region',function ($query){
                $user = Auth::user();
                $query->Where('name',$user->town);
            })->where('visibility',true);
        elseif (self::contient($user->load('role')->role,['dex-incident']))
            return Incident::with('User')->whereHas('Dex',function ($query){
                $user = Auth::user();
                $query->Where('name',$user->town);
            })->where('visibility',true);
        elseif (self::contient($user->load('role')->role,['depart-incident']))
            return Incident::whereHas('Depart',function ($query){
                $user = Auth::user();
                $query->Where('name',$user->town);
            })->where('visibility',true);
        elseif (self::contient($user->load('role')->role,['base-incident']))
            return Incident::with('User')->whereHas('Base',function ($query){
                $user = Auth::user();
                $query->Where('name',$user->town);
            })->where('visibility',true);
        else return Incident::find(0);
    }

    function read(Incident $incident)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('renseignements::pages.read', compact('incident'));
    }

    public function delete($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $incident = Incident::find($id);
            $incident->update(['visibility'=>false,'id_user_delete'=>Auth::id(),'date_delete'=>now()->addHour(1)]);
        return back()->with('success', 'La suppression c\'est bien déroulée');
    }

    public function save(Request $request)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['id_user' => Auth::id()], $request->only('id_region', 'id_dex','id_depart','id_base','date_incident',
            'id_region_admin','id_departement','id_arrondissement','qte','chief','avg',
            'heure_incident','lieu','id_cause','id_degat','localite','date_probable','moyen','nombre','id_statut','abandon','securite',
            'temps','new','id_reseau','client','elagage','comment','ref','id_stateholder'));
        $incident = Incident::create($arr);
        self::saveFile($request,$incident->id,Module::Where('name','incident')->first()->id,'Incident');
        $this->materiel($request,$incident);
        if($request->id_stateholder == 1){
            $users = Role::Where('name','incident')->first()->load('same')->same;
            $region = Region::find($request->id_region);
            $dex = Dex::find($request->id_dex);
            foreach ($users as $user) {
                if($region != null && $region->name === $user->town){
                    $informations = [
                        'ref' =>$request->ref,
                        'town' =>$user->town,
                        'email' => $user->email,
                        'name' => $user->name,
                        'link' => url('/')
                    ];
                    new MailController($informations,'newinfo');
                }
                if($dex != null && $dex->name === $user->town){
                    $informations = [
                        'ref' =>$request->ref,
                        'town' =>$user->town,
                        'email' => $user->email,
                        'name' => $user->name,
                        'link' => url('/')
                    ];
                    new MailController($informations,'newinfo');
                }
            }
        }
        return back()->with('success', 'création d\'un nouvel incident');
    }

    public function update(Request $request)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');

        $arr = array_merge($request->only('id_region','id_dex','id_depart','id_base',
            'id_region_admin','id_departement','id_arrondissement','qte','chief','avg',
            'lieu','id_cause','id_degat','localite','id_statut','id_stateholder','new','id_reseau','client','elagage',
            'moyen','nombre','abandon','securite','resolu','date_remise','heure_remise','ref','temps','comment'),
            ['id_resolve'=>Auth::id()]);
        $incident = Incident::find($request->id);
        $incident->update($arr);
        self::saveFile($request,$incident->id,Module::Where('name','incident')->first()->id,'Incident');
        $this->materiel($request,$incident);
        return back()->with('success', 'Mise à jour de  l\'incident');

    }

    private function materiel($request, $incident){

        PoteauSlice::Where('id_incident',$request->id)->delete();
        TransfoSlice::Where('id_incident',$request->id)->delete();
        IsolateurSlice::Where('id_incident',$request->id)->delete();
        CableSlide::Where('id_incident',$request->id)->delete();

        foreach ($request->cable as $cable){
            if($cable['id_cable'] == null) continue;
            CableSlide::create([
                    'id_cable' => $cable['id_cable'],
                    'nombre' =>$cable['nombre']??0,
                    'id_incident' =>$incident->id]
            );
        }
        foreach ($request->poteau as $poteau){
            if($poteau['id_poteau'] == null) continue;
            PoteauSlice::create([
                    'id_poteau' => $poteau['id_poteau'],
                    'nombre' =>$poteau['nombre']??0,
                    'id_incident' =>$incident->id]
            );
        }
        foreach ($request->transfo as $transfo){
            if($transfo['id_transfo'] == null) continue;
            TransfoSlice::create([
                    'id_transfo' => $transfo['id_transfo'],
                    'nombre' =>$transfo['nombre']??0,
                    'id_incident' =>$incident->id]
            );
        }
        foreach ($request->isolateur as $isolateur){
            if($isolateur['id_isolateur'] == null) continue;
            IsolateurSlice::create([
                    'id_isolateur' => $isolateur['id_isolateur'],
                    'nombre' =>$isolateur['nombre']??0,
                    'id_incident' =>$incident->id]
            );
        }
    }

    public function media(Request $request){
        $exploded = $request->all()[0]['file'];
        return compact('exploded');
    }

    public static function saveFile(Request $request, $id, $id_module, $folder)
    {
        foreach ($request->media as $media) {
            if($media['file'] === null) continue;
            if($media['name'] === null) $media['name'] = "Sans nom";
            $exploded = explode(',',$media['file']);
            //On décode le fichier
            $decoded = base64_decode($exploded[1]);
            //On recupère l'extension
            $extension = '.'.$media['extension'];
            $fileName = str_random().$extension;
            $path = HomeController::$directory.'store'.HomeController::$directory.$folder.HomeController::$directory.$fileName;
            //On le stocke dans le dossier public 
            file_put_contents(public_path().$path, $decoded);
            Media::create([
                'name'=>$media['name'],
                'type'=>$extension,
                'url'=>$path,
                'id_incident'=>$id,
                'id_module'=>$id_module
            ]);
        }
    }

    private function getCount($items){
        if(empty($items->all())) return '0';
        else{
            $nombre = 0;
            foreach ($items->all() as $item) {
                $nombre = $nombre + $item->nombre;
            }
            return "".$nombre;
        }
    }

    private function getName($item){
        if($item == null ) return "";
        else return $item->name;
    }

    private function ref($item){
        return $this->getName($item->region).'_'.(($item->id<1000?'00'.$item->id:$item->id<10000)?'0'.$item->id:$item->id);
    }

    private function bool($val){ return $val?'OUI':'NON';}

    private function getAmountCable($items){
        if(empty($items->all())) return '0';
        else{
            $amount = 0;
            foreach ($items->all() as $item) {
                $amount = $amount + ($item->cable->price*$item->nombre);
            }
            return "".$amount;
        }
    }
    private function getAmountPoteau($items){
        if(empty($items->all())) return '0';
        else{
            $amount = 0;
            foreach ($items->all() as $item) {
                $amount = $amount + ($item->poteau->price*$item->nombre);
            }
            return "".$amount;
        }
    }
    private function getAmountTransfo($items){
        if(empty($items->all())) return '0';
        else{
            $amount = 0;
            foreach ($items->all() as $item) {
                $amount = $amount + ($item->transfo->price*$item->nombre);
            }
            return "".$amount;
        }
    }
    private function getAmountIsolateur($items){
        if(empty($items->all())) return '0';
        else{
            $amount = 0;
            foreach ($items->all() as $item) {
                $amount = $amount + ($item->isolateur->price*$item->nombre);
            }
            return "".$amount;
        }
    }
    
    private function multiplication($a, $b){return  $a*$b;}

    //La fonction qui permet d'exporter les données en fichier Excel
    public function exportExcel(){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        //On crée l'object porteur
        $data = new \stdClass();
        //Liste des non résolues
        $data->list = $this->filterByRole()->Where('resolu',false)->orderBy('date_incident','DESC')
                ->get()->load('user','region','dex','base','cause','depart','degat','poteau.poteau','region_admin','departement','arrondissement',
                    'isolateur.isolateur','cable.cable','statut','stateholder','transfo.transfo','reseau');
        $tmp_list = $data->list;
        //Liste des résolues
        $data->resolu = $this->filterByRole()->Where('resolu',true)->orderBy('date_incident','DESC')
            ->get()->load('user','region','dex','base','cause','depart','degat','poteau.poteau','region_admin','departement','arrondissement',
                'isolateur.isolateur','cable.cable','statut','stateholder','transfo.transfo','reseau');
        //Liste du matériel
        $data->materiels = null;
        $table = [];
        $tmp = $this->filterByRole()->Where('resolu',false)->select('id')->get()->toArray();
        foreach ($tmp as $element)$table[]=$element['id'];

        //Matériels global
        $data->isolateurs = IsolateurSlice::select('id_isolateur',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_isolateur')->get()->load('isolateur');
        $data->transfos = TransfoSlice::select('id_transfo',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_transfo')->get()->load('transfo');
        $data->cables = CableSlide::select('id_cable',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_cable')->get()->load('cable');
        $data->poteaux = PoteauSlice::select('id_poteau',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_poteau')->get()->load('poteau');
        //Matériel particulier
        $data->isolateur_slices = IsolateurSlice::select('id_isolateur','id_incident',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_isolateur','id_incident')->get()->load('isolateur');
        $data->transfo_slices = TransfoSlice::select('id_transfo','id_incident',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_transfo','id_incident')->get()->load('transfo');
        $data->cable_slices = CableSlide::select('id_cable','id_incident',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_cable','id_incident')->get()->load('cable');
        $data->poteau_slices = PoteauSlice::select('id_poteau','id_incident',\DB::raw('SUM(nombre) as nombre'))->
                        WhereIn('id_incident',$table)->groupby('id_poteau','id_incident')->get()->load('poteau');

        //On construit un objet avec les informations complémentaires qui s'y joignent
        //LES NON RESOLUES
        $items = [];
        foreach ($data->list as $item){
            $items[] = ['N° Ref'=>$this->ref($item),'region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),
                'départ'=>$this->getName($item->depart),'base'=>$this->getName($item->base),
                'Référence'=>$item->ref,'Retard'=>$item->remind,'date incident'=>$item->date_incident,'Heure incident'=>$item->heure_incident,'Lieu'=>$item->lieu,
                'Cause'=>$item->cause->name,'Localite'=>$item->localite,'Moyen'=>$item->moyen,'Dégât'=>$this->getName($item->degat),
                'Région Administrative'=>$this->getName($item->region_admin),'Département Administratif'=>$this->getName($item->departement),
                'Arrondissement Administratif'=>$this->getName($item->arrondissement),'Nbre de localités'=>$item->qte,
                'Chef lieux'=>$this->bool($item->chief),'Consommation moyenne (kWh/an)' => $item->avg,
                'Date probable'=>$item->date_probable,'Stakeholder'=>$item->stateholder->name,'Nb Transfo'=>$item->nombre,
                'NB. Clients'=>$item->client,'Type réseau'=>$this->getName($item->reseau),'Distance d\'élagage'=>$item->elagage,
                'Constructeur'=>$this->getName($item->statut),'Temps mis'=>$item->temps,'Abandon'=>$this->bool($item->abandon),'Insécurité'=>$this->bool($item->securite),
                'Agent'=>$this->getName($item->user),'Câbles et accessoires nécessaires'=>$this->getCount($item->cable),
                'Poteaux nécessaires'=>$this->getCount($item->poteau),'Transfo. nécessaires'=>$this->getCount($item->transfo),
                'Isolateurs nécessaires'=>$this->getCount($item->isolateur),'Prix Câbles et accessoires'=>$this->getAmountCable($item->cable),
                'Prix Poteaux'=>$this->getAmountPoteau($item->poteau),'Prix Transfo'=>$this->getAmountTransfo($item->transfo),
                'Prix Isolateur'=>$this->getAmountIsolateur($item->isolateur),'commentaire'=>$item->comment];
        }
        $data->list = $items;
        //LES RESOLUES
        $items = [];
        foreach ($data->resolu as $item){
            $items[] = ['N° Ref'=>$this->ref($item),'region'=>$this->getName($item->region),'dex'=>$this->getName($item->dex),
                'départ'=>$this->getName($item->depart),'base'=>$this->getName($item->base),
                'Référence'=>$item->ref,'Retard'=>$item->remind,'date incident'=>$item->date_incident,'Heure incident'=>$item->heure_incident,'Lieu'=>$item->lieu,
                'Cause'=>$item->cause->name,'Localite'=>$item->localite,'Moyen'=>$item->moyen,'Dégât'=>$this->getName($item->degat),
                'Date Remise'=>$item->date_remise,'Heure Remise'=>$item->heure_remise,
                'Région Administrative'=>$this->getName($item->region_admin),'Département Administratif'=>$this->getName($item->departement),
                'Arrondissement Administratif'=>$this->getName($item->arrondissement),'Nbre de localités'=>$item->qte,
                'Chef lieux'=>$this->bool($item->chief),'Consommation moyenne (kwh/an)' => $item->avg,
                'Date probable'=>$item->date_probable,'Stakeholder'=>$item->stateholder->name,'Nb Transfo'=>$item->nombre,
                'NB. Clients'=>$item->client,'Type réseau'=>$this->getName($item->reseau),'Distance d\'élagage'=>$item->elagage,
                'Constructeur'=>$this->getName($item->statut),'Temps mis'=>$item->temps,'Abandon'=>$this->bool($item->abandon),'Insécurité'=>$this->bool($item->securite),
                'Agent'=>$this->getName($item->user),'Câbles et accessoires nécessaires'=>$this->getCount($item->cable),
                'Poteaux nécessaires'=>$this->getCount($item->poteau),'Transfo. nécessaires'=>$this->getCount($item->transfo),
                'Isolateurs nécessaires'=>$this->getCount($item->isolateur),'Prix Câbles et accessoires'=>$this->getAmountCable($item->cable),
                'Prix Poteaux'=>$this->getAmountPoteau($item->poteau),'Prix Transfo'=>$this->getAmountTransfo($item->transfo),
                'Prix Isolateur'=>$this->getAmountIsolateur($item->isolateur),'commentaire'=>$item->comment];
        }
        $data->resolu = $items;
        //LE MATERIEL NECESSAIRE
        $items = [];
        foreach ($data->cables as $item){
            if($item->nombre > 0){
                $items[] = ['Type'=>'Câble (Km), connectiques et accesssoires','Matériel'=>$item->cable->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->cable->price,
                    'P.T'=>$this->multiplication($item->nombre,$item->cable->price)];
            }
        }
        foreach ($data->poteaux as $item){
            if($item->nombre > 0){
                $items[] = ['Type'=>'Traverse bois','Matériel'=>$item->poteau->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->poteau->price,
                    'P.T'=>$this->multiplication($item->nombre,$item->poteau->price)];
            }
        }
        foreach ($data->isolateurs as $item){
            if($item->nombre > 0){
                $items[] = ['Type'=>'Armements (isolateur)','Matériel'=>$item->isolateur->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->isolateur->price,
                    'P.T'=>$this->multiplication($item->nombre,$item->isolateur->price)];
            }
        }
        foreach ($data->transfos as $item){
            if($item->nombre > 0){
                $items[] = ['Type'=>'Transformateur','Matériel'=>$item->transfo->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->transfo->price,
                    'P.T'=>$this->multiplication($item->nombre,$item->transfo->price)];
            }
        }
        $data->materiels = $items;
        //MATCHING ENTRE INCIDENT ET MATERIEL
        $items = [];
        foreach ($tmp_list as $element){
            foreach ($data->cable_slices as $item){
                if($item->nombre > 0 && $item->id_incident == $element->id){
                    $items[] = ['N° Ref'=>$this->ref($element),'region'=>$this->getName($element->region),
                        'Câble (Km), connectiques et accesssoires','Matériel'=>$item->cable->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->cable->price,
                    'P.T'=>$this->multiplication($item->nombre,$item->cable->price)];
            }
            }
            foreach ($data->poteau_slices as $item){
                if($item->nombre > 0 && $item->id_incident == $element->id){
                    $items[] = ['N° Ref'=>$this->ref($element),'region'=>$this->getName($element->region),
                        'Type'=>'Traverse bois','Matériel'=>$item->poteau->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->poteau->price,
                        'P.T'=>$this->multiplication($item->nombre,$item->poteau->price)];
                }
            }
            foreach ($data->isolateur_slices as $item){
                if($item->nombre > 0 && $item->id_incident == $element->id){
                    $items[] = ['N° Ref'=>$this->ref($element),'region'=>$this->getName($element->region),
                        'Type'=>'Armements (isolateur)','Matériel'=>$item->isolateur->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->isolateur->price,
                        'P.T'=>$this->multiplication($item->nombre,$item->isolateur->price)];
                }
            }
            foreach ($data->transfo_slices as $item){
                if($item->nombre > 0 && $item->id_incident == $element->id){
                    $items[] = ['N° Ref'=>$this->ref($element),'region'=>$this->getName($element->region),
                        'Type'=>'Transformateur','Matériel'=>$item->transfo->name, 'Qte'=>$item->nombre, 'P.U (KFCFA)'=>$item->transfo->price,
                        'P.T'=>$this->multiplication($item->nombre,$item->transfo->price)];
                }
            }
        }
        $data->details = $items;
        return Excel::create('DMIR', function($excel) use ($data) {
            $excel->sheet('En cours', function($sheet) use ($data){
                $sheet->fromArray($data->list);
            });
            $excel->sheet('Résolus', function($sheet) use ($data){
                $sheet->fromArray($data->resolu);
            });
            $excel->sheet('Matériels nécessaires', function($sheet) use ($data){
                $sheet->fromArray($data->materiels);
            });
            $excel->sheet('Matériels vs En cours', function($sheet) use ($data){
                $sheet->fromArray($data->details);
            });
        })->download('xlsx');
    }
}
