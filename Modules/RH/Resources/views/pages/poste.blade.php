@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Poste-All
@endsection

@section('content')
    <div class="p-20">
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="120%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Service</th>
                    <th>Fonction</th>
                    <th>Assigner</th>
                    <th>Besoin</th>
                    <th>Critique</th>
                    <th>Statut</th>
                    <th>Grade</th>
                    <th>Lieu</th>
                    <th>Catégorie</th>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Ast</th>
                    {{--<th>Action</th>--}}
                </tr>
                </thead>
                <tbody>
                @foreach($besoins as $besoin)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>{{$besoin->feuille->name}}</td>
                        <td>{{$besoin->fonction}}</td>
                        <td style="text-align: center">
                            @if($besoin->id_ressource == 0)
                                @can('assign-besoin')
                                    @if($besoin->id_demande ==4)
                                        <a href="{{route('assign-besoin',['id'=>$besoin->id])}}" style="color: blueviolet;" class="on-default edit-row">
                                            <i class="fa fa-arrow-circle-o-left"></i>
                                        </a>
                                    @elseif($besoin->id_demande ==3)
                                        <a href="{{route('recrutement-besoin',['id'=>$besoin->id])}}" style="color:forestgreen"
                                           class="on-default edit-row">
                                            <b>Recruter</b>
                                        </a>
                                    @else
                                        <i class="fa fa-times-circle" style="color: red"></i>
                                    @endif
                                @elsecan('reject-besoin')
                                    @if($besoin->id_demande ==1)
                                        <a href="{{route('reject-besoin',['id'=>$besoin->id])}}" style="color: orange;" class="on-default edit-row">
                                            <i class="fa fa-times" style="color: orangered"></i>
                                        </a>
                                        @can('approve-besoin')
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <a href="{{route('approve-besoin',['id'=>$besoin->id])}}" style="color: green;" class="on-default edit-row">
                                                <i class="fa fa-check-square" style="color: green"></i>
                                            </a>
                                        @endcan
                                    @endif
                                @else
                                    <i class="fa fa-times-circle" style="color: red"></i>
                                @endcan
                            @else
                                <span style="color: green; text-align: center;">Déjà</span>
                            @endif
                        </td>
                        <td style="text-align: center">
                            @if($besoin->id_ressource ==0)
                                @if($besoin->id_critique ==0)
                                    @can('create-besoin')
                                        <a href="{{route('create-besoin',['id'=>$besoin->id])}}" style="color: blueviolet;" class="on-default edit-row">
                                            Créer
                                        </a>
                                    @else
                                        <i class="fa fa-times-circle" style="color: red"></i>
                                    @endcan
                                @else
                                    <i class="fa fa-refresh fa-spin" style="color: blue"></i>
                                @endif
                            @else
                                <i class="fa fa-check-circle" style="color: green;"></i>
                            @endif
                            &nbsp;&nbsp;&nbsp;
                            @can('delete-poste')
                                <a href ="#" onclick="remove('{{route('delete-poste',['id'=>$besoin->id])}}','{{$besoin->fonction}}')"
                                       style="color: red" class="on-default remove-row"><i class="fa fa-trash-o"></i>
                                </a>
                            @endcan
                        </td>
                        @if($besoin->id_critique ==0)
                            <td></td>
                        @elseif($besoin->critique->level >9)
                            <td style="color: red;">{{$besoin->critique->name}}</td>
                        @elseif($besoin->critique->level >6)
                            <td style="color: orange;">{{$besoin->critique->name}}</td>
                        @elseif($besoin->critique->level >3)
                            <td style="color: #985f0d;">{{$besoin->critique->name}}</td>
                        @else
                            <td style="color: blue;">{{$besoin->critique->name}}</td>
                        @endif
                        <td style="color: #2ab27b">
                            <b>
                                @if($besoin->id_demande == 0)
                                    @if($besoin->id_ressource !=0)
                                        <span>Résolu</span>
                                    @else
                                        <span style="color: darkgrey">Inoccupé</span>
                                    @endif
                                @else
                                    @if($besoin->demande->id == 1)<span style="color: orangered">{{$besoin->demande->name}}</span>@endif
                                    @if($besoin->demande->id == 2)<span style="color: red">{{$besoin->demande->name}}</span>@endif
                                    @if($besoin->demande->id == 3)<span style="color: forestgreen">{{$besoin->demande->name}}</span>@endif
                                    @if($besoin->demande->id == 4)<span style="color: darkgreen">{{$besoin->demande->name}}</span>@endif

                                @endif
                            </b>
                        </td>
                        <td>{{$besoin->grade->name}}</td>
                        <td>{{$besoin->lieu}}</td>
                        <td>{{$besoin->categorie->name}}</td>
                        @if($besoin->id_ressource == 0)
                            <td></td>
                            <td></td>
                            <td></td>
                        @else
                            <td>{{$besoin->ressource->matricule}}</td>
                            <td>{{$besoin->ressource->name}}</td>
                            <td>{{$besoin->ast->name}}</td>
                        @endif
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
        function remove(link,name){
            if(confirm('Voulez-vous supprimer le besoin lié à la fonction '+name+' ?')){
                window.location.href=link;
            }
        }
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
@endsection
@section('page-title')
    Tous les postes
@endsection