<?php

namespace Modules\RH\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\RH\Entities\Ast;
use Modules\RH\Entities\Besoin;
use Modules\RH\Entities\Categorie;
use Modules\RH\Entities\Critique;
use Modules\RH\Entities\Feuille;
use Modules\RH\Entities\Grade;
use Modules\RH\Entities\Ressource;
use Illuminate\Support\Facades\Auth;

class RHController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        set_time_limit(60);
        ini_set('memory_limit', '64M');
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function data()
    {
        $item = new \stdClass();
        $item->grades = Grade::orderBy('name', 'ASC')->get();
        $item->feuilles = $this->unrollFeuille(Feuille::Where('id_parent', 0)->orderBy('name', 'ASC')->get());
        $item->alls = $this->unrollFeuille(Feuille::all());
        $item->ressources = Ressource::orderBy('name', 'ASC')->get()->load('grade');
        $item->critiques = Critique::orderBy('level', 'DESC')->get();
        $item->asts = Ast::orderBy('name', 'ASC')->get();
        $item->categories = Categorie::all();

        return compact('item');
    }

    private function unrollFeuille($feuilles)
    {
        if (empty($feuilles)) return [];
        foreach ($feuilles as $feuille) $this->unrollFeuille($feuille->load('children', 'region')->children);
        return $feuilles;
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Show the specified resource.
     * @return Response
     */
    public function list()
    {
        $besoins = $this->getList()->Where('besoin', true)->Where('id_demande','!=',2)
            ->load('grade', 'critique', 'categorie', 'feuille', 'demande');
        return view('rh::pages.list', compact('besoins'));
    }

    public function rejecterBesoin()
    {
        $besoins = Besoin::Where('id_demande',2)->get()
            ->load('grade', 'categorie', 'feuille', 'demande','modification');
        return view('rh::pages.reject', compact('besoins'));
    }

    private function getList(){
        $user = Auth::user();
        foreach($user->load('role')->role as $role){
            if($role->role->name == "nation-rh"){
                $besoin = Besoin::Where('id_demande',3)->orWhere('id_demande',4)->orderBy('id_critique','DESC')->get();
            }elseif($role->role->name == "region-rh") $besoin = Besoin::Where('id_demande',1)->orderBy('id_critique','DESC')->get();
            elseif($role->role->name == "user-rh") $besoin = Besoin::Where('id_demande',0)->orderBy('id_critique','DESC')->get();
            else $besoin = Besoin:: orderBy('id_critique','DESC')->get();

        }
        return  $besoin;
    }

    public function resolve()
    {
        $besoins = Besoin::Where('id_ressource', '!=', 0)
            ->get()->load('grade', 'critique', 'categorie', 'feuille', 'ast');
        return view('rh::pages.resolve', compact('besoins'));
    }

    public function recrutement($id){
        Besoin::find($id)->update(['id_demande'=>4,'id_update'=>Auth::id()]);
        return back()->with('success','Besoin en cours de recrutement');
    }
    public function approveBesoin($id){
        Besoin::find($id)->update(['id_demande'=>3,'id_update'=>Auth::id()]);
        return back()->with('success','Approbation réussie');
    }
    public function rejectBesoin($id){
        Besoin::find($id)->update(['id_demande'=>2,'besoin'=>false,'id_critique'=>0,'id_update'=>Auth::id()]);
        return back()->with('none','Désapprobation réussie');
    }

    public function poste()
    {
        $besoins = Besoin::orderBy('id_critique','DESC')->get()
            ->load('grade','critique','categorie','feuille','ast','ressource','demande');
        return view('rh::pages.poste',compact('besoins'));
    }

    public function createPoste()
    {
        return view('rh::pages.createPoste');
    }

    public function deletePoste($id){
        Besoin::find($id)->delete();
        return back()->with('success','Suppression du poste avec succès');
    }

    public function create(Request $request)
    {
        $arr = array_merge(['id_user'=>Auth::id()],$request->only('fonction','id_feuille','id_grade','id_categorie','lieu'));
        $besoin = Besoin::create($arr);
        if($request->besoin) $this->besoin($besoin->id,$request);
        if($request->assign) $this->assigner($besoin->id,$request);
        return back();
    }

    private function besoin($id,$request){
        $arr = array_merge(['id_update'=>Auth::id(),'date'=>now(),'id_ast'=>0,'id_ressource'=>0,'id_demande'=>1],
            $request->only('id_critique','besoin'));
        Besoin::find($id)->update($arr);
    }

    private function assigner($id,$request){
        $arr = array_merge(['id_update'=>Auth::id(),'date'=>now(),'besoin'=>false,'id_critique'=>0,'id_demande'=>0],
            $request->only('id_ast','id_ressource'));
        Ressource::find($request->id_ressource)->update(['utilise'=>true]);
        Besoin::find($id)->update($arr);
    }

    public function assign($id)
    {
        $besoin = Besoin::find($id)->load('feuille','grade','categorie','critique');
        $besoin->besoin = false;
        $besoin->assign = true;
        return view('rh::pages.assign',compact('besoin'));
    }

    public function update(Request $request){
        Besoin::find($request->id)->update(array_merge($request->only('fonction','id_feuille','id_grade',
            'id_categorie','lieu'),['id_update'=>Auth::id()]));
        if($request->besoin) $this->besoin($request->id,$request);
        if($request->assign) $this->assigner($request->id,$request);
        return back();
    }

    public function deleteBesoin($id){
        Besoin::find($id)->update(['besoin'=>false]);
        return back()->with('success','Suppression du besoin reussie');
    }

    public function createBesoin($id)
    {
        $besoin = Besoin::find($id)->load('feuille','grade','categorie');
        $besoin->besoin = true;
        $besoin->assign = false;
        return view('rh::pages.assign',compact('besoin'));
    }


    public function listRessource()
    {
        $items = Ressource::all()->load('besoin','grade');
        return view('rh::pages.ressource',compact('items'));
    }

    public function createRessource(Request $request)
    {
        Ressource::create($request->only('id_grade','name','matricule'));
        return back()->with('success','Création effectuée avec succès');
    }

    public function updateRessource(Request $request)
    {
        Ressource::find($request->id)->update($request->only('matricule','name'));
        return back()->with('success','Modification effectuée avec succès');
    }

    public function deleteRessource($id)
    {
        if(empty(Besoin::Where('id_ressource',$id)->get()->all())){
            Ressource::find($id)->delete();
            return back()->with('success','Suppression avec sucess');
        }else return back()->with('error','Cet élément est utilisé');
    }

    public function unassignRessource($id){
        $besoin = Besoin::find($id);
        Ressource::find($besoin->id_ressource)->update(['utilise'=>false]);
        $besoin->update(['id_ressource'=>0,'id_ast'=>0]);
        return back()->with('success','Déassignation réussie');
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit()
    {
        return view('rh::edit');
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy()
    {
    }
}
