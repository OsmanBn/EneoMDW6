@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    need-resolve
@endsection

@section('content')
    <div class="p-20">
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="150%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Service</th>
                    <th>Fonction</th>
                    <th>Grade</th>
                    <th>Action</th>
                    <th>Lieu</th>
                    <th>Catégorie</th>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Ast</th>
                </tr>
                </thead>
                <tbody>
                @foreach($besoins as $besoin)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>{{$besoin->feuille->name}}</td>
                        <td>{{$besoin->fonction}}</td>
                        <td>{{$besoin->grade->name}}</td>
                        <td style="text-align: center;">
                            @can('assign-besoin')
                                <a href="{{route('unassign-ressource',['id'=>$besoin->id])}}" style="color: blueviolet;" class="on-default edit-row">
                                    <i class="fa fa-arrow-circle-o-down"></i>
                                </a>
                            @else
                                <i class="fa fa-times-circle" style="color: red"></i>
                            @endcan
                        </td>
                        <td>{{$besoin->lieu}}</td>
                        <td>{{$besoin->categorie->name}}</td>
                        <td>{{$besoin->ressource->matricule}}</td>
                        <td>{{$besoin->ressource->name}}</td>
                        <td>{{$besoin->ast->name}}</td>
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
    Tous les besoins résolus
@endsection