@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Dispatch-Cashier
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @role('agence-dispatch')
            @hasanyrole('chief-dispatch|schedule-dispatch|admin-dispatch')
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <a href="{{route('create-cashier-dispatch')}}" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Faire une assignation
                        </a>
                    </div>
                </div>
                <div class="col-sm-7"></div>
            @else
                <div class="col-sm-11"></div>
            @endhasanyrole
            @else
                <div class="col-sm-11"></div>
            @endrole
            <div id="update">
                <excel link="{{route('excel-dispatch',['type'=>'cashier'])}}" name="{{'Assignation Caissière - '.$user->town.'('.now()->addHour(1).')'}}"></excel>
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Region</th>
                    <th>DEC</th>
                    <th>Agence</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Caisse</th>
                    <th>Assigné à</th>
                    @can('delete-dispatch')
                    <th>Action</th>
                    @endcan
                    <th>Fonction</th>
                    <th>Assigné par</th>
                    <th>Assigné le</th>
                    <th>Dernière assignation CMS</th>
                    <th>Observation</th>
                    <th>Commentaire</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cashiers as $cashier)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($cashier->region != null){{$cashier->region->name}}@endif</td>
                        <td>@if($cashier->dex != null){{$cashier->dex->name}}@endif</td>
                        <td>@if($cashier->agence != null){{$cashier->agence->name}}@endif</td>
                        <td style="color: orange"><b>{{date('d-m-Y',strtotime($cashier->date))}}</b></td>
                        <td><b><span style="color: red">{{date('H:m',strtotime($cashier->time))}}</span></b></td>
                        <td>{{$cashier->dispatch->caisse->name}}</td>
                        <td>{{$cashier->dispatch->cashier->name}}</td>
                        @can('delete-dispatch')
                        <td class="action" style="text-align: center">
                            @if($cashier->remind == 0)
                            <a class="on-default remove-row" style="color: red"
                               onclick="remove('{{route('delete-dispatch',['id'=>$cashier->id])}}',
                                       '{{$cashier->dispatch->caisse->name}}'+' - '+'{{$cashier->user->name}}'+' du '
                                       +'{{date('d-m-Y',strtotime($cashier->date))}}')"
                               href="#">
                                <i class="fa fa-trash-o"></i>&nbsp;&nbsp;</a>
                            @endif
                        </td>
                        @endcan
                        <td>{{$cashier->dispatch->cashier->function->name}}</td>
                        <td>@if($cashier->user != null){{$cashier->user->name}}@endif</td>
                        <td>{{date('d-m-Y H:m',strtotime($cashier->created_at->addHour(1)))}}</td>
                        <td><span style="color: blue; font-weight: bold">{{date('d-m-Y H:m',strtotime($cashier->dispatch->caisse->opening_at))}}</span></td>
                        <td>{{$cashier->name}}</td>
                        <td>{{$cashier->comment}}</td>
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
    Toutes les assignations de la semaine de caissières de la zone {{$user->town}}
@endsection