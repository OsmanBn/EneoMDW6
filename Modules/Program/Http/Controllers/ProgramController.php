<?php

namespace Modules\Program\Http\Controllers;

use App\Dex;
use App\Http\Controllers\HomeController;
use App\Jobs\importExcelFile;
use App\Module;
use App\Region;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Freak\Entities\Agence;
use Modules\Freak\Entities\Sumcon;
use Modules\Program\Entities\ActionProgram;
use Modules\Program\Entities\Budget;
use Modules\Program\Entities\Compteur;
use Modules\Program\Entities\Four;
use Modules\Program\Entities\Justificatif;
use Modules\Program\Entities\Objectif;
use Modules\Program\Entities\OneAndTwo;
use Modules\Program\Entities\Program;
use Modules\Program\Entities\StatutProgram;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Rap2hpoutre\FastExcel\FastExcel;
use function foo\func;

class ProgramController extends Controller
{
    use DispatchesJobs;
    private $module = 'Program 1-5';

    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '164M');
        $this->middleware('auth');
    }

    //La fonction qui permet de charger les données annexes du module Program
    public function data(){
        $item = new \stdClass();
        $item->user = Auth::user()->load('role');
        $item->regions = Region::all()->load('dex');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region');
        $item->actions = ActionProgram::all();
        $item->programs = Program::Where('statut',true)->orderBy('name','ASC')->get();
        $item->illegaux = Program::Where('statut',true)
            ->Where(function ($query){
                $query->Where('id',2)->orWhere('id',4);
            })->orderBy('name','ASC')->get();
        $item->fours = Program::Where('statut',true)
            ->Where(function ($query){
                $query->Where('cod_sous_program','like','4%')->orWhere('cod_sous_program','like','5%');
            })->orderBy('name','ASC')->get();
        $item->prepaids = Program::Where('statut',true)->Where('cod_program',7)->orderBy('name','ASC')->get();
        $item->statuts = StatutProgram::all();
        $item->budgets = Budget::all();
        return compact('item');
    }

    //La fonction qui appelle la vue du programme 1: Reduction des pertes
    public function one(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $programs = $this->filterByRole('one')
            ->Where('cod_program',1)->orderBy('date','DESC')->get()
            ->load('region','dex','user','statut');
        return view('program::pages.one',compact('programs'));
    }

    public function editone($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $program = OneAndTwo::find($id);
        return view('program::pages.updateone',compact('program'));
    }

    public function deleteone($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        OneAndTwo::find($id)->delete();
        return back();
    }

    public function two(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $programs = $this->filterByRole('one')
            ->Where('cod_program',2)->orderBy('date','DESC')->get()
            ->load('region','dex','user','statut','action');
        return view('program::pages.two',compact('programs'));
    }

    public function edittwo($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $program = OneAndTwo::find($id)->load('action');
        return view('program::pages.updatetwo',compact('program'));
    }

    public function four(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $programs = $this->filterByRole('four')
            ->whereBetween('id_program',[6,9])
            ->orderBy('created_at','DESC')
            ->limit(10*HomeController::$limit)->get()
            ->load('region','dex','user','program','budget')
            ->filter(function($program){
                return $program->program != null && $program->program->statut == true && ($program->program->cod_program == 4 || $program->program->cod_program == 5);
            });
        return view('program::pages.four',compact('programs'));
    }

    public function illegaux(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $programs = $this->filterByRole('four')
            ->Where(function ($query){
                $query->Where('id_program',2)->orWhere('id_program',4);
            })
            ->orderBy('created_at','DESC')
            ->limit(10*HomeController::$limit)->get()
            ->load('region','dex','user','program','budget')
            ->filter(function($program){
                return $program->program != null && $program->program->statut;
            });
        return view('program::pages.illegaux',compact('programs'));
    }

    public function prepaid(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $programs = $this->filterByRole('four')
            ->Where('id_program','>',10)
            ->orderBy('created_at','DESC')
            ->limit(10*HomeController::$limit)->get()
            ->load('region','dex','user','program','budget')
            ->filter(function($program){
                return $program->program != null && $program->program->statut && $program->program->cod_program == 7;
            });
        return view('program::pages.prepaid',compact('programs'));
    }

    public function objectif(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $programs = $this->filterByRole('objectif')->Where('visibility',true)
            ->orderBy('date','DESC')->get()
            ->load('region','dex','user');
        return view('program::pages.objectif',compact('programs'));
    }

    public function justificatif(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $programs = $this->filterByRole('justif')->Where('visibility',true)->orderBy('created_at','DESC')
            ->limit(10*HomeController::$limit)->get()
                    ->load('program','budget','user','media');
        return view('program::pages.justificatif',compact('programs'));

    }

    //La liste des compteur communicants
    public function compteur(){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $compteurs = Compteur::limit(10*HomeController::$limit)->get();
        return view('program::pages.compteur',compact('compteurs'));
    }

    public function EditObjectif($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $program = Objectif::find($id)->load('region','dex','user');
        return view('program::pages.updateobjectif',compact('program'));
    }

    //Les fonctions du programme 1
    public function saveOne(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['id_user'=>Auth::id(),'cod_program'=>1,'id_statut'=>StatutProgram::Where('name','DEMARRE')->first()->id],
            $request->only('id_region','id_dex','date','name','transfo','km_mt','km_bt','comment','date_livraison'));
        OneAndTwo::create($arr);
        return back();
    }

    public function UpdateOne(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(StatutProgram::find($request->id_statut)->name == 'LIVRE') $resolve = true;
        else $resolve = false;
        $arr = array_merge(['id_resolve'=>Auth::id(),'resolve'=>$resolve],
            $request->only('name','transfo','km_mt','km_bt','comment','date_livraison','id_statut'));
        OneAndTwo::find($request->id)->update($arr);
        return back();
    }

    //Les fonctions du programme 2
    public function saveTwo(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['id_user'=>Auth::id(),'cod_program'=>2,'id_statut'=>StatutProgram::Where('name','DEMARRE')->first()->id],
            $request->only('id_region','id_dex','date','name','transfo','km_mt','km_bt','comment','date_livraison','id_action'));
        OneAndTwo::create($arr);
        return back();
    }

    public function UpdateTwo(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        if(StatutProgram::find($request->id_statut)->name == 'LIVRE') $resolve = true;
        else $resolve = false;
        $arr = array_merge(['id_resolve'=>Auth::id(),'resolve'=>$resolve],
            $request->only('name','transfo','km_mt','km_bt','comment','date_livraison','id_statut','id_action'));
        OneAndTwo::find($request->id)->update($arr);
        return back();
    }

    //Les fonctions du programme 4
    public function saveFour(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        //On sauvegarde le fichier qu'on vient de charger
        $path = $this->writeFile($request->file,$request->extension);
        //On charge l'excel
        $this->dispatch((new importExcelFile($request->only('id_region','id_dex','id_program','id_budget'),$path))->onQueue('high'));
        //On créé l'objectif s'il n'existe pas
        $id = Auth::id();
        $date = now()->format('Y').'-02-01';
        $arr = array_merge(['id_create'=>$id,'id_update'=>$id,'date'=>$date,'comment'=>'automatically generated goal'],$request->only('id_region','id_dex'));
        if(empty(Objectif::Where('id_dex',$request->id_dex)->Where('date',$date)->Where('visibility',true)->get()->all())){
            Objectif::create($arr);
        }
        return back();
    }

    //Les fonctions du Compteur
    public function saveCompteur(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        //On sauvegarde le fichier qu'on vient de charger
        $path = $this->writeFile($request->file,$request->extension);
        //On charge l'excel
        $this->dispatch((new importExcelFile(null, $path,'compteur'))->onQueue('high'));
        return back();
    }

    //Les fonctions des objectifs
    public function SaveObjectif(Request $request){
        $result = new \stdClass();
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $id = Auth::id();
        $arr = array_merge(['id_create'=>$id,'id_update'=>$id],$request->only('id_region','id_dex','date','p1_projet','p1_illegaux','p2_transfo',
            'p2_illegaux','p4_normal','p4_cpt_com','p4_pas_bt_mt','p5_normal','p5_ep','comment'));
        if(empty(Objectif::Where('id_dex',$request->id_dex)->Where('date',$request->date)->Where('visibility',true)->get()->all())){
            Objectif::create($arr);
            $result->statut = true;
            $result->comment = 'Objectif créé';
        }else{
            $result->statut = false;
            $result->comment = 'Objectif existant pour cette session';
        }
        return compact('result');
    }

    public function UpdateObjectif(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $arr = array_merge(['id_update'=>Auth::id()],$request->only('id_region','id_dex','date','p1_projet','p1_illegaux','p2_transfo',
            'p2_illegaux','p4_normal','p4_cpt_com','p4_pas_bt_mt','p5_normal','p5_ep','comment'));
        Objectif::find($request->id)->update($arr);
        return back();
    }

    public function DeleteObjectif($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Objectif::find($id)->update(['visibility'=>false]);
        return back();
    }

    public function saveJustificatif(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $sumcon = Sumcon::Where('nis_rad',$request->nis_rad)->first();
        if($sumcon != null) $arr1 = ['id_user'=>Auth::id(),'updated_by'=>Auth::id(),'visibility'=>true,
            'agence'=>$sumcon->agence,'name'=>$sumcon->name,'f_abonnement'=>$sumcon->f_abonnement,
            'date_inst'=>$sumcon->compteur==$request->meter?$sumcon->date_inst:null];
        else $arr1 = ['id_user'=>Auth::id(),'updated_by'=>Auth::id(),'visibility'=>true];
        $arr = array_merge($arr1,$request->only('id_region','id_dex','id_budget','id_program','nis_rad','date','x','y','meter','comment'));
        $justif = Justificatif::create($arr);
        RenseignementController::saveFile($request,$justif->id,Module::Where('name','program')->first()->id,'Program'.HomeController::$directory.'Justificatif'
            .HomeController::$directory.now()->addHour(1)->format('Y'));
        return back()->with('success','Ajout d\'une justification réussie');
    }

    public function EditJustif($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'show');
        $program = Justificatif::find($id)->load('sumcon','program','budget','user');
        return view('program::pages.editjustificatif',compact('program'));
    }

    public function updateJustificatif(Request $request){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        $sumcon = Sumcon::Where('nis_rad',$request->nis_rad)->first();
        if($sumcon != null) $arr1 = ['updated_by'=>Auth::id(),'visibility'=>true,'agence'=>$sumcon->agence,'name'=>$sumcon->name,
            'f_abonnement'=>$sumcon->f_abonnement,'date_inst'=>$sumcon->compteur==$request->meter?$sumcon->date_inst:null];
        else $arr1 = ['updated_by'=>Auth::id(),'visibility'=>true];
        $arr = array_merge($arr1,$request->only('id_region','id_dex','id_budget','id_program','nis_rad','date','x','y','meter','comment'));
        $justif = Justificatif::find($request->id);
        $justif->update($arr);
        RenseignementController::saveFile($request,$justif->id,Module::Where('name','program')->first()->id,'Program'.HomeController::$directory.'Justificatif'
            .HomeController::$directory.now()->addHour(1)->format('Y'));
        return back()->with('success','Modification d\'une justification réussie');
    }

    public function DeleteJustif($id){
        HomeController::saveSession($this->module,explode('=',explode(';',$_SERVER['HTTP_COOKIE'])[1])[1],
            $_SERVER['REQUEST_URI'],'write');
        Justificatif::find($id)->update(['visibility'=>false]);
        return back();
    }

    //Les fonctions annexes
    //La fonction qui permet de charger les données annexes du module Program
    /*public function getData(){
        $item = new \stdClass();
        $item->user = Auth::user()->load('role');
        $item->regions = Region::all()->load('dex','agence');
        $item->dexes = Dex::Where('id_region','!=',0)->get()->load('region','agence');
        $item->agences = Agence::all()->load('region','dex');
        $item->budgets = Budget::all();
        $item->programs = Program::Where('statut',true)->WhereIn('cod_sous_program',[12,22,41,43,71,72,73])->get();
        return compact('item');
    }*/

    //Fonction qui permet de donner les informations d'un contrat
    public function getCms(Request $request){
        $item = Sumcon::Where('nis_rad',$request->nis_rad)->select('nis_rad','agence','name','compteur','date_inst')->first();
        return compact('item');
    }

    private function filterByRole($type)
    {
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $user = Auth::user();
        if(RenseignementController::contient($user->load('role')->role,['admin','nation-program']))
            if($type == 'one')return OneAndTwo::With('User');
            elseif($type == 'four') return Four::With('User');
            elseif ($type == 'justif') return Justificatif::With('User');
            else return Objectif::With('User');
        else{
            if(RenseignementController::contient($user->load('role')->role,['region-program']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        if($type == 'one') return OneAndTwo::With('User')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                        elseif($type == 'four') return Four::With('User')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                        elseif($type == 'justif') return Justificatif::With('User')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                        else return Objectif::With('User')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->load('role')->role,['dex-program']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        if($type == 'one') return OneAndTwo::With('User')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                        elseif($type == 'four') return Four::With('User')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                        elseif($type == 'justif') return Justificatif::With('User')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                        else return Objectif::With('User')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });

                    }
                }
            if($type == 'one') return OneAndTwo::find(0);
            elseif($type == 'four') return Four::find(0);
            else return Objectif::find(0);
        }
    }

    public static function writeFile($file,$extension,$folder = 'Program'){
        $exploded = explode(',',$file);
        //On décode le fichier
        $decoded = base64_decode($exploded[1]);
        $fileName = str_random().'.'.$extension;
        $path = HomeController::$directory.'store'.HomeController::$directory.$folder.HomeController::$directory.$fileName;
        //On le stocke dans le dossier public
        file_put_contents(public_path().$path, $decoded);
        return public_path().$path;

    }

    //La fonction qui permet d'exporter les données en EXCEL
    //Exporter les données du programme 4&5 et les illégaux
    public function exportFour($type){
        $data = new \stdClass();
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 9Go
        ini_set('memory_limit', '9216M');
        $data->four = $this->filterByRole('four')->Where('id_program','>=',6)
            ->orderBy('created_at','DESC')->get()->load('region','dex','user','program')
            ->filter(function ($program){
                return $program->program != null && $program->program->statut;
            });;
        //On construit un objet avec les informations complémentaires qui s'y joignent
        return (new FastExcel($data->four))->download('Programme 4.xlsx',function ($item){
            return ['region'=>$item->region->name,'dex'=>$item->dex->name,'contrat BT'=>$item->service_no,
                'programme'=>$item->program->lib_sous_program,'utilisateur'=>$item->user->name,'contrat MT'=>$item->mt,
                'Date'=>date('d-m-Y H:s',strtotime($item->created_at))];
        });
    }

    public function exportPrepaid($type){
        $data = new \stdClass();
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 9Go
        ini_set('memory_limit', '9216M');
        $data->four = $this->filterByRole('four')->Where('id_program','>',10)
            ->orderBy('created_at','DESC')->get()->load('region','dex','user','program')
        ->filter(function ($program){
            return $program->program != null && $program->program->statut && $program->program->cod_program == 7;
        });
        //On construit un objet avec les informations complémentaires qui s'y joignent
        return (new FastExcel($data->four))->download('Programme Prépayé.xlsx',function ($item){
            return ['region'=>$item->region->name,'dex'=>$item->dex->name,'contrat BT'=>$item->service_no,
                'programme'=>$item->program->lib_sous_program,'utilisateur'=>$item->user->name,'contrat MT'=>$item->mt,
                'Date'=>date('d-m-Y H:s',strtotime($item->created_at))];
        });
    }

    //Exporter les données du programme 4&5 et les illégaux
    public function exportCompteur($type){
        $data = new \stdClass();
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 9Go
        ini_set('memory_limit', '9216M');
        $data->compteur = Compteur::all();
        //On construit un objet avec les informations complémentaires qui s'y joignent
        return (new FastExcel($data->compteur))->download('Compteur Communicants.xlsx',function ($item){
            return ['Compteurs'=>$item->Compter];
        });
    }

    public function exportIllegaux($type){
        $data = new \stdClass();
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 9Go
        ini_set('memory_limit', '9216M');
        $data->illegaux = $this->filterByRole('four')
            ->Where(function ($query){
                $query->Where('id_program',2)->orWhere('id_program',4);
            })
            ->orderBy('created_at','DESC')
            ->get()->load('region','dex','user','program')
            ->filter(function ($program){
                return $program->program != null && $program->program->statut;
            });;
        return (new FastExcel($data->illegaux))->download('Programme illegaux.xlsx',function ($item){
            return ['region'=>$item->region->name,'dex'=>$item->dex->name,'contrat BT'=>$item->service_no,
                'programme'=>$item->program->lib_sous_program,'utilisateur'=>$item->user->name,
                'Date'=>date('d-m-Y H:s',strtotime($item->created_at))];
        });
    }

    //Exporter les données du programme 1 et 2
    public function exportOne($type){
        //On modifie le temps d'attente de la requête à l'infini
        set_time_limit(0);
        //On modifie la mémoire maximale demandée pour la requête à 2Go
        ini_set('memory_limit', '2048M');
        $data = new \stdClass();
        $data->one = $this->filterByRole('one')->Where('cod_program',1)
            ->orderBy('date','DESC')->get()->load('region','dex','user','statut');
        $data->two = $this->filterByRole('one')->Where('cod_program',2)
            ->orderBy('date','DESC')->get()->load('region','dex','user','statut','action');
        //On construit un objet avec les informations complémentaires qui s'y joignent
        $items = [];
        foreach ($data->one as $item){
            $items[] = ['Region'=>$item->region->name,'Délégation'=>$item->dex->name,'Nom projet'=>$item->name,
                'Date'=>$item->created_at,'Statut'=>$item->statut->name,'KM BT'=>$item->km_bt,'KM MT'=>$item->km_mt,
                'Transfo'=>$item->transfo,'Date livraison'=>$item->date_livraison,'utilisateur'=>$item->user->name,
                'programme'=>$item->program->name,'Commentaire'=>$item->comment];
        }
        $data->one = $items;
        $items = [];
        foreach ($data->two as $item){
            $items[] = ['Region'=>$item->region->name,'Délégation'=>$item->dex->name,'Nom projet'=>$item->name,
                'Date'=>$item->created_at,'Statut'=>$item->statut->name,'Action'=>$item->action->name,
                'KM BT'=>$item->km_bt,'KM MT'=>$item->km_mt,'Transfo'=>$item->transfo,
                'Date livraison'=>$item->date_livraison,'utilisateur'=>$item->user->name,
                'programme'=>$item->program->name,'Commentaire'=>$item->comment];
        }
        $data->two = $items;
        return Excel::create('Programme 1&2', function($excel) use ($data) {
            $excel->sheet('Red de Perte', function($sheet) use ($data){
                $sheet->fromArray($data->one);
            });
            $excel->sheet('Red & Qualite Service', function($sheet) use ($data){
                $sheet->fromArray($data->two);
            });
        })->download($type);
    }

    //Exporter les objectifs du programme
    public function exportObjectif($type){
        $data = new \stdClass();
        $data->objectif = $this->filterByRole('objectif')->orderBy('date','DESC')->get()->load('region','dex','user');
        //On construit un objet avec les informations complémentaires qui s'y joignent
        return (new FastExcel($data->objectif))->download('Objectifs.xlsx',function ($item){
            return ['Region'=>$item->region->name,'Délégation'=>$item->dex->name,'Période'=>date('Y',strtotime($item->date)),
                'P1 Projet'=>$item->p1_projet,'P1 Illegaux'=>$item->p1_illegaux,'Transfo'=>$item->p2_transfo,'P2 Illegaux'=>
                    $item->p2_illegaux, 'P4 Normalisation'=>$item->p4_normal,'P4 Cpt Com.'=>$item->p4_cpt_com,'P4 Passage BT-MT'=>
                    $item->p4_pas_bt_mt, 'P5 Normalisation'=>$item->p5_normal,'P5 EP'=>$item->p5_ep,'Utilisateur'=>$item->user->name,
                'Commentaire'=>$item->comment];
        });
    }

}
