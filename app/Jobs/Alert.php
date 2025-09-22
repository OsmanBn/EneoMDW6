<?php

namespace App\Jobs;

use App\Dex;
use App\Region;
use App\Role;
use App\RoleUser;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Dispatching\Entities\Dispatch;
use Modules\Dispatching\Http\Controllers\DispatchingController;
use Modules\Dispatching\Notifications\Relaunch;
use Modules\Freak\Entities\Agence;
use Modules\GC\Entities\Assign;
use Modules\GC\Entities\GC;
use Modules\GC\Notifications\AlertGC;
use Modules\GC\Notifications\EscaladeGC;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\Supply\Entities\BuyerSupply;
use Modules\Supply\Entities\DirectionSupply;
use Modules\Supply\Entities\Supply;
use Modules\Supply\Notifications\Late;
use Modules\Supply\Notifications\Reply;
use Modules\ToDoList\Entities\Visibility;
use Modules\ToDoList\Http\Controllers\ToDoListController;
use Modules\ToDoList\Entities\Element;
use Modules\ToDoList\Entities\SequenceDate;
use Modules\ToDoList\Entities\Task;
use Modules\ToDoList\Notifications\AlertTask;
use Modules\ToDoList\Notifications\CreateTask;
use Modules\ToDoList\Notifications\EscaladeTask;
use Modules\ToDoList\Notifications\Refus;
use Modules\ToDoList\Notifications\SummaryTask;
use function foo\func;

class Alert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $type;
    private $task;
    private $id_refus;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($type, $task=null, $id_refus=null)
    {
        $this->type = $type;
        $this->task = $task;
        $this->id_refus = $id_refus;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(){
        if($this->type == 'request-gc') return $this->request();
        if($this->type == 'task') return $this->task();
        if($this->type == 'summary') return $this->summary();
        if($this->type == 'outOfDelay') return $this->outofdelay();
        if($this->type == 'refus') return $this->refus($this->id_refus);
        if($this->type == 'escalade') return $this->escalade($this->task->task->id_supervision);
        if($this->type == 'late-supply') return $this->lateSupply();
        if($this->type == 'reply-supply') return $this->replySupply();
        if($this->type == 'relaunch-supply') return $this->relaunchSupply();
        if($this->type == 'unassign-gc') return $this->unassignGC();
        //Les functions de dispatching
        if($this->type == 'cashier-dispatch') return $this->cashierDispatch();
    }

    private function request(){
        //On notifie tous les utilisateurs des grands comptes ayant des requêtes
        $users = Role::Where('name','gc')->first()->load('same')->same;
        $users = $users->load('assign','gc.client','gc.complaint')->filter(function ($user){
            $row =  \DB::select(\DB::raw("SELECT COUNT(*) AS nombre, sum(a.limit< '".NOW()."') AS dela, 
                SUM(a.limit - INTERVAL 2 DAY <= '".NOW()."' AND a.limit>= '".NOW()."') AS entre 
                FROM assigns a JOIN g_cs g ON a.id_gc = g.id AND a.id_treat = g.id_assign WHERE 
                g.resolve = 'INSTANCE' AND a.id_treat = ".$user->id))[0];
            return $row->nombre != 0;
        });
        foreach ($users as $user){
//            $user = User::Where('matricule','admin')->first()->load('gc.client','gc.complaint');
            $row =  \DB::select(\DB::raw("SELECT COUNT(*) AS nombre, sum(a.limit< now()) AS dela, 
                SUM(a.limit - INTERVAL 2 DAY <= now() AND a.limit>= now()) AS entre 
                FROM assigns a JOIN g_cs g ON a.id_gc = g.id AND a.id_treat = g.id_assign WHERE 
                g.resolve = 'INSTANCE' AND a.id_treat = ".$user->id))[0];
            $informations = [
                'nombre' => $row->nombre,
                'name' => $user->name,
                'dela' => $row->dela,
                'entre' => $row->entre,
                'requests' => $user->gc,
                'url' => url('/gc/my')
            ];
            $user->notify(new AlertGC($informations));
        }
        //On notifie les KAM aussi
        $kams = Role::Where('name','kam-gc')->first()->load('same')->same
            ->load('kam.gc.client','kam.gc.complaint')->filter(function ($user){
                //On enlève les utilisateurs ayant un profil de KAM et qui n'en sont pas un
                if(!isset($user->kam[0])) return false;
                else {
                    $row = \DB::select(\DB::raw("SELECT count(*) as nombre FROM g_cs WHERE resolve = 'TERMINE' AND id_kam = " . $user->kam[0]->id))[0];
                    return $row->nombre != 0;
                }
        });
        foreach ($kams as $user){
            $row =  \DB::select(\DB::raw("SELECT count(*) as nombre FROM g_cs WHERE resolve = 'TERMINE' AND id_kam = ".$user->kam[0]->id))[0];
            $informations = [
                'nombre' => $row->nombre,
                'name' => $user->name,
                'requests' => $user->kam[0]->gc,
                'url' => url('/gc/list-request')
            ];
            $user->notify(new AlertGC($informations,'kam'));
        }
    }

    //Génération des tâches
    private function task(){
        //On charge uniquement les tâches qui doivent encore être générées
        $tasks = Task::Where('current_deadline','<=',\DB::raw('now()'))->Where('visibility',true)->get()
            ->load('frequence','alert','group.users.role.role');
        //On parcourt toutes les tâches
        foreach ($tasks as $task){
            //Si la tâche était une seule fois, alors la frequence n'existe pas et on passe à la tâche suivante.
            if($task->frequence === null) continue;
            //On parcourt tous les utilisateurs du groupe associée à la tâche
            //On créé la date associée à la tâche
            $date = SequenceDate::create([
                'id_frequence'=>$task->id_frequence,
                'id_task'=>$task->id,
                'date_in'=>$task->current_deadline,
                'date_out'=> ToDoListController::addDate($task->id_frequence,$task->current_deadline)
            ]);
            //On identifie l'alerte
            //Si l'alerte n'existe pas.
            foreach ($task->group->users->load('reject') as $user){
                //On vérifie si l'utilisateur a l'habilitation des tâches
                if(RenseignementController::contient($user->role,['task'])){
                    if($task->alert == null) $alert = null;
                    else{
                        if($task->alert->number < 0) $date_alert = date('Y-m-d H:i',strtotime($date->date_in.$task->delai.' days'));
                        else $date_alert = $date->date_in;
                        $alert = date('Y-m-d',strtotime($date_alert.$task->alert->number.' days'))
                            .date(' H:i',strtotime($task->alert->hour));
                    }
                    //On parcourt le nombre de fois qu'on doit créer la tâche
                    for ($i=0;$i<$task->count;$i++){
                        //On crée le nombre d'élément associée à la tâche
                        Element::create([
                            'id_task' => $task->id,
                            'id_user' => $user->id,
                            'id_date' => $date->id,
                            'date_alert' => $alert,
                            'rank'=>$i+1,
                            'date' =>$date->date_in,
                            'deadline' => date('Y-m-d H:i',strtotime($date->date_in.$task->delai.' days'))
                        ]);
                    }
                    //On met à jour la date limite
                    $task->update(['current_deadline' => $date->date_out]);
                    $bool = true;
                    foreach ($user->reject as $reject){
                        if($reject->type == 'task'){
                            if($reject->id_task == $task->id){
                                $bool = false;
                                break;
                            }
                        }
                    }
                    if(!$bool) continue;
                    //On construit les informations pour la notification par mail
                    $informations = [
                        'task' => $task,
                        'name' => $user->name,
                        'url' => url('/todolist/list')
                    ];
                    //On envoie le mail
                    $user->notify(new CreateTask($informations));
                }
            }
            //On alerte par mail les personnes qui ne sont pas encore alerté et qui le doivent
            $alerts = Element::Where('date_alert','<=',\DB::raw('now()'))->Where('resolve',false)
                ->Where('cannot',false)->Where('alert',false)->get()->load('task','user.reject')
                ->filter(function($element){
                    return $element->task->visibility;
                })
                ->filter(function ($element){
                    foreach ($element->user->reject as $reject){
                        if($reject->type == 'task'){
                            if($reject->id_task == $element->id_task) return false;
                        }elseif($reject->type == 'element'){
                            if($reject->id_task == $element->id) return false;
                        }
                    }
                    return $element->task!=null?$element->task->visibility:false;
                });
            foreach ($alerts as $alert){
                //On construit les informations pour la notification par mail
                $informations = [
                    'task' => $alert->task,
                    'name' => $alert->user->name,
                    'url' => url('/todolist/list')
                ];
                //On envoie le mail
                $alert->user->notify(new AlertTask($informations));
                $alert->update(['alert' => true]);
            }
        }
    }

    //La partie pour construire le mail de résumé de la tâche
    private function summary(){
        //Les escalades
        $elements = Element::Where('deadline','<=',\DB::raw('now()'))->get()->load('user.reject','task.supervision','task.escalade')
                    ->filter(function($element){
                        return $element->task->visibility;
                    })
                    ->filter(function ($element){
                        foreach ($element->user->reject as $reject){
                            if($reject->type == 'task'){
                                if($reject->refus && $reject->id_task == $element->id_task) return false;
                            }elseif($reject->type == 'element'){
                                if($reject->refus && $reject->id_task == $element->id) return false;
                            }
                        }
                        return $element->task != null?$element->task->visibility:false;
                    });
        $sup_direct = $elements->filter(function ($element){ return intval($element->reste)>0 && !$element->escalade
            && $element->date_resolve == null; });
        $boss = $elements->filter(function ($element){return $element->reste == 2 && $element->date_resolve == null;});
        foreach ($sup_direct as $supervisor){
            if($supervisor->task->supervision != null){
                $this->task = $supervisor;
                $this->escalade($supervisor->task->supervision->id,'timeout');
            }
            $supervisor->update(['escalade'=>true]);
        };
        foreach ($boss as $directeur) if($directeur->task->escalade != null){
            $this->task = $directeur;
            $this->escalade($directeur->task->escalade->id,'timeout');
        }
        //On envoie les résumés
        //On recupère tous les utilisateurs qui ont pour module task
        $users = Role::Where('name','task')->first()->load('same')->same->load('reject');
        foreach ($users as $user){
            if(!$user->create) continue;
            $head = \DB::select(\DB::raw("SELECT SUM(nombre) AS nombre, SUM(oday) AS oday, SUM(hors) AS hors 
                            FROM (SELECT COUNT(d.id) nombre, SUM(if(CURDATE()=DATE(d.deadline),1,0)) oday,
                            SUM(if(CURDATE()>DATE(d.deadline),1,0)) hors FROM detail_tasks d JOIN tasks t ON d.id_task = t.id 
                            WHERE resolve = false AND cannot = false AND d.date <= now() AND t.visibility = true 
                              AND d.id NOT IN
                              (SELECT id_task 
                                 FROM visibility_tasks v 
                                 WHERE v.refus AND v.type = 'element' AND v.id_user = d.id_user
                                    UNION ALL
                                 SELECT e.id 
                                 FROM detail_tasks e JOIN visibility_tasks v ON e.id_task = v.id_task 
                                 WHERE v.refus AND v.id_user = d.id_user AND v.type='task') AND d.`type` = 'create' AND d.id_user = {$user->id}
                            UNION
                            SELECT COUNT(d.id) nombre, SUM(if(CURDATE()=DATE(d.deadline),1,0)) oday,
                            SUM(if(CURDATE()>DATE(d.deadline),1,0)) hors FROM detail_tasks d JOIN import_tasks t ON d.id_task = t.id 
                            WHERE resolve = false AND cannot = false AND d.date <= now() AND t.visibility = TRUE 
                              AND d.`type` = 'import' AND d.id_user = {$user->id}) t "))[0];
            if($head->nombre != 0){
                $rejects = $user->reject;
                if($head->oday == null) $head->oday = 0;
                if($head->hors == null) $head->hors = 0;
                $all = Element::Where('id_user',$user->id)->Where('resolve',false)->Where('cannot',false)
                            ->orderBy('deadline','ASC')->get()->load('task.processus')
                            ->filter(function($element){
                                return $element->task->visibility;
                            })
                            ->filter(function ($element) use ($rejects){
                                foreach ($rejects as $reject){
                                    if($reject->type == 'task'){
                                        if($reject->id_task == $element->id_task) return false;
                                    }elseif($reject->type == 'element'){
                                        if($reject->id_task == $element->id) return false;
                                    }
                                }
                                return $element->task->visibility;
                            });
                $odays = Element::Where(\DB::raw('DATEDIFF(deadline,NOW())'),0)->Where('id_user',$user->id)->Where('resolve',false)
                            ->Where('cannot',false)->orderBy('deadline','ASC')->get()->load('task.processus')
                            ->filter(function($element){
                                return $element->task->visibility;
                            })
                            ->filter(function ($element) use ($rejects){
                                foreach ($rejects as $reject){
                                    if($reject->type == 'task'){
                                        if($reject->id_task == $element->id_task) return false;
                                    }elseif($reject->type == 'element'){
                                        if($reject->id_task == $element->id) return false;
                                    }
                                }
                        return $element->task->visibility;
                    });
                $passes = Element::Where(\DB::raw('DATEDIFF(deadline,NOW())'),'<',0)->Where('id_user',$user->id)->Where('resolve',false)
                            ->Where('cannot',false)->orderBy('deadline','ASC')->get()->load('task.processus')
                            ->filter(function($element){
                                return $element->task->visibility;
                            })
                            ->filter(function ($element) use ($rejects){
                                foreach ($rejects as $reject){
                                    if($reject->type == 'task'){
                                        if($reject->id_task == $element->id_task) return false;
                                    }elseif($reject->type == 'element'){
                                        if($reject->id_task == $element->id) return false;
                                    }
                                }
                                return $element->task->visibility;
                            });
                //On construit les informations pour la notification par mail
                $informations = [
                    'name'=>$user->name,
                    'nombre'=>$head->nombre,
                    'oday'=>$head->oday,
                    'hors'=>$head->hors,
                    'all'=>$all,
                    'odays'=>$odays,
                    'passes'=>$passes,
                    'url' => url('/todolist/list')
                ];
                //On envoie le mail
                $user->notify(new SummaryTask($informations));
            }
        }
    }

    //On escalade pour envoyer à assignateur un mail deux jours après le dépassement de la deadline
    private function outofdelay(){
        //On ressort tous les requêtes assignées dont l'assignateur est différent du traiteur et dont la deadline est passée de 2 jours exactement.
        $two = GC::Where('id_assign','<>',0)->Where('resolve','INSTANCE')->get()->load('assign','escalade')->filter(function ($gc){
            if($gc->assign[0]->id_assign !== $gc->assign[0]->id_treat && $gc->assign[0]->remind == 2){
                if($gc->escalade->count() == 0) return true;
                else{
                    foreach ($gc->escalade as $escalade){
                        if($escalade->type == 'daily') return false;
                    }
                    return true;
                }
            }else return false;
        });
        //On ressort tous les requêtes assignées dont l'assignateur est différent du traiteur et dont la deadline est passée plus d'une semaine exactement.
        $week = GC::Where('id_assign','<>',0)->Where('resolve','INSTANCE')->get()->load('assign','escalade')->filter(function ($gc){
            if($gc->assign[0]->id_assign !== $gc->assign[0]->id_treat && $gc->assign[0]->remind >= 7 && $gc->assign[0]->remind < 30){
                if($gc->escalade->count() == 0) return true;
                else{
                    foreach ($gc->escalade as $escalade){
                        if($escalade->type == 'weekly') return false;
                    }
                    return true;
                }
            }else return false;
        });
        //On ressort tous les requêtes assignées dont l'assignateur est différent du traiteur et dont la deadline est passée plus d'un mois exactement.
        $month = GC::Where('id_assign','<>',0)->Where('resolve','INSTANCE')->get()->load('assign','escalade')->filter(function ($gc){
            if($gc->assign[0]->id_assign !== $gc->assign[0]->id_treat && $gc->assign[0]->remind >= 30 && $gc->assign[0]->remind < 365){
                if($gc->escalade->count() == 0) return true;
                else{
                    foreach ($gc->escalade as $escalade){
                        if($escalade->type == 'monthly') return false;
                    }
                    return true;
                }
            }else return false;
        });
        //On ressort tous les requêtes assignées dont l'assignateur est différent du traiteur et dont la deadline est passée plus d'un an exactement.
        $year = GC::Where('id_assign','<>',0)->Where('resolve','INSTANCE')->get()->load('assign','escalade')->filter(function ($gc){
            if($gc->assign[0]->id_assign !== $gc->assign[0]->id_treat && $gc->assign[0]->remind >= 365){
                if($gc->escalade->count() == 0) return true;
                else{
                    foreach ($gc->escalade as $escalade){
                        if($escalade->type == 'yearly') return false;
                    }
                    return true;
                }
            }else return false;
        });
        //On boucle sur toutes les requêtes pour envoyer le mails à l'assignateur pour signaler le statut de la requête assignée
        //On boucle sur les requêtes avec les délais passés de 2 jours
        $gcs = $two;
        $type = 'daily';
        $this->sendEscaladeGC($gcs,$type);
        //On boucle sur les requêtes avec les délais passés de plus d'une semaine
        $gcs = $week;
        $type = 'weekly';
        $this->sendEscaladeGC($gcs,$type);
        //On boucle sur les requêtes avec les délais passés de plus d'un mois
        $gcs = $month;
        $type = 'monthly';
        $this->sendEscaladeGC($gcs,$type);
        //On boucle sur les requêtes avec les délais passés de plus d'un an
        $gcs = $year;
        $type = 'yearly';
        $this->sendEscaladeGC($gcs,$type);
    }

    //La fonction annexe qui permet de faire les envoies d'escalade pour les grands comptes
    private function sendEscaladeGC($gcs,$type){
        foreach ($gcs as $gc){
            //On charge le manager et le suppliant
            $gc->load('complaint','client','kam.responsable','assign.assigner.role','assign.treater');
            if($gc->client == null) continue;
            if($gc->assign[0]->assigner == null) continue;
            if($gc->assign[0]->treater == null) continue;
            if(!RenseignementController::contient($gc->assign[0]->assigner->role,['gc'])) continue;
            $copie = [];
            //On ajoute tous les comptes qui ont une visibilité sur les clients de ce KAM
            foreach ($gc->kam->responsable as $responsable) $copie = array_merge($copie,[$responsable->email]);
            //Les personnes en copies
            $copies = array_merge([$gc->assign[0]->treater->email],$copie);
            //On construit les informations pour la notification par mail
            $informations = [
                'gc'=>$gc,
                'url' => url('/gc/list')
            ];
            //On envoie le mail
            $gc->assign[0]->assigner->notify(new EscaladeGC($informations,$copies,$type));
            \Modules\GC\Entities\EscaladeGC::create(['id_gc'=>$gc->id,'id_user'=>$gc->assign[0]->id_assign,'id_copie'=>$gc->assign[0]->id_treat,'type'=>$type]);
        }
    }

    //La fonction qui permet de faire escalader le mail
    private function escalade($id_supervision,$type=null){
        $user = User::find($id_supervision)->load('role.role');
        //On vérifie si l'utilisateur est dans le module
        if(!RenseignementController::contient($user->role,['task'])) return;
        //On vérifie si la tâche n'est pas supprimée
        if(!$this->task->task->visibility) return;
        //On construit les informations pour la notification par mail
        $informations = [
            'element'=>$this->task,
            'task'=>$this->task->task,
            'name' => $user->name,
            'ressource' => $this->task->user->name,
            'url' => url('/todolist/list')
        ];
        //On envoie le mail
        $user->notify(new EscaladeTask($informations,$this->task->user->email,$type));
    }

    //La fonction qui permet de prévenir par mail lors d'un refus de tâche ou d'une sourdine
    private function refus($id_refus){
        //On recupère l'utilisateur qui refuse/mets en sourdine la tâche
        $refus = Visibility::find($id_refus);
        if($refus->type=='element'){
            $refus->load('user','task.task.supervision','task.task.processus');
            $element = $refus->task;
            $task = $refus->task->task;
            $serie = false;
            if($refus->refus){
                $raison = "refusé la tâche ";
            }else{
                $raison = "mis en sourdine la tâche ";
            }
        }else{
            $refus->load('user','task.supervision','task.processus');
            $element = null;
            $task = $refus->task;
            $serie = true;
            if($refus->refus){
                $raison = "refusé toute la série de la tâche ";
            }else{
                $raison = "mis en sourdine toute la série de la tâche ";
            }
        }
        //On verifie s'il a de superviseur, sinon on annule
        if($task->supervision == null) return;
        //On construit les informations pour la notification par mail
        $informations = [
            'raison'=>$raison,
            'serie'=>$serie,
            'element'=>$element,
            'task'=>$task,
            'name' => $task->supervision->name,
            'ressource' => $refus->user->name,
            'url' => url('/todolist/list')
        ];
        //On envoie le mail
        $task->supervision->notify(new Refus($informations,Auth::user()->email));
    }

    //La fonction qui permet de ressortir tous les appels d'offre qui sont en retard de 2 jours minimum et de les relancer aux acheteurs
    private function lateSupply(){
        //On retourne tous les acheteurs qui ont des appels d'offres assignés
        $buyers = BuyerSupply::all()->load('supplies.direction','responsable');
        foreach ($buyers as $buyer){
            $supplies = $buyer->supplies->filter(function ($supply){
                //On retourne tous les appels d'offre éligible
                return !$supply->reply && !$supply->resolve && $supply->retard >= 2;
            });
            //S'il n'existe personne, passons au suivant
            if(count($supplies) === 0) continue;
            //Quand il en existe, chargeons les responsables
            foreach ($buyer->responsable as $user){
                if($user->matricule == \config('app.admin')) continue;
                //On construit les informations pour la notification par mail
                $informations = [
                    'name'=>$user->name,
                    'nombre'=>count($supplies),
                    'supplies'=>$supplies,
                    'buyer'=>$buyer,
                    'link' => url('/supply/list')
                ];
                //On envoie le mail
                $user->notify(new Late($informations));
            }
        }
    }

    //La fonction qui permet de ressortir tous les appels d'offre qui sont bloqués et relancer les directions
    private function replySupply(){
        //On retourne toutes les directions qui ont des appels d'offres bloquées
        $directions = DirectionSupply::all()->load('supplies.direction','responsable');
        foreach ($directions as $direction){
            $supplies = $direction->supplies->filter(function ($supply){
                //On retourne tous les appels d'offre éligibles
                return $supply->reply && !$supply->resolve;
            });
            //S'il n'existe personne, passons au suivant
            if(count($supplies) === 0) continue;
            //Quand il en existe, chargeons les responsables
            foreach ($direction->responsable as $user){
                if($user->matricule == \config('app.admin')) continue;
                //On construit les informations pour la notification par mail
                $informations = [
                    'name'=>$user->name,
                    'nombre'=>count($supplies),
                    'supplies'=>$supplies,
                    'direction'=>$direction,
                    'link' => url('/supply/list')
                ];
                //On envoie le mail
                $user->notify(new Reply($informations));
            }
        }

    }

    //La fonction qui permet de relancer toutes les semaines la liste des requêtes non assignées pour assignations
    private function unassignGC(){
        //On recupère tous les utilisateurs qui ont le profil
        $users = Role::Where('name','admin-gc')->first()->load('same.role')->same->filter(function ($user){
            return !RenseignementController::contient($user->role,['admin']);
        });
        foreach ($users as $user){
            $gcs = $this->filterGCByRole($user)->Where('id_assign',0)
                ->Where('resolve','INSTANCE')->orderBy('created_at','DESC')->get()
                ->load('region','dex','agence','user','complaint','kam','client');
            if(count($gcs) == 0) continue;
            if($user->matricule == \config('app.admin')) continue;
            $copie = [];
            //On ajoute tous les comptes qui ont une visibilité sur les clients de ce KAM
            foreach ($gcs as $gc)foreach ($gc->kam->responsable as $responsable) $copie = array_merge($copie,[$responsable->email]);
            //On construit les informations pour la notification par mail
            $informations = [
                'name'=>$user->name,
                'zone'=>$user->town,
                'nombre'=>count($gcs),
                'gcs'=>$gcs,
                'url' => url('/gc/list')
            ];
            //On envoie le mail
            $user->notify(new \Modules\GC\Notifications\Relaunch($informations,$copie));
        }
    }

    //La fonction qui permet de faire les relances aux leaders et aux managers pour les relances
    private function relaunchSupply(){
        $roles = Role::WhereIn('name',['leader-supply','dispach-supply'])->get()->load('same');
        $users = [];
        //On concatene tous les utilisateurs, dispacher ou leader
        foreach ($roles as $role) $users = array_merge($users,$role->same->all());
        //On sort tous les éligibles
        $supplies = Supply::Where('visibility',true)->Where('resolve',false)->Where('reply',false)->Where('id_buyer',0)
            ->get()->load('direction');
        if(count($supplies) == 0) return;
        //On parcours tous les utilisateurs
        foreach ($users as $user){
            if($user->matricule == \config('app.admin')) continue;
            //On construit les informations pour la notification par mail
            $informations = [
                'name'=>$user->name,
                'nombre'=>count($supplies),
                'supplies'=>$supplies,
                'link' => url('/supply/list')
            ];
            //On envoie le mail
            $user->notify(new \Modules\Supply\Notifications\Relaunch($informations));

        }
    }

    //On envoie aux responsables les mails des caisses non assignées
    public static function cashierDispatch(){
        //On recupère tous les utilisateurs qui ont le profil
        $users = User::all()->load('role.role')
            ->filter(function ($user){
                return RenseignementController::contient($user->role,['agence-dispatch'])
                    && !RenseignementController::contient($user->role,['admin'])
                    && !RenseignementController::contient($user->role,['read-dispatch']);
            });
        //On etudie pour chaque utilisateur
        foreach ($users as $user){
            $item = (new DispatchingController())->granularity($user);
            if(empty($item->caisses) || $item->caisses[0]->type !== "STRONG BOX ONLY")continue;

//            //On construit les informations pour la notification par mail
            $informations = [
                'user' => $user,
                'link' => url('/dispatching/cashier')
            ];
//            //On envoie le mail
            $user->notify(new Relaunch($informations));

        }

    }

    //On retourne les requêtes des grands comptes qui sont éligibles à ces personnes
    private function filterGCByRole($user){
        if(RenseignementController::contient($user->role,['admin','nation-gc']))return GC::With('User');
        else{
            if(RenseignementController::contient($user->role,['region-gc']))
                foreach (Region::all()->all() as $region){
                    if($region->name == $user->town){
                        return GC::With('User')->whereHas('Region',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['dex-gc']))
                foreach (Dex::all()->all() as $dex){
                    if($dex->name == $user->town){
                        return GC::With('User')->whereHas('Dex',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            if(RenseignementController::contient($user->role,['agence-gc']))
                foreach (Agence::all()->all() as $agence){
                    if($agence->name == $user->town){
                        return GC::With('User')->whereHas('Agence',function ($query) use ($user){
                            $query->Where('name',$user->town);
                        });
                    }
                }
            return GC::find(0);
        }
    }

}
