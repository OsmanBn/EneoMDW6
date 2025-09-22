@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Dispatch-caisse
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            <div class="col-sm-11"></div>
            <div id="update">
                <excel link="{{route('excel-caisse-dispatch',['type'=>'caisse'])}}" name="{{'Caisses - '.$user->town}}"></excel>
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Région</th>
                    <th>DEC</th>
                    <th>Agence</th>
                    <th>Nom</th>
                    <th>Code caisse</th>
                    <th>Statut</th>
                    <th>Date dernière ouverture</th>
                    <th>Type de Caisse</th>
                    <th>Compte Ouverture CMS</th>
                    <th>Date création</th>
                </tr>
                </thead>
                <tbody>
                @foreach($caisses as $caisse)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($caisse->region != null){{$caisse->region->name}}@endif</td>
                        <td>@if($caisse->dex != null){{$caisse->dex->name}}@endif</td>
                        <td>@if($caisse->agence != null){{$caisse->agence->name}}@endif</td>
                        <td>{{$caisse->name}}</td>
                        <td>{{$caisse->cod_caja}}</td>
                        <td style="color: red"><b>{{$caisse->state}}</b></td>
                        <td>{{date('d-m-Y H:m',strtotime($caisse->opening_at))}}</td>
                        <td style="color: orange">@if($caisse->type == 'ON-LINE ONLY') CMS @else SMART-CASH @endif</td>
                        <td>{{$caisse->matricule_usr}}</td>
                        <td>{{date('d-m-Y',strtotime($caisse->created_at))}}</td>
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
    Toutes les caisses de la zone {{$user->town}}
@endsection