@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Cut-unassign
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            <div class="col-sm-11"></div>
            <div id="update">
                {{--<excel link="{{route('excel-gc')}}" name="Grands Comptes"></excel>--}}
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="110%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Region</th>
                    <th>Dex</th>
                    <th>Agence</th>
                    <th>Date création</th>
                    <th>Catégorie</th>
                    <th>Type</th>
                    <th>Contrat</th>
                    <th>Equipe</th>
                    <th>Entreprise</th>
                    <th>N° OS</th>
                    <th>Client CMS</th>
                    <th>Compteur CMS</th>
                    <th>GPS CMS</th>
                    <th>Commentaire</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cuts as $cut)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($cut->region != null){{$cut->region->name}}@endif</td>
                        <td>@if($cut->dex != null){{$cut->dex->name}}@endif</td>
                        <td>@if($cut->agence != null){{$cut->agence->name}}@endif</td>
                        <td>{{date('d-m-Y',strtotime($cut->cut->date))}}</td>
                        @if($cut->cut->category == 'COUPURE')
                            <td style="color:#00aff0; font-weight: bold">{{$cut->cut->category}}</td>
                        @else
                            <td style="color:olive; font-weight: bold">{{$cut->cut->category}}</td>
                        @endif
                        <td>{{$cut->cut->type_os}}</td>
                        <td>{{$cut->cut->nis_rad}}</td>
                        <td>{{$cut->team->name}}</td>
                        <td>{{$cut->team->company->name}}</td>
                        <td>{{$cut->cut->num_os}}</td>
                        <td>{{$cut->cut->name}}</td>
                        <td>{{$cut->cut->compteur}}</td>
                        <td>{{$cut->cut->gps}}</td>
                        <td>{{$cut->cut->comment}}</td>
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
    Les coupures/rémises en cours de la zone de {{$user->town}}
@endsection