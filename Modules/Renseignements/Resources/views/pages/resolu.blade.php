@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Incident-resolve
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @can('update-incident')
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <button id="addStudentToTable" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Ajouter un incident
                        </button>
                    </div>
                </div>
                <div class="col-sm-7"></div>
            @else
                <div class="col-sm-11"></div>
            @endcan
            <div id="update">
                <excel link="{{route('excel-incident',['type'=>'xlsx'])}}" name="DMIR"></excel>
            </div>
        </div>
        <div class="editable-responsive table-responsive" >
            <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                   id="datatable-responsive" cellspacing="0" width="120%">
                <thead>
                <tr>                    
                    <th>Id</th>
                    <th>N° Ref</th>
                    <th>Region</th>
                    <th>Dex</th>
                    <th>Départ</th>
                    <th>Base</th>
                    <th>Date incident</th>
                    <th>Statut</th>
                    @can('update-incident')<th>Action</th>@endcan
                    <th>Durée</th>
                    <th>Heure incident</th>
                    <th>Lieu</th>
                    <th>Cause</th>
                    <th>Reference</th>
                    <th>Localité</th>
                    <th>Type Réseau</th>
                    <th>Moyen</th>
                    <th>Dégâts</th>
                    <th>Région Administrative</th>
                    <th>Département Administratif</th>
                    <th>Arrondissement Administratif</th>
                    <th>Nombre de localités</th>
                    <th>Consommation moyenne (kWh/an)</th>
                    <th>Chef lieu ?</th>
                    <th>Date remise</th>
                    <th>Heure remise</th>
                    <th>Date proba</th>
                    <th>Nombre tranfo.</th>
                    <th>Nombre clients atteints</th>
                    <th>Distance elagage (Km)</th>
                    <th>Constructeur</th>
                    <th>Stakeholder</th>
                    <th>Abandon</th>
                    <th>Insecurité</th>
                    <th>Temps mis</th>
                    <th>Câble et accessoires</th>
                    <th>Traverse Bois</th>
                    <th>Transformateur</th>
                    <th>Isolateur</th>
                    <th>Description de l'incident</th>
                    <th>Support</th>
                </tr>
                </thead>
                <tbody>
                @foreach($incidents as $incident )
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($incident->region != null){{$incident->region->name.'_'.($incident->id<1000?'00'.$incident->id:$incident->id<10000?'0'.$incident->id:$incident->id)}}@endif</td>
                        <td>@if($incident->region != null){{$incident->region->name}}@endif</td>
                        <td>@if($incident->dex != null){{$incident->dex->name}}@endif</td>
                        <td>@if($incident->depart != null){{$incident->depart->name}}@endif</td>
                        <td>@if($incident->base != null){{$incident->base->name}}@endif</td>
                        <td>@if($incident->date_incident != null){{date('d-m-Y',strtotime($incident->date_incident))}}@endif</td>
                        <td style="color: green; font-weight: bold"> RESOLU</td>
                        @can('update-incident')<td class="action">
                            <a href="{{route('update-incident',['$incident'=>$incident->id])}}" style="color: orange" class="on-default edit-row">
                                <i class="fa fa-pencil"></i>
                            </a>
                            &nbsp;&nbsp;&nbsp;
                            @can('delete-incident')<a class="on-default remove-row" style="color: red"
                                                      onclick="remove('{{route('delete-incident',['id'=>$incident->id])}}','{{$incident->lieu}} - {{$incident->cause->name}}')"
                                                      href="#">
                                <i class="fa fa-trash-o"></i>@endcan
                            </a>
                        </td>@endcan
                        <td style="color: red; font-weight: bold"> {{$incident->remind}}</td>
                        <td>{{$incident->heure_incident}}</td>
                        <td>{{($incident->lieu)}}</td>
                        <td>@if($incident->cause != null){{($incident->cause->name)}}@endif</td>
                        <td>{{($incident->ref)}}</td>
                        <td>{{($incident->localite)}}</td>
                        <td>@if($incident->reseau != null) <b style="color: red;">{{($incident->reseau->name)}}</b>@endif</td>
                        <td>{{($incident->moyen)}}</td>
                        <td>@if($incident->degat != null){{($incident->degat->name)}}@endif</td>
                        <td>@if($incident->region_admin != null){{$incident->region_admin->name}}@endif</td>
                        <td>@if($incident->departement != null){{$incident->departement->name}}@endif</td>
                        <td>@if($incident->arrondissement != null){{$incident->arrondissement->name}}@endif</td>
                        <td>{{$incident->qte}}</td>
                        <td>{{$incident->avg}}</td>
                        <td>{{$incident->chief?'OUI':'NON'}}</td>
                        <td>@if($incident->date_remise != null){{date('d-m-Y',strtotime($incident->date_remise))}}@endif</td>
                        <td>{{$incident->heure_remise}}</td>
                        <td>@if($incident->date_probable != null){{date('d-m-Y',strtotime($incident->date_probable))}}@endif</td>
                        <td>{{($incident->nombre)}}</td>
                        <td>{{($incident->client)}}</td>
                        <td>{{($incident->elagage)}}</td>
                        <td>@if($incident->statut != null){{($incident->statut->name)}}@endif</td>
                        <td>@if($incident->stateholder != null){{($incident->stateholder->name)}}@endif</td>
                        <td>{{($incident->abandon?'OUI':'NON')}}</td>
                        <td>{{($incident->securite?'OUI':'NON')}}</td>
                        <td>{{($incident->temps)}}</td>
                        <?php $cable = "";
                        foreach ($incident->cable as $cab){
                            $cable = $cable.$cab->Cable->name.' (x '.$cab->nombre.') ; ';
                        }?>
                        <td>{{$cable}}</td>
                        <?php $poteau = "";
                        foreach ($incident->poteau as $pot){
                            $poteau = $poteau.$pot->Poteau->name.' (x '.$pot->nombre.') ; ';
                        }?>
                        <td>{{$poteau}}</td>
                        <?php $transfo = "";
                        foreach ($incident->transfo as $tran){
                            $transfo = $transfo.$tran->Transfo->name.' (x '.$tran->nombre.') ; ';
                        }?>
                        <td>{{$transfo}}</td>
                        <?php $isolateur = "";
                        foreach ($incident->isolateur as $iso){
                            $isolateur = $isolateur.$iso->Isolateur->name.' (x '.$iso->nombre.') ; ';
                        }?>
                        <td>{{$isolateur}}</td>
                        <td>{{($incident->comment)}}</td>
                        <td>
                            @foreach($incident->media as $media)
                                <label for="download">({{$media->name}}</label> &nbsp;
                                <a href="{{$media->url}}" download="{{$media->name.$media->type}}">
                                    <span class="fa fa-download"></span>
                                </a> );
                            @endforeach
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('js')
    <script src="/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/plugins/datatables/dataTables.bootstrap.js"></script>
    <script src="/plugins/datatables/dataTables.responsive.min.js"></script>
    <script>
        $('#datatable-responsive').DataTable();
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
@endsection
@section('page-title')
    Tous les incidents résolus de la zone {{$user->town}}
@endsection