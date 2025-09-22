<?php

namespace Modules\Dispatching\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Dispatching\Entities\Caisse;
use Modules\Dispatching\Entities\CashierDispatch;
use Modules\Dispatching\Entities\Dispatch;
use Modules\Dispatching\Entities\FunctionAgencyDispatch;
use Modules\Freak\Entities\Agence;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Rap2hpoutre\FastExcel\FastExcel;

class DispatchingController extends Controller
{

    private $module = 'Dispatching';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
        $this->middleware('auth');
    }

    //Les DATA
    public function granularity($user){
        $sql= "SELECT c.id_caisse, c.id_cashier
                            FROM cashier_dispatches c JOIN dispatches d ON c.id = d.id_dispatch
                            WHERE d.visibility AND d.`type` = 'cashier' AND DAY(d.date) = DAY(SYSDATE()) ";
        $item = new \stdClass();
        $item->user = $user->load('role','extra');
        $item->regions = Region::all()->load('dex','agence');
        $item->dexes = Dex::Where('id_region','!=',0)->Where('id','<=',50)->Where('id','>=',7)->get()->load('region','agence');
        $item->agences = Agence::all()->load('region','dex');
        $item->functions = FunctionAgencyDispatch::all();
        $item->caisses = $this->filterCaisseByRole($user)->Where('name','NOT LIKE','%ALONE%')
            ->WhereNotIn('id',collect(\DB::select($sql))->map(function($x){return (array)$x->id_caisse;})->toArray())
            ->orderBy('type','DESC')->orderBy('name','ASC')->get();
        $item->cashiers = adminController::filterStaffByRole($user)->orderBy('id_function','ASC')->orderBy('name','ASC')->Where('visibility',true)
            ->WhereNotIn('id',collect(\DB::select($sql))->map(function($x){return (array)$x->id_cashier;})->toArray())
            ->get()->load('region','dex','agence','function');
        $item->teams = adminController::filterTeamByRole($user)
            ->WhereNotIn('id',$this->filterByRole($user)->select('id_dispatch')->Where('visibility',true)->Where('type','team')
                ->Where(\DB::Raw('DAY(date)'),'=',\DB::Raw('DAY(sysdate())'))->get()->toArray()
            )
            ->get()->load('region','dex','agence','function');
        return $item;
    }

    public function data(){
        $item = self::granularity(Auth::user()->load('role'));
        return compact('item');
    }
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function cashier(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $cashiers = $this->filterByRole(Auth::user()->load('role'))->Where('visibility',true)->Where('type','cashier')->orderBy('date','DESC')->orderBy('time','ASC')
                    ->Where(\DB::Raw('WEEK(date)'),'=',\DB::Raw('WEEK(sysdate())'))->Where(\DB::Raw('YEAR(date)'),'=',\DB::Raw('YEAR(sysdate())'))
                    ->limit(3*HomeController::$limit)->get()->load('region','dex','agence','dispatch.caisse','dispatch.cashier.function','user','misajour');
        return view('dispatching::pages.cashier.list', compact('cashiers'));
    }

    public function team(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $teams = $this->filterByRole(Auth::user()->load('role'))->Where('visibility',true)->Where('type','team')->orderBy('date','DESC')->orderBy('time','ASC')
                    ->Where(\DB::Raw('WEEK(date)'),'=',\DB::Raw('WEEK(sysdate())'))->Where(\DB::Raw('YEAR(date)'),'=',\DB::Raw('YEAR(sysdate())'))
                    ->limit(3*HomeController::$limit)->get()->load('region','dex','agence','dispatch','user','misajour');
        return view('dispatching::pages.team.list', compact('teams'));
    }

    public function caisse(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $caisses = $this->filterCaisseByRole(Auth::user()->load('role'))->Where('type','<>','STRONG BOX ONLY')->Where('name','NOT LIKE','%ALONE%')
                        ->orderBy('opening_at','DESC')->limit(HomeController::$limit/10)->get()->load('region','dex','agence');
        return view('dispatching::pages.cashier.caisse', compact('caisses'));
    }

    public function strong(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $caisses = $this->filterCaisseByRole(Auth::user()->load('role'))->Where('type','STRONG BOX ONLY')->Where('name','NOT LIKE','%ALONE%')
                        ->orderBy('opening_at','DESC')->limit(HomeController::$limit/10)->get()->load('region','dex','agence');
        return view('dispatching::pages.cashier.strong', compact('caisses'));
    }

    public function createCashier(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('dispatching::pages.cashier.create');
    }

    public function saveCashier(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        foreach ($request->assign as $item){
            $cashier = CashierDispatch::create(array_merge($request->only('id_region','id_dex','id_agence'),
                ['id_caisse'=>$item['id_caisse'],'id_cashier'=>$item['id_cashier']]));
            $arr = array_merge($request->only('id_region','id_dex','id_agence','date','time','comment'),
                ['id_dispatch'=>$cashier->id,'name'=>$item['comment'],'type'=>'cashier','created_by'=>Auth::id(),'updated_by'=>Auth::id()]);
            Dispatch::create($arr);

        }
        return back()->with('success','Creation réussie');

    }

    public function createTeam(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        return view('dispatching::pages.team.create');
    }

    public function saveTeam(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        foreach ($request->assign as $item){
            $arr = array_merge($request->only('id_region','id_dex','id_agence','date','time','comment'),
                ['id_dispatch'=>$item['id_dispatch'],'name'=>$item['comment'],'type'=>'team','created_by'=>Auth::id(),'updated_by'=>Auth::id()]);
            Dispatch::create($arr);

        }
        return back()->with('success','Creation réussie');

    }

    public function delete($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Dispatch::find($id)->update(['visibility'=>false]);
        return back()->with('success','Suppression avec sucess');
    }

    //The annex functions
    //Filter function
    //Filter of Assign
    private function filterByRole($user){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        if (RenseignementController::contient($user->role, ['admin', 'nation-dispatch'])) return Dispatch::Where('id','>',0);
        else {
            if (RenseignementController::contient($user->role, ['region-dispatch']))
                foreach (Region::all()->all() as $region) {
                    if ($region->name == $user->town) {
                        return Dispatch::whereHas('Region', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            if (RenseignementController::contient($user->role, ['dex-dispatch']))
                foreach (Dex::all()->all() as $dex) {
                    if ($dex->name == $user->town) {
                        return Dispatch::whereHas('Dex', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            if (RenseignementController::contient($user->role, ['agence-dispatch']))
                foreach (Agence::all()->all() as $agence) {
                    if ($agence->name == $user->town) {
                        return Dispatch::whereHas('Agence', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            return Dispatch::find(0);
        }
    }
    //Filter of Caisse
    private function filterCaisseByRole($user){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        if (RenseignementController::contient($user->role, ['admin', 'nation-dispatch'])) return Caisse::Where('name','NOT LIKE','%ALONE%');
        else {
            if (RenseignementController::contient($user->role, ['region-dispatch']))
                foreach (Region::all()->all() as $region) {
                    if ($region->name == $user->town) {
                        return Caisse::Where('name','NOT LIKE','%ALONE%')->whereHas('Region', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            if (RenseignementController::contient($user->role, ['dex-dispatch']))
                foreach (Dex::all()->all() as $dex) {
                    if ($dex->name == $user->town) {
                        return Caisse::Where('name','NOT LIKE','%ALONE%')->whereHas('Dex', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            if (RenseignementController::contient($user->role, ['agence-dispatch']))
                foreach (Agence::all()->all() as $agence) {
                    if ($agence->name == $user->town) {
                        return Caisse::Where('name','NOT LIKE','%ALONE%')->whereHas('Agence', function ($query) use ($user) {
                            $query->Where('name', $user->town);
                        });
                    }
                }
            return Caisse::find(0);
        }
    }
    //Filter of zone
    private function filterZoneByRole(){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $user = Auth::user()->load('role');
        if (RenseignementController::contient($user->role, ['admin', 'nation-dispatch'])) return Agence::Where('id','>=',0);
        if (RenseignementController::contient($user->role, ['region-dispatch'])) return Agence::Where('nom_region',$user->town);
        if (RenseignementController::contient($user->role, ['dex-dispatch'])) return Agence::Where('nom_dex',$user->town);
        if (RenseignementController::contient($user->role, ['agence-dispatch']))  return Agence::Where('name',$user->town);
        return Caisse::find(0);
    }

    //Fonction de vérification de nom
    private function getName($item){
        return $item != null? $item->name:$item;
    }

    //Excel
    public function excelCaisse($type){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $query = $this->filterCaisseByRole(Auth::user()->load('role'))->orderBy('opening_at','DESC');
        if($type == 'caisse') $query->Where('type','<>','STRONG BOX ONLY');
        else $query->Where('type','STRONG BOX ONLY');
        $data->list = $query->get()->load('region','dex','agence');
        return (new FastExcel($data->list))->download('Caisses CMS.xlsx',function ($item){
            return  [
                'Region'=>$this->getName($item->region),'DEC'=>$this->getName($item->dex),'Agence'=>$this->getName($item->agence),
                'Nom'=>$item->name,'Code caisse'=>$item->cod_caja,'State'=>$item->state,'Date dernière ouverture'=>date('d/m/Y',strtotime($item->opening_at)),
                'Type'=>$item->type == 'ON-LINE ONLY'?'CMS':'SMART CASH','Compte Ouverture CMS'=>$item->matricule_usr,
                'Date création'=>date('d/m/Y',strtotime($item->created_at))
            ];
        });
    }

    public function Excel($type){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $arr = $this->filterZoneByRole()->select('id')->get()->toArray();
        if($type == 'cashier' && !empty($arr)){
            $list = $arr[0]['id'];
            foreach ($arr as $item) $list = $list.','.$item['id'];
            $sql = "SELECT DATE AS jour, nom_region, nom_dex, NAME as agence, min(superviseur) Superviseur, min(caisse_1) caisse_1, min(caisse_2) caisse_2, min(caisse_3) caisse_3,
                    min(caisse_4) caisse_4,min(caisse_5) caisse_5,min(caisse_6) caisse_6,min(tpe_1) tpe_1, min(tpe_2) tpe_2, min(tpe_3) tpe_3, min(tpe_4) tpe_4
                    FROM (SELECT DATE, nom_region, nom_dex, NAME,  CASE WHEN caisse LIKE '%SUPERVISEUR%' THEN MIN(TIME) END 'superviseur',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%2%' THEN MIN(TIME) END 'Caisse_1',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%2%' THEN MIN(TIME) END 'Caisse_2',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%3%' THEN MIN(TIME) END 'Caisse_3',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%4%' THEN MIN(TIME) END 'Caisse_4',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%5%' THEN MIN(TIME) END 'Caisse_5',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%6%' THEN MIN(TIME) END 'Caisse_6',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%TPE %' THEN MIN(TIME) END 'tpe_1',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%2%' THEN MIN(TIME) END 'tpe_2',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%3%' THEN MIN(TIME) END 'tpe_3',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%4%' THEN MIN(TIME) END 'tpe_4'
                    FROM (SELECT a.nom_region, a.nom_dex, a.name, c.`type` typ, c.name caisse, d.date, d.time
                    FROM agences a JOIN caisses c ON a.cod_unicom = c.cod_unicom
                    JOIN cashier_dispatches cd ON c.id = cd.id_caisse
                    JOIN dispatches d ON d.id_dispatch = cd.id
                    WHERE a.id IN (".$list.") AND  d.visibility AND WEEK(DATE) = WEEK(SYSDATE()) AND d.`type` = 'cashier') a
                    GROUP BY nom_region, nom_dex, NAME, DATE, typ, caisse) a
                    GROUP BY DATE, nom_region, nom_dex, name";
            $data->list = \DB::select($sql);
            return (new FastExcel($data->list))->download('Assignation.xlsx',function ($item){
                return  [
                    'Date'=> date('d/m/Y',strtotime($item->jour)),'Region'=> $item->nom_region, 'DEC'=> $item->nom_dex, 'Agence'=> $item->agence,
                    'Superviseur de caisse' => $item->Superviseur,'Caisse 1' => $item->caisse_1,'Caisse 2' => $item->caisse_2,'Caisse 3' => $item->caisse_3,
                    'Caisse 4' => $item->caisse_4,'Caisse 5' => $item->caisse_5,'Caisse 6' => $item->caisse_6,'TPE 1' => $item->tpe_1,'TPE 2' => $item->tpe_2,
                    'TPE 3' => $item->tpe_3,'TPE 4' => $item->tpe_4,
                ];
            });
        }
        if($type == 'team' && !empty($arr)){
            $list = $arr[0]['id'];
            foreach ($arr as $item) $list = $list.','.$item['id'];
            $sql = "SELECT DATE AS jour, nom_region, nom_dex, NAME as agence, min(superviseur) Superviseur, min(caisse_1) caisse_1, min(caisse_2) caisse_2, min(caisse_3) caisse_3,
                    min(caisse_4) caisse_4,min(caisse_5) caisse_5,min(caisse_6) caisse_6,min(tpe_1) tpe_1, min(tpe_2) tpe_2, min(tpe_3) tpe_3, min(tpe_4) tpe_4
                    FROM (SELECT DATE, nom_region, nom_dex, NAME,  CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%SUPERVISEUR%' THEN MIN(TIME) END 'superviseur',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%2%' THEN MIN(TIME) END 'Caisse_1',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%2%' THEN MIN(TIME) END 'Caisse_2',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%3%' THEN MIN(TIME) END 'Caisse_3',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%4%' THEN MIN(TIME) END 'Caisse_4',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%5%' THEN MIN(TIME) END 'Caisse_5',
                     CASE WHEN typ = 'ON-LINE ONLY' AND caisse LIKE '%6%' THEN MIN(TIME) END 'Caisse_6',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%TPE %' THEN MIN(TIME) END 'tpe_1',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%2%' THEN MIN(TIME) END 'tpe_2',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%3%' THEN MIN(TIME) END 'tpe_3',
                     CASE WHEN typ = 'OFF-LINE ONLY' AND caisse LIKE '%4%' THEN MIN(TIME) END 'tpe_4'
                    FROM (SELECT a.nom_region, a.nom_dex, a.name, c.`type` typ, c.name caisse, d.date, d.time
                    FROM agences a JOIN caisses c ON a.cod_unicom = c.cod_unicom
                    JOIN cashier_dispatches cd ON c.id = cd.id_caisse
                    JOIN dispatches d ON d.id_dispatch = cd.id
                    WHERE a.id IN (".$list.") AND  d.visibility AND WEEK(DATE) = WEEK(SYSDATE()) AND d.`type` = 'cashier') a
                    GROUP BY nom_region, nom_dex, NAME, DATE, typ, caisse) a
                    GROUP BY DATE, nom_region, nom_dex, name";
            $data->list = \DB::select($sql);
            return (new FastExcel($data->list))->download('Assignation.xlsx',function ($item){
                return  [
                    'Date'=> date('d/m/Y',strtotime($item->jour)),'Region'=> $item->nom_region, 'DEC'=> $item->nom_dex, 'Agence'=> $item->agence,
                    'Superviseur de caisse' => $item->Superviseur,'Caisse 1' => $item->caisse_1,'Caisse 2' => $item->caisse_2,'Caisse 3' => $item->caisse_3,
                    'Caisse 4' => $item->caisse_4,'Caisse 5' => $item->caisse_5,'Caisse 6' => $item->caisse_6,'TPE 1' => $item->tpe_1,'TPE 2' => $item->tpe_2,
                    'TPE 3' => $item->tpe_3,'TPE 4' => $item->tpe_4,
                ];
            });
        }
        return (new FastExcel([]))->download('Assignation.xlsx', function($item){
            return [];
        });

    }
}
