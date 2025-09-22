@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Need-reject
@endsection

@section('content')
    <div class="p-20">
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Service</th>
                    <th>Fonction</th>
                    <th>Grade</th>
                    <th>Lieu</th>
                    <th>Catégorie</th>
                    <th>Besoin</th>
                    <th>Responsable</th>
                    <th>Matricule</th>
                </tr>
                </thead>
                <tbody>
                @foreach($besoins as $besoin)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>{{$besoin->feuille->name}}</td>
                        <td>{{$besoin->fonction}}</td>
                        <td>{{$besoin->grade->name}}</td>
                        <td>{{$besoin->lieu}}</td>
                        <td>{{$besoin->categorie->name}}</td>
                        <td style="text-align: center">
                            @can('create-besoin')
                                <a href="{{route('create-besoin',['id'=>$besoin->id])}}" style="color: blueviolet;" class="on-default edit-row">
                                    Créer
                                </a>
                            @else
                                <i class="fa fa-times-circle" style="color: red"></i>
                            @endcan
                        </td>
                        <td>{{$besoin->modification->name}}</td>
                        <td>{{$besoin->modification->matricule}}</td>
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
    Tous les besoins rejectés
@endsection