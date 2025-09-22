<?php

namespace App\Jobs;

use App\Http\Controllers\MailController;
use App\Module;
use App\Role;
use App\RoleUser;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Auth;
use Modules\Authorization\Entities\Electrician;
use Modules\Authorization\Entities\Top200;
use Modules\Freak\Entities\ExtraUser;
use Modules\GC\Entities\GC;
use Modules\GC\Entities\Relaunch;
use Modules\GC\Entities\RelaunchCopieGC;
use Modules\GC\Entities\RelaunchGC;
use Modules\Renseignements\Http\Controllers\RenseignementController;
use Modules\Supply\Entities\BuyerSupply;
use Modules\Supply\Entities\RelaunchSupply;
use Modules\Supply\Entities\Supply;

class Urgent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $facts;
    private $type;
    private $id_user;
    private $count;
    private $limit;
    private $copie;
    private $comment;
    /**
     * Create a new job instance.
     *
     * @return void
     */


    public function __construct($facts,$type='create',$id_user=null, $count = 0, $limit = null, $copie = [], $comment = null)
    {
        $this->facts = $facts;
        $this->type = $type;
        $this->id_user = $id_user;
        $this->count = $count;
        $this->limit = $limit;
        $this->copie = $copie;
        $this->comment = $comment;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if($this->type === 'create') $this->create();
        if($this->type === 'update') $this->update();
        if($this->type === 'notify') $this->notify();
        if($this->type === 'assign') $this->assign();
        if($this->type === 'relaunch') $this->relaunch();
        if($this->type === 'assign-supply') $this->assignSupply();
        if($this->type === 'create-supply') $this->createSupply();
        if($this->type === 'reply-supply') $this->replySupply();
        if($this->type === 'mail-reply-supply') $this->mailReplySupply();
        if($this->type === 'relaunch-supply') $this->relaunchSupply();
        if($this->type === 'top-auth') $this->topAuth();
    }

    private function create(){
        $this->facts->load('region','dex','agence','complaint','kam','client');
        $elements = RoleUser::select('id_user')->Where(function ($query){
            $query->Where('id_role',Role::Where('name','manager-gc')->first()->id)
            ->orWhere('id_role',Role::Where('name','admin-gc')->first()->id);
        })->Where('id_user','<>',User::Where('matricule','admin')->first()->id)->get();
        if($elements == null) return;
        $users = User::where('id',$elements[0]->id_user);
        foreach ($elements as $item){
            $users->orWhere('id',$item->id_user);
        }
        foreach ($users->get()->load('role') as $user) {
            $informations = [
                'name' => $user->name,
                'email' => $user->email,
                'town'=>$user->town,
                'client'=>$this->facts->client->name,
                'service_no'=>$this->facts->complaint->service_no,
                'kam'=>$this->facts->kam->name,
                'type'=>$this->facts->complaint->complaint_type,
                'link' => url('/'),
            ];
            if(RenseignementController::contient($user->role,['dex-gc']))
                if($this->facts->id_dex != 0 && $this->facts->dex->name === $user->town)
                    new MailController($informations,'newrequest', Auth::user()->email);
                else if(RenseignementController::contient($user->role,['agence-gc']))
                    if($this->facts->id_agence != 0 && $this->facts->agence->name === $user->town)
                        new MailController($informations,'newrequest',Auth::user()->email);
        }
    }

    private function update(){
        $this->facts->load('region','dex','agence','complaint','kam','client');
        $users = ExtraUser::Where('param',$this->facts->kam->name)->Where('id_module',Module::Where('name','gc')->first()->id)
            ->get()->load('user');
        $me = Auth::user();
        foreach ($users as $user){
            $informations = [
                'email' => $user->user->email,
                'client'=>$this->facts->client->name,
                'service_no'=>$this->facts->complaint->service_no,
                'kam'=>$this->facts->kam->name,
                'type'=>$this->facts->complaint->complaint_type,
                'link' => url('/'),
            ];
            new MailController($informations,'updaterequest', $me->email);
        }
    }

    private function notify(){
        $me = Auth::user();
        if(RenseignementController::contient($me->load('role')->role,['kam-gc'])) return;
        $this->facts->load('region','dex','agence','complaint','kam','client');
        $users = ExtraUser::Where('param',$this->facts->kam->name)->Where('id_module',Module::Where('name','gc')->first()->id)
            ->get()->load('user');
        foreach ($users as $user){
            $informations = [
                'email' => $user->user->email,
                'treat' =>$me->name,
                'client'=>$this->facts->client->name,
                'service_no'=>$this->facts->complaint->service_no,
                'kam'=>$this->facts->kam->name,
                'type'=>$this->facts->complaint->complaint_type,
                'comment'=>$this->facts->comment,
                'link' => url('/'),
            ];
            new MailController($informations,'notifyrequest', $me->email);
        }
    }

    private function assign(){
        $user = User::find($this->id_user);
        $assigner = Auth::user();
        $informations = [
            'email' => $user->email,
            'name'=>$user->name,
            'count'=>$this->count,
            'assigner'=>$assigner->name,
            'limit'=>$this->limit,
            'link' => url('/'),
        ];
        new MailController($informations,'assignrequest',$assigner->email);
    }

    private function assignSupply(){
        $users = BuyerSupply::find($this->id_user)->load('responsable')->responsable;
        $assigner = Auth::user();
        foreach ($users as $user){
            $informations = [
                'email' => $user->email,
                'name'=>$user->name,
                'count'=>$this->count,
                'assigner'=>$assigner->name,
                'link' => url('/'),
            ];
            new MailController($informations,'assign-supply',$assigner->email);
        }
    }

    private function createSupply(){
        $roles = Role::WhereIn('name',['dispach-supply','leader-supply'])->get()->load('same');
        $copie = Auth::user();
        foreach ($roles as $role){
            foreach ($role->same as $user){
                if($user->matricule == \config('app.admin')) continue;
                $informations = [
                    'name' => $user->name,
                    'email' => $user->email,
                    'copie' =>$copie,
                    'supply'=> $this->facts,
                    'link' => url('/'),
                ];
                new MailController($informations,'create-supply',$copie->email);
            }
        }
    }

    private function replySupply(){
        $users = $this->facts->direction->responsable;
        $copie = Auth::user();
        foreach ($users as $user){
            $informations = [
                'email' => $user->email,
                'name'=>$user->name,
                'supply'=>$this->facts,
                'comment'=>$this->comment,
                'copie'=>$copie->name,
                'link' => url('/'),
            ];
            new MailController($informations,'reply-supply',$copie->email);
        }
    }

    private function mailReplySupply(){
        $buyer = $this->facts->buyer;
        if($buyer == null )return;
        $users = $buyer->load('responsable')->responsable;
        $copie = Auth::user();
        foreach ($users as $user){
            $informations = [
                'email' => $user->email,
                'name'=>$user->name,
                'supply'=>$this->facts,
                'comment'=>$this->comment,
                'copie'=>$copie->name,
                'link' => url('/'),
            ];
            new MailController($informations,'mail-reply-supply',$copie->email);
        }

    }

    private function relaunchSupply(){
        $all_supplies = Supply::WhereIn('id',$this->facts)->get()->load('buyer','region','dex','direction','statut','user');
        //On vérifie si c'est une diffusion générale qu'on fait ou pas
        if ($this->id_user == 0) {
            //On ressort tous les utilisateurs qui ont l'habilitation
            $elements = RoleUser::select('id_user')->Where(function ($query){
                $query->Where('id_role',Role::Where('name','buyer-supply')->first()->id)
                    ->orWhere('id_role',Role::Where('name','leader-supply')->first()->id);
            })->WhereNotIn('id_user', [Auth::id(),User::Where('matricule', 'admin')->first()->id])->get();
            //On retourne si on ne trouve personne
            if ($elements == null) return;
            $users = User::whereIn('id',$elements->toArray())->get();
        } else {
            //au cas d'une relance ciblée, on ressort uniquement le concerné à travers les responsables de l'acheteur concerné
            $users = BuyerSupply::Where('id', $this->id_user)->first()->load('responsable')->responsable;
        }
        $relauncher = Auth::user();
        $copie = $relauncher->email;
        $comment = $this->comment;
        foreach ($users->load('buyer') as $user) {
            //Si la diffusion est générale
            if($this->id_user == 0) $supplies = $all_supplies->filter(function ($supply) use ($user){
                foreach ($user->buyer as $buyer) if($buyer->id == $supply->id_buyer) return true;
                return false;
            });
            else $supplies = $all_supplies;
            //On archive les données
            foreach ($this->facts as $id_supply)
                foreach ($user->buyer as $buyer){
                    if($this->id_user == 0){
                        if($buyer->id == Supply::find($id_supply)->id_buyer)RelaunchSupply::create(['id_supply'=>$id_supply,'id_relaunch'=>Auth::id(),
                            'id_buyer'=>$buyer->id,'id_user'=>$user->id,'comment'=>$this->comment]);
                    }
                    else if($buyer->id == $this->id_user) RelaunchSupply::create(['id_supply'=>$id_supply,'id_relaunch'=>Auth::id(),
                        'id_buyer'=>$buyer->id,'id_user'=>$user->id,'comment'=>$this->comment]);
                }
            //On forme les informations du mail à envoyer
            $informations = [
                'email' => $user->email,
                'name'=>$user->name,
                'supplies'=>$supplies,
                'relaunch'=>$relauncher->name,
                'count'=>count($supplies),
                'comment'=>$comment,
                'link' => url('/'),
            ];
            new MailController($informations,'relaunch-supply',$copie);
        }
    }

    private function relaunch()
    {
        $all_gcs = GC::WhereIn('id', $this->facts)->get()->load('complaint', 'client');
        //On vérifie si c'est une diffusion générale qu'on fait ou pas
        if ($this->id_user == 0) {
            //On ressort tous les utilisateurs qui ont l'habilitation
            $elements = RoleUser::select('id_user')->Where(function ($query){
                $query->Where('id_role',Role::Where('name','manager-gc')->first()->id)
                    ->orWhere('id_role',Role::Where('name','admin-gc')->first()->id);
            })->Where('id_role', '<>', Role::Where('name', 'admin')->first()->id)->get();
            //On retourne si on ne trouve personne
            if ($elements == null) return;
            $users = User::where('id', $elements[0]->id_user);
            foreach ($elements as $item) $users->orWhere('id', $item->id_user);
        } else {
            //au cas d'une relance ciblée, on ressort uniquement le concerné
            $users = User::Where('id', $this->id_user);
        }
        $relauncher = Auth::user();
        $copies = array_merge([$relauncher->email],$this->copie);
        $comment = $this->comment;
        foreach ($users->get()->load('role') as $user) {
            if($this->id_user == 0) $gcs = $all_gcs->filter(function ($gc) use ($user){
                if(RenseignementController::contient($user->role,['region-gc']))
                    return $this->facts->id_dex == 0 && $this->facts->region->name === $user->town;
                if(RenseignementController::contient($user->role,['dex-gc']))
                    return $this->facts->id_dex != 0 && $this->facts->dex->name === $user->town;
                if(RenseignementController::contient($user->role,['agence-gc']))
                    return $this->facts->id_agence != 0 && $this->facts->agence->name === $user->town;
                return false;
            });
            else $gcs = $all_gcs;
            //On archive les données
            $relaunch = Relaunch::create(['id_relaunch'=>Auth::id(),'id_user'=>$user->id,'comment'=>$this->comment]);
            foreach ($this->facts as $gc) RelaunchGC::create(['id_gc'=>$gc,'id_relaunch'=>$relaunch->id]);
            $en_copies = User::select('id')->WhereIn('email',$this->copie)->get();
            foreach ($en_copies as $en_copy) RelaunchCopieGC::create(['id_copie'=>$en_copy->id,'id_relaunch'=>$relaunch->id]);
            //On forme les informations du mail à envoyer
            $informations = [
                'email' => $user->email,
                'name'=>$user->name,
                'zone'=>$user->town,
                'gcs'=>$gcs,
                'kam'=>$relauncher->name,
                'count'=>count($gcs),
                'comment'=>$comment,
                'link' => url('/'),
            ];
            new MailController($informations,'relaunchrequest',$copies);
        }
    }

    private function topAuth(){
        $sanction = $this->facts->load('result','media');
        $electrician = Electrician::find($this->id_user)->load('current.habilitation');
        $emails = [];
        foreach (Top200::distinct('email')->get()->all() as $top)$emails[] = $top->email;
        $informations = [
            'email' => $emails,
            'sanction'=>$sanction,
            'electrician'=>$electrician,
            'link' => url('/'),
        ];
        new MailController($informations,'top-auth',$electrician->email, $sanction->media);

    }
}
