@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Freak-incomplet
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            <div class="col-sm-11"></div>
            <div id="update">
                <excel link="{{route('excel-freak',['type'=>'incomplet'])}}" name="{{'INCOMPLET PNT - '.$user->town.'('.now()->addHour(1).')'}}"></excel>
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="120%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Region</th>
                    <th>Dex</th>
                    <th>Agence</th>
                    <th>Date</th>
                    <th>Contrat</th>
                    <th>Type compteur</th>
                    <th>Action</th>
                    <th>Statut</th>
                    <th>Compteur</th>
                    <th>Nom utilisateur terrain</th>
                    <th>Equipe</th>
                    <th>Géolocalisation CMS</th>
                    <th>Nom CMS</th>
                    <th>Nombre de fils</th>
                    <th>Puissance CMS</th>
                    <th>Puissance sur terrain</th>
                    <th>Intensité</th>
                    <th>Index</th>
                    <th>Compteur CMS</th>
                    <th>Facture</th>
                    <th>Règlement</th>
                    <th>N° Facture</th>
                    <th>Action à entreprendre</th>
                    <th>Action entreprise</th>
                    <th>Activité</th>
                    <th>En fraude</th>
                    <th>Type de fraude</th>
                    <th>Coordonnée X</th>
                    <th>Coordonnée Y</th>
                    <th>Prémise CMS</th>
                    <th>En anomalie</th>
                    <th>Type d'irréguralité</th>
                    <th>Normalisation</th>
                    <th>Foyer Fraude</th>
                    <th>Agent déclarateur</th>
                    <th>Commentaire</th>
                    <th>Support photo</th>
                </tr>
                </thead>
                <tbody>

                @foreach($freaks as $freak)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($freak->region != null){{$freak->region->name}}@endif</td>
                        <td>@if($freak->dex != null){{$freak->dex->name}}@endif</td>
                        <td>{{$freak->agence}}</td>
                        <td>{{date('d-m-Y',strtotime($freak->date))}}</td>
                        <td>{{$freak->service_no}}</td>
                        <td>@if($freak->type_cms != null){{$freak->type_cms->name}}@endif</td>
                        <td class="action" style="text-align: center">
                            @can('create-freak')
                                <a href="{{route('update-freak',['$id'=>$freak->id])}}" style="color: orange" class="on-default edit-row">
                                    <i class="fa fa-pencil"></i>
                                </a>
                            @endcan
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            @can('edit-freak')
                                <a href="{{route('edit-freak',['$id'=>$freak->id])}}" style="color: blueviolet" class="on-default money-row">
                                    <i class="fa fa-money"></i>
                                </a>
                            @endcan
                        </td>
                        @if($freak->statut->level<4)<td style="color: red"><b>{{$freak->statut->name}}</b></td>
                        @elseif($freak->statut->level<7)<td style="color: orangered"><b>{{$freak->statut->name}}</b></td>
                        @elseif($freak->statut->level<10)<td style="color: #953b39"><b>{{$freak->statut->name}}</b></td>
                        @else<td style="color: green"><b>{{$freak->statut->name}}</b></td>@endif
                        <td>{{$freak->compteur}}</td>
                        <td>{{$freak->name}}</td>
                        <td>@if($freak->equipe != null){{$freak->equipe->name}}@endif</td>
                        <td>{{$freak->gps_cms}}</td>
                        <td>{{$freak->name_cms}}</td>
                        <td>@if($freak->fil != null){{$freak->fil->name}}@endif</td>
                        <td>{{$freak->puissance_cms}}</td>
                        <td>{{$freak->puissance}}</td>
                        <td>{{$freak->intensite}}</td>
                        <td>{{$freak->index}}</td>
                        <td>{{$freak->compteur_cms}}</td>
                        <td><b style="color: red">{{number_format($freak->facture,0,',',' ')}} FCFA</b></td>
                        <td><span style="color: blueviolet">{{number_format($freak->reglement,0,',',' ')}} FCFA</span></td>
                        <td>{{$freak->bill_no}}</td>
                        <td>@if($freak->action != null){{$freak->action->name}}@endif</td>
                        <td>@if($freak->entreprise != null){{$freak->entreprise->name}}@endif</td>
                        <td>@if($freak->activity != null){{$freak->activity->name}}@endif</td>
                        <td>@if($freak->fraude == 0)NON @else OUI @endif</td>
                        <td>@if($freak->types != null){{$freak->types->name}}@endif</td>
                        <td>{{$freak->x}}</td>
                        <td>{{$freak->y}}</td>
                        <td>{{$freak->premise_cms}}</td>
                        <td>@if($freak->anomalie == 0)NON @else OUI @endif</td>
                        <td>@if($freak->norme != null){{$freak->norme->name}}@endif</td>
                        <td>{{$freak->normal}}</td>
                        <td>@if($freak->foyer) OUI @else NON @endif</td>
                        <td>{{$freak->user->name}}</td>
                        <td>{{$freak->comment}}</td>
                        <td>
                            @foreach($freak->media as $media)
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
    Tous les contrôles PNT incomplets de la zone {{$user->town}}
@endsection