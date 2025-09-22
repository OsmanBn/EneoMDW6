<?php

namespace Modules\Customer\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Module;
use App\Region;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Customer\Entities\CustomerInfo;
use Modules\Customer\Entities\CustomerInfoType;
use Modules\Freak\Entities\Agence;
use Modules\Freak\Entities\Freak;
use Modules\Freak\Entities\Sumcon;
use Modules\Program\Entities\ActionProgram;
use Modules\Program\Entities\Program;
use Modules\Program\Entities\StatutProgram;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Rap2hpoutre\FastExcel\FastExcel;

class CustomerController extends Controller
{
    use DispatchesJobs;
    private $module = 'Customer';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '164M');
        $this->middleware('auth');
    }

    public function list()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $customers = $this->filterByRole()->limit(HomeController::$limit)->get()->load('contact.type');
        return view('customer::pages.list',compact('customers'));
    }

    public function info()
    {
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $customers = $this->filterInfoByRole()->limit(HomeController::$limit)->get()->load('region','dex','agence','sumcon','type','user');
        return view('customer::pages.info',compact('customers'));
    }


    public function saveContact(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        foreach ($request->contact as $contact){
            $arr = array_merge(['id_user'=>Auth::id(),'name'=>$contact['name'],'id_type'=>$contact['id_type']],
                $request->only('id_region','id_dex','id_agence','nis_rad'));
            CustomerInfo::create($arr);
        }
        return back()->with('success','Création d\'un contact réussie');
    }


    //Les fonctions annexes
    private function filterByRole()
    {
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $user = Auth::user();
        $result = Sumcon::query();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-customer'])) return $result;
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-customer'])) $result->Where('region',$user->town);
            if(RenseignementController::contient($user->load('role')->role,['dex-customer']))$result->Where('dex',$user->town);
            if(RenseignementController::contient($user->load('role')->role,['agence-customer']))$result->Where('agence',$user->town);
            return $result;
        }
    }

    private function filterInfoByRole()
    {
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $user = Auth::user();
        $result = CustomerInfo::query();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-customer']))return $result;
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-customer']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return $result->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-customer']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return $result->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['agence-customer']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return $result->whereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return $result;
        }
    }
    //La fonction qui permet de charger les données annexes du module Program
    public function data(){
        $item = new \stdClass();
        $item->user = Auth::user()->load('role');
        $item->regions = Region::all()->load('dex','agence');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region','agence');
        $item->agences = Agence::all()->load('region','dex');
        $item->types = CustomerInfoType::all();
        return compact('item');
    }
    //Fonction qui permet de donner les informations d'un contrat
    public function getCms(Request $request){
        $item = Sumcon::Where('nis_rad',$request->nis_rad)->select('nis_rad','agence','name','compteur')->first();
        return compact('item');
    }

    //Fonctions de téléchargement du fichier EXCEL
    public function Excel(){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $data->list = $this->filterByRole()->get();
        return (new FastExcel($data->list))->download('Customers List.xlsx',function ($item){
            return  [
                'Region'=>$item->region,'DEC'=>$item->dex,'Agence' =>$item->agence,
                'Contrat'=>$item->nis_rad,'Date abonnement'=>$item->f_abonnement,'Date Resiliation'=>$item->f_resiliation,
                'Nom'=>$item->name, 'Statut'=>$item->statut,'Itineraire'=>$item->itin,'Compteur'=>$item->compteur,
                'Date inst.'=>$item->date_inst,'SPN'=>$item->num_sum,'Puissance'=>$item->power,'GPS'=>$item->gps,
                'Premise'=>$item->premise,'phone'=>$item->phone,'User Updated'=>$item->usuario, 'Last updated'=>$item->created_at
            ];
        });
    }

    public function ExcelInfo(){
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $data->list = $this->filterInfoByRole()->get()->load('region','dex','agence','sumcon','type','user');
        return (new FastExcel($data->list))->download('Customers Informations.xlsx',function ($item){
            return  [
                'Region'=>$item->region->name,'DEC'=>$item->dex->name,'Agence' =>$item->agence->name,
                'Contrat'=>$item->sumcon->nis_rad,'Date abonnement'=>$item->sumcon->f_abonnement,'N° Telephone'=>$item->name,
                'Nom'=>$item->sumcon->name, 'Statut'=>$item->sumcon->statut,
            ];
        });
    }

}
