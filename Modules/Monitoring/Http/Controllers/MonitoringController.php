<?php

namespace Modules\Monitoring\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Region;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Freak\Entities\Agence;
use Modules\Monitoring\Entities\Archive;
use Modules\Monitoring\Entities\Cumul;
use Modules\Monitoring\Entities\Monitoring;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Rap2hpoutre\FastExcel\FastExcel;

class MonitoringController extends Controller
{
    use DispatchesJobs;
    private $module = 'Monitoring';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '164M');
        $this->middleware('auth');
    }

    //La fonction qui permet de faire ressortir tous les APB en cours
    public function billing(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC014')->Where('type_compteur','POSTPAID')
            ->orderBy('date_abonnement','DESC')->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.billing',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Inactivation in Process" en cours
    public function inactive(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC028')->orderBy('date_resiliation','DESC')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.inactivation',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Customers Without Meter" en cours
    public function without(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC020')->orderBy('date_compteur','ASC')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.without_meter',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Pending connection" en cours
    public function connection(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC011')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.connection',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Pending subscription" en cours
    public function subscription(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC040')->orderBy('date_abonnement','ASC')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.subscription',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les Difference Meters en cours
    public function difference(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC060')
            ->orderBy('date_compteur','DESC')->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.difference',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les SC1 et SC2 en cours
    public function sc(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where(function ($query){
            $query->Where('code','EC071')->orWhere('code','EC072');
        })->orderBy('date_abonnement','DESC')->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.sc',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Defective Meters" en cours
    public function defective(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC065')
            ->orderBy('date_compteur','ASC')->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.defective',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Defective Meters" en cours
    public function fraud(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC066')
            ->orderBy('date_abonnement','ASC')->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.fraud',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Reclamations" en cours
    public function claim(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where(function ($query){
            $query->Where('code','ZQ003')->orWhere('code','ZQ004');
        })->orderBy('date_abonnement','DESC')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.claim',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Nouveaux branchements" en cours
    public function new(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC050')->orderBy('date_abonnement','DESC')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.new',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Zéros Facturés" en cours
    public function zero(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC091')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.zero',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Non Facturés" en cours
    public function non(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC093')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.non',compact('monitorings'));
    }

    //La fonction qui permet de faire ressortir tous les "Estimés" en cours
    public function estimate(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $monitorings = $this->filterByRole()->Where('code','EC092')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')
            ->limit(HomeController::$limit)->get()->load('agence');
        return view('monitoring::pages.estimate',compact('monitorings'));
    }


    //Les fonctions annexes
    private function filterByRole($type='current')
    {
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $user = Auth::user();
        if($type == 'current') $result = Monitoring::Where('resolve','INSTANCE')->unique('key');
        if($type == 'cumul') $result = Cumul::Where('resolve','INSTANCE')->unique('key');
        if($type == 'archive') $result = Archive::Where('resolve','INSTANCE')->unique('key');
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-monitoring'])) return $result->Where('cod_unicom','!=','0');
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-monitoring']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return $result->WhereIn('cod_unicom',Agence::select('cod_unicom')->Where('nom_region',$user->town)->get()->toArray());
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-monitoring']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return $result->WhereIn('cod_unicom',Agence::select('cod_unicom')->Where('nom_dex',$user->town)->get()->toArray());
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['agence-monitoring']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return $result->whereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return $result->Where('cod_unicom','!=','0');
        }
    }

    //Fonctions de téléchargement du fichier EXCEL
    public function Excel($type){
        //On crée l'object porteur
        $data = new \stdClass();
        //List
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 4Go
        ini_set('memory_limit', '4096M');
        $current = $this->filterByRole();
        $archive = $this->filterByRole('archive');
        $cumul = $this->filterByRole('cumul');
        if($type=='billing'){
            //On créé la requête et les exporter
            $data->current = $this->arr_billing($current->where('code','EC014')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'), true);
            $data->archive = $this->arr_billing($archive->where('code','EC014')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
            $data->cumul = $this->arr_billing($cumul->where('code','EC014')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
        }
        if($type=='inactive'){
            //On créé la requête et les exporter
            $data->current = $this->arr_inactivation($current->Where('code','EC028')->orderBy('date_resiliation','DESC')->get()->load('agence'), true);
            $data->archive = $this->arr_inactivation($archive->Where('code','EC028')->orderBy('date_resiliation','DESC')->get()->load('agence'));
            $data->cumul = $this->arr_inactivation($cumul->Where('code','EC028')->orderBy('date_resiliation','DESC')->get()->load('agence'));
        }
        if($type=='without'){
            //On créé la requête et les exporter
            $data->current = $this->arr_without($current->where('code','EC020')->orderBy('date_abonnement','ASC')->get()->load('agence'), true);
            $data->archive = $this->arr_without($archive->where('code','EC020')->orderBy('date_abonnement','ASC')->get()->load('agence'));
            $data->cumul = $this->arr_without($cumul->where('code','EC020')->orderBy('date_abonnement','ASC')->get()->load('agence'));
        }
        if($type=='connection'){
            //On créé la requête et les exporter
            $data->current = $this->arr_connection($current->Where('code','EC011')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'),true);
            $data->archive = $this->arr_connection($archive->Where('code','EC011')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
            $data->cumul = $this->arr_connection($cumul->Where('code','EC011')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
        }
        if($type=='non'){
            //On créé la requête et les exporter
            $data->current = $this->arr_connection($current->Where('code','EC093')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'),true);
            $data->archive = $this->arr_connection($archive->Where('code','EC093')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
            $data->cumul = $this->arr_connection($cumul->Where('code','EC093')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
        }
        if($type=='estimate'){
            //On créé la requête et les exporter
            $data->current = $this->arr_connection($current->Where('code','EC092')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'),true);
            $data->archive = $this->arr_connection($archive->Where('code','EC092')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
            $data->cumul = $this->arr_connection($cumul->Where('code','EC092')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
        }
        if($type=='zero'){
            //On créé la requête et les exporter
            $data->current = $this->arr_connection($current->Where('code','EC091')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'),true);
            $data->archive = $this->arr_connection($archive->Where('code','EC091')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
            $data->cumul = $this->arr_connection($cumul->Where('code','EC091')->orderBy('date_abonnement','DESC')->Where('type_compteur','POSTPAID')->get()->load('agence'));
        }
        if($type=='subscription'){
            //On créé la requête et les exporter
            $data->current = $this->arr_subscription($current->Where('code','EC040')->orderBy('date_abonnement','ASC')->get()->load('agence'));
            $data->archive = $this->arr_subscription($archive->Where('code','EC040')->orderBy('date_abonnement','ASC')->get()->load('agence'));
            $data->cumul = $this->arr_subscription($cumul->Where('code','EC040')->orderBy('date_abonnement','ASC')->get()->load('agence'));
        }
        if($type=='claim'){
            //On créé la requête et les exporter
            $data->current = $this->arr_claim($current->Where(function ($query){
                $query->Where('code','ZQ003')->orWhere('code','ZQ004');
            })->orderBy('date_abonnement','DESC')->get()->load('agence'), true);
            $data->archive = $this->arr_claim($archive->Where(function ($query){
                $query->Where('code','ZQ003')->orWhere('code','ZQ004');
            })->orderBy('date_abonnement','DESC')->get()->load('agence'));
            $data->cumul = $this->arr_claim($cumul->Where(function ($query){
                $query->Where('code','ZQ003')->orWhere('code','ZQ004');
            })->orderBy('date_abonnement','DESC')->get()->load('agence'));
        }
        if($type=='new'){
            //On créé la requête et les exporter
            $data->current = $this->arr_new($current->Where('code','EC050')->orderBy('date_abonnement','DESC')->get()->load('agence'));
            $data->archive = $this->arr_new($archive->Where('code','EC050')->orderBy('date_abonnement','DESC')->get()->load('agence'));
            $data->cumul = $this->arr_new($cumul->Where('code','EC050')->orderBy('date_abonnement','DESC')->get()->load('agence'));
        }
        if($type=='difference'){
            //On créé la requête et les exporter
            $data->current = $this->arr_difference($current->where('code','EC060')->orderBy('date_compteur','ASC')->get()->load('agence'),true);
            $data->archive = $this->arr_difference($archive->where('code','EC060')->orderBy('date_compteur','ASC')->get()->load('agence'));
            $data->cumul = $this->arr_difference($cumul->where('code','EC060')->orderBy('date_compteur','ASC')->get()->load('agence'));
        }
        if($type=='defective'){
            //On créé la requête et les exporter
            $data->current = $this->arr_defective($current->where('code','EC065')->orderBy('date_compteur','ASC')->get()->load('agence'),true);
            $data->archive = $this->arr_defective($archive->where('code','EC065')->orderBy('date_compteur','ASC')->get()->load('agence'));
            $data->cumul = $this->arr_defective($cumul->where('code','EC065')->orderBy('date_compteur','ASC')->get()->load('agence'));
        }
        if($type=='fraud'){
            //On créé la requête et les exporter
            $data->current = $this->arr_fraud($current->where('code','EC066')->orderBy('date_abonnement','ASC')->get()->load('agence'),true);
            $data->archive = $this->arr_fraud($archive->where('code','EC066')->orderBy('date_abonnement','ASC')->get()->load('agence'));
            $data->cumul = $this->arr_fraud($cumul->where('code','EC066')->orderBy('date_abonnement','ASC')->get()->load('agence'));
        }
        if($type=='sc'){
            //On créé la requête et les exporter
            $data->current = $this->arr_sc($current->Where(function ($query){
                $query->Where('code','EC071')->orWhere('code','EC072');
            })->orderBy('date_abonnement','DESC')->get()->load('agence'),true);
            $data->archive = $this->arr_sc($archive->Where(function ($query){
                $query->Where('code','EC071')->orWhere('code','EC072');
            })->orderBy('date_abonnement','DESC')->get()->load('agence'));
            $data->cumul = $this->arr_sc($cumul->Where(function ($query){
                $query->Where('code','EC071')->orWhere('code','EC072');
            })->orderBy('date_abonnement','DESC')->get()->load('agence'));
        }
        return Excel::create('Monitoring', function($excel) use ($data) {
                $excel->sheet('Instances', function($sheet) use ($data){
                    $sheet->fromArray($data->current);
                });
                $excel->sheet('Closing M-1', function($sheet) use ($data){
                    $sheet->fromArray($data->archive);
                });
                $excel->sheet('Resolve MTD', function($sheet) use ($data){
                    $sheet->fromArray($data->cumul);
                });
        })->download('xlsx');
    }

    //L'Array de APB
    private function arr_billing($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,'Nom client'=>$item->name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,
                'Agent pose'=>$item->name_meter,'Matricule Initiateur'=>$item->matricule_meter, 'Agent Initiateur'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ];
        }
        return $tmp;
    }

    //L'Array des Inactivations In Process
    private function arr_inactivation($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Date de résiliation'=>$item->date_resiliation,'Statut'=>$item->statut,
                'Etat'=>$item->resolve,'Nom client'=>$item->name,'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,
                'Date installation'=>$item->date_compteur,'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,
                'Matricule pose'=>$item->matricule_meter,'Agent pose'=>$item->name_meter,'Matricule Initiateur'=>$item->matricule_meter, 'Agent Initiateur'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }
        return $tmp;
    }
    
    //L'Array des Customers Without Meter
    private function arr_without($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,'Nom client'=>$item->name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Ancien Compteur'=>$item->compteur,'Date dépose'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,'Matricule dépose'=>$item->matricule_meter,
                'Agent Dépose'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }
        return $tmp;
    }

    //L'Array des Pendings Connection
    private function arr_connection($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,'Nom client'=>$item->name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,
                'Agent pose'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }
        return $tmp;
    }

    //L'Array des Pendings Subscription
    private function arr_subscription($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Work request'=>$item->work_request,
                'Date Paiement'=>$item->date_abonnement,'Dernière MAJ'=>$item->date_resiliation,'Statut'=>$item->statut,'Etat'=>$item->resolve,
                'Nom client'=>$item->name,'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Type compteur'=>$item->type_compteur,
                'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,
                'Agent pose'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ];
        }
        return $tmp;
    }

    //L'Array des réclamations
    private function arr_claim($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date'=>$item->date_abonnement,'Statut'=>$item->statut,'Type Complaint'=>$item->type_complaint,'Etat'=>$item->resolve,
                'Numéro réclamation'=>$item->num_os,'Numéro Facture'=>$item->bill_no!=0?$item->bill_no:'','Nom client'=>$item->name,'GPS'=>$item->gps,
                'Cycle'=>$item->cycle,'Compteur'=>$item->compteur, 'Date installation'=>$item->date_compteur,'Type compteur'=>$item->type_compteur,
                'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,'Agent pose'=>$item->name_meter,'Matricule Initiateur'=>$item->matricule_meter, 'Agent Initiateur'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
                ,'Commentaire'=>$item->comment
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }
        return $tmp;
    }

    //L'Array des new Connection
    private function arr_new($items):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = [
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Work request'=>$item->work_request,
                'Numéro OS'=>$item->num_os,'Date Paiement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,
                'Nom client'=>$item->name,'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Contractant'=>$item->compteur,'Date assignation'=>$item->date_resiliation,
                'Type branchement'=>$item->type_complaint,'Téléphone'=>$item->comment,'Ancienneté'=>$item->moment
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ];
        }
        return $tmp;
    }

    //L'Array des Difference Meters
    private function arr_difference($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,'Nom client'=>$item->name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,
                'Agent pose'=>$item->name_meter,'Matricule Initiateur'=>$item->matricule_meter, 'Agent Initiateur'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }
        return $tmp;
    }

    //L'Array des Defective Meters
    private function arr_defective($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,'Nom client'=>$item->name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,
                'Agent pose'=>$item->name_meter,'Matricule Initiateur'=>$item->matricule_meter, 'Agent Initiateur'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }
        return $tmp;
    }

    //L'Array des Installations fraudes
    private function arr_fraud($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,'Nom client'=>$item->name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,
                'Agent pose'=>$item->name_meter,'Matricule Initiateur'=>$item->matricule_meter, 'Agent Initiateur'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }
        return $tmp;
    }

    //L'Array des SC1 & SC2
    private function arr_sc($items, $instance=false):array {
        $tmp = [];
        foreach ($items as $item){
            $tmp[] = array_merge([
                'Region'=>$item->agence->nom_region,'DEC'=>$item->agence->nom_dex,'Agence'=>$item->agence->name,'Contrat'=>$item->contrat,
                'Date d\'abonnement'=>$item->date_abonnement,'Statut'=>$item->statut,'Etat'=>$item->resolve,'Nom client'=>$item->name,
                'GPS'=>$item->gps, 'Cycle'=>$item->cycle,'Compteur'=>$item->compteur,'Date installation'=>$item->date_compteur,
                'Type compteur'=>$item->type_compteur,'Ancienneté'=>$item->moment,'Matricule pose'=>$item->matricule_meter,
                'Agent pose'=>$item->name_meter,'Matricule Initiateur'=>$item->matricule_meter, 'Agent Initiateur'=>$item->name_meter
                ,'EP'=>$item->ep,'ETAT'=>$item->etat,'GC'=>$item->gc,'Agent Eneo'=>$item->agent,'GBT'=>$item->gbt,'BT'=>$item->bt
            ],$instance?['Numéro OS'=>$item->num_os,'Statut OS'=>$item->statut_os,'Last reading index'=>$item->last_reading_index,
                'Date Last Index'=>$item->date_last_index, 'Reading removal index'=>$item->reading_removal_index,
                'Date remove Index'=>$item->date_reading_removal_index,'Total Estimation'=>$item->total_estimation
            ]:[]);
        }

        return $tmp;
    }
    
}
