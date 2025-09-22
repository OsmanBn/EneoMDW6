@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Feeder-Admin
@endsection

@section('content')
    <div class="p-20">
{{--        <div class="row">--}}
{{--            @can('create-feeder')--}}
{{--                <div class="col-sm-4">--}}
{{--                    <div class="m-b-30">--}}
{{--                        <a href="{{route('create-feeder')}}" class="btn btn-primary waves-effect waves-light">--}}
{{--                            <i class="fa fa-plus"></i>--}}
{{--                            Ajouter une formation--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-sm-7"></div>--}}
{{--            @else--}}
{{--                <div class="col-sm-11"></div>--}}
{{--            @endcan--}}
{{--            <div id="update">--}}
{{--                <excel link="{{route('excel-feeder',['type'=>'all'])}}" name="FEEDERS"></excel>--}}
{{--            </div>--}}
{{--        </div>--}}
        <div class="editable-responsive table-responsive" >
            <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                   id="datatable-responsive" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Région</th>
                    <th>Nom</th>
                    <th>matricule</th>
                    <th>Role</th>
                    <th>Lieu_de_travail</th>
                    <th>Objectif</th>
                    <th>Email</th>
                    <th>Nombre_Sensibilisation_faites</th>
                    <th>Zone_recommandée</th>
                </tr>
                </thead>
                <tbody>
                @foreach($leaders as $leader )
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>{{$leader->region}}</td>
                        <td>{{$leader->name}}</td>
                        <td>{{$leader->matricule}}</td>
                        <td>{{$leader->role}}</td>
                        <td>{{$leader->location}}</td>
                        <td>{{$leader->target}}</td>
                        <td>{{$leader->email}}</td>
                        <td>@if($leader->feeder->count()<$leader->target)<b style="color: red">@else<b style="color: green">@endif{{$leader->feeder->count()}}</b></td>
                        <td>{{$leader->zone}}</td>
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
    Tous les Feeders Leaders de la zone {{$user->town}}
@endsection