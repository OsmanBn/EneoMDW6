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
                        <a href="{{route('create-team-dispatch')}}" class="btn btn-primary waves-effect waves-light">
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
                    <excel link="{{route('excel-dispatch',['type'=>'team'])}}" name="{{'Assignation Team - '.$user->town.'('.now()->addHour(1).')'}}"></excel>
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
                    <th>Assigné à</th>
                    @can('delete-dispatch')
                        <th>Action</th>
                    @endcan
                    <th>Membres</th>
                    <th>Fonction</th>
                    <th>Assigné le</th>
                    <th>Assigné par</th>
                    <th>Commentaire</th>
                </tr>
                </thead>
                <tbody>
                @foreach($teams as $team)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($team->region != null){{$team->region->name}}@endif</td>
                        <td>@if($team->dex != null){{$team->dex->name}}@endif</td>
                        <td>@if($team->agence != null){{$team->agence->name}}@endif</td>
                        <td style="color: orange"><b>{{date('d-m-Y',strtotime($team->date))}}</b></td>
                        <td><b><span style="color: red">{{date('H:m',strtotime($team->time))}}</span></b></td>
                        <td>{{$team->dispatch->name}}</td>
                        @can('delete-dispatch')
                            <td class="action" style="text-align: center">
                                @if($team->remind == 0)
                                    <a class="on-default remove-row" style="color: red"
                                       onclick="remove('{{route('delete-dispatch',['id'=>$team->id])}}',
                                               '{{$team->dispatch->name}}'+' - '+'{{$team->user->name}}'+' du '
                                               +'{{date('d-m-Y',strtotime($team->date))}}')"
                                       href="#">
                                        <i class="fa fa-trash-o"></i>&nbsp;&nbsp;</a>
                                @endif
                            </td>
                        @endcan
                        <td>{{$team->name}}</td>
                        <td>{{$team->dispatch->function->name}}</td>
                        <td>{{date('d-m-Y H:m',strtotime($team->created_at->addHour(1)))}}</td>
                        <td>@if($team->user != null){{$team->user->name}}@endif</td>
                        <td>{{$team->comment}}</td>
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
    Toutes les assignations de la semaine des équipes de la zone {{$user->town}}
@endsection