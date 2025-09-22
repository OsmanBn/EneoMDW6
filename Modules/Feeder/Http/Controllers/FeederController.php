<?php

namespace Modules\Feeder\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Module;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Feeder\Entities\Feature;
use Modules\Feeder\Entities\Feeder;
use Modules\Feeder\Entities\HFeeder;
use Modules\Feeder\Entities\Leader;
use Modules\Feeder\Entities\Statut;
use Modules\Feeder\Entities\Title;
use Modules\Renseignements\Entities\ArrondissementAdmin;
use Modules\Renseignements\Entities\DepartementAdmin;
use Modules\Renseignements\Entities\RegionAdmin;
use Modules\Renseignements\Http\Controllers\RenseignementController;

class FeederController extends Controller
{

    private $module = 'Feeder';
    /**
     * Display a listing of the resource.
     * @return Response
     */

    private function data(){
        $item = new \stdClass();
        $item->user = Auth::user()->load('role','extra');
        $item->regions = Region::all()->load('leaders','region_admin');
        $item->leaders = AdminController::filterLeaderByRole()->get()->load('regions');
        $item->region_admins = RegionAdmin::orderBy('name','ASC')->get()->load('arrondissement','departement','region');
        $item->departements = DepartementAdmin::orderBy('name','ASC')->get()->load('arrondissement','region_admin');
        $item->arrondissements = ArrondissementAdmin::orderBy('name','ASC')->get()->load('region_admin','departement');
        $item->features = Feature::orderBy('name','ASC')->get();
        $item->statuts = Statut::all();
        $item->titles = Title::orderBy('name','ASC')->get();
        return compact('item');
    }

    public function getData(){
        return $this->data();
    }

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
        $this->middleware('auth');
    }

    public function list()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $feeders = self::filterByRole()
            ->limit(HomeController::$limit)->orderBy('date','DESC')->get()->load('region','leader','statut','user','title','media','region_admin','departement','arrondissement');
        return view('feeder::pages.list', compact('feeders'));
    }


    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('feeder::pages.create');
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
        $arr = array_merge(['id_user'=>Auth::id()],
            $request->only('id_region','id_leader','id_feature','id_title','chief','date','village','id_statut','phone',
                'id_region_admin','id_departement','id_arrondissement','x','y','depart','trunk','comment', 'number'));
        $feeder = Feeder::create($arr);
        RenseignementController::saveFile($request,$feeder->id,Module::Where('name','feeder')->first()->id,'Feeder');
        HFeeder::create(array_merge(['id_feeder'=>$feeder->id],$arr));
        return back()->with('success','Création d\'une formation réussie');
    }

    /**
     * Show the specified resource.
     * @return Response
     */
    public function show()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $feeders = self::filterByRole()->Where('id_user',Auth::id())
            ->limit(HomeController::$limit)->get()->load('region','leader','statut','user','title','media','region_admin','departement','arrondissement');
        return view('feeder::pages.my', compact('feeders'));
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit($id)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $feeder = Feeder::find($id);
        return view('feeder::pages.edit', compact('feeder'));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $feeder = Feeder::find($request->id);
        $arr = array_merge(['id_user'=>$feeder->id_user],
            $request->only('id_region','id_leader','id_feature','id_title','chief','date','village','id_statut','phone',
                'id_region_admin','id_departement','id_arrondissement','x','y','depart','trunk','comment', 'number'));
        $feeder->update($arr);
        RenseignementController::saveFile($request,$feeder->id,Module::Where('name','feeder')->first()->id,'Feeder');
        $arr_update = array_merge(['id_user'=>Auth::id()],
            $request->only('id_region','id_leader','id_feature','id_title','chief','date','village','id_statut','phone',
                'id_region_admin','id_departement','id_arrondissement','x','y','depart','trunk','comment', 'number'));
        HFeeder::create(array_merge(['id_feeder'=>$feeder->id],$arr_update));
        return back()->with('success','Modification d\'une formation réussie');
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy($id)
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Feeder::find($id)->update(['visibility'=>false]);
        return back()->with('success','Suppression d\'une formation réussie');
    }

    //Annex Functions
    //La fonction qui permet de filter le rôle ou le niveau d'habilitation de l'utilisateur pour en ressortir son équipe
    public static function filterByRole()
    {
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-feeder']))return Feeder::Where('visibility',true);
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-feeder']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return Feeder::WhereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        })->Where('visibility',true);
                    }
                }
            return Feeder::find(0);
        }
    }

    //Renvoi le nom si l'objet existe
    private function getName($objet){
        if($objet != null) return $objet->name;
        return $objet;
    }

    //La fonction d'exportation du fichier EXCEL
    public function ExcelExport($type){
        //On crée l'object porteur
        $data = new \stdClass();
        //Le profil de l'utilisateur
        //List des requêtes
        if($type=='all')$data->list = self::filterByRole()->orderBy('date','DESC')->select(\DB::raw("*, CONCAT(id_region,COALESCE(chief,''),COALESCE(phone,'')) AS annex"))
            ->get()->unique('annex')->load('region','leader','statut','user','title','media','region_admin','departement','arrondissement');
        if($type=='my')$data->list = self::filterByRole()->Where('id_user',Auth::id())->orderBy('date','DESC')->select(\DB::raw("*, CONCAT(id_region,COALESCE(chief,''),COALESCE(phone,'')) AS annex"))
            ->get()->unique('annex')->load('region','leader','statut','user','title','media','region_admin','departement','arrondissement');
        //On construit un objet avec les informations complémentaires qui s'y joignent
        //LES REQUETES
        $items = [];
        $index = 1;
        foreach ($data->list as $item){
            $items[] = ['region'=>$this->getName($item->region),'N° Ordre'=>$index,'Nom du chef du village ou chef de bloc'=>$item->chief,
                'Région Administrative'=>$this->getName($item->region_admin),'Département Administratif'=>$this->getName($item->departement),'Arrondissement Administratif'=>$this->getName($item->arrondissement),
                'Nom du FL Feeder Leader ou AL eneo ayant sensibilisé le leader social'=>$item->leader->name,'Caractéristique du leader'=>$item->feature->name,
                'Titre officiel du leader social'=>$item->title->name,'Date formation du leader'=>date('d/m/Y',strtotime($item->date)),'Nom du bloc ou village'=>$item->village,
                'Statut sensibilisation du village'=>$item->statut->name,'N° Téléphone du leader ou de son representant'=>$item->phone,
                'Nombre de sensibilisées'=>$item->number,'Départ ou Feeder HTA alimentant le bloc ou le village'=>$item->depart,
                'Dérivation ou Tronçon du départ ou Feeder HTA'=>$item->trunk,'Agent saisi'=>$item->user->name,'Observation'=>$item->comment
                ];
            ++$index;
        }
        $data->list = $items;

        return Excel::create('Feeders', function($excel) use ($data) {
            $excel->sheet('Liste', function($sheet) use ($data){
                $sheet->fromArray($data->list);
            });
        })->download('xlsx');
    }
}
