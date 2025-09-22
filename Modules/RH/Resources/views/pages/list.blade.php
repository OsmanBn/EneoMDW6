@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Need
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
                    <th>Criticité</th>
                    <th>Statut</th>
                    @can('reject-besoin')<th>Décision</th>@endcan
                    <th>Action</th>
                    <th>Grade</th>
                    <th>Lieu</th>
                    <th>Catégorie</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($besoins as $besoin)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$besoin->feuille->name}}</td>
                            <td>{{$besoin->fonction}}</td>
                            @if($besoin->critique->level >9)
                                <td style="color: red;">{{$besoin->critique->name}}</td>
                            @elseif($besoin->critique->level >6)
                                <td style="color: orange;">{{$besoin->critique->name}}</td>
                            @elseif($besoin->critique->level >3)
                                <td style="color: #985f0d;">{{$besoin->critique->name}}</td>
                            @else
                                <td style="color: blue;">{{$besoin->critique->name}}</td>
                            @endif
                            <td>{{$besoin->demande->name}}</td>
                            @can('reject-besoin')
                                <td>
                                    <a href="{{route('reject-besoin',['id'=>$besoin->id])}}" style="color: orange;" class="on-default edit-row">
                                        <i class="fa fa-times" style="color: orangered"></i>
                                    </a>
                                    @can('approve-besoin')
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <a href="{{route('approve-besoin',['id'=>$besoin->id])}}" style="color: green;" class="on-default edit-row">
                                            <i class="fa fa-check-square" style="color: green"></i>
                                        </a>
                                    @endcan
                                </td>
                            @endcan
                            <td>
                                @can('assign-besoin')
                                    @if($besoin->demande->id != 4)
                                        <a href="{{route('recrutement-besoin',['id'=>$besoin->id])}}" style="color:forestgreen"
                                           class="on-default edit-row">
                                            <b>Recruter</b>
                                        </a>
                                    @else
                                        <a href="{{route('assign-besoin',['id'=>$besoin->id])}}" style="color: blueviolet;" class="on-default edit-row">
                                            <i class="fa fa-arrow-circle-o-left"></i>
                                        </a>
                                    @endif
                                @elsecan('delete-besoin')
                                        &nbsp;&nbsp;&nbsp;
                                    @if($besoin->demande->id <=2)
                                        <a href ="#" onclick="remove('{{route('delete-besoin',['id'=>$besoin->id])}}','{{$besoin->fonction}}')"
                                           style="color: red" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                                    @else
                                        <i class="fa fa-times-circle" style="color: red"></i>
                                    @endif
                                @else
                                    <i class="fa fa-times-circle" style="color: red"></i>
                                @endcan
                            </td>
                            <td>{{$besoin->grade->name}}</td>
                            <td>{{$besoin->lieu}}</td>
                            <td>{{$besoin->categorie->name}}</td>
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
    Tous les besoins en cours
@endsection