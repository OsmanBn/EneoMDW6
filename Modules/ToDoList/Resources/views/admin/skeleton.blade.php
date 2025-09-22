@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Task-All
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            <div class="col-sm-4">
                <div class="m-b-30">
                    <a href="{{route('create-task')}}" class="btn btn-primary waves-effect waves-light">
                        <i class="fa fa-plus"></i>
                        Créer une tâche
                    </a>
                </div>
            </div>
            <div class="col-sm-8"></div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Nom</th>
                    <th>Date création</th>
                    <th>Date limite actuelle</th>
                    <th>Nombre</th>
                    <th>Module</th>
                    @can('reuse-task')
                    <th>Action</th>
                    @endcan
                    <th>Domaine</th>
                    <th>Fréquence (jours)</th>
                    <th>Groupe</th>
                    <th>N+1</th>
                    <th>Directeur</th>
                    <th>Alerte</th>
                    <th>Commentaire</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tasks as $task)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>{{$task->name}}</td>
                        <td>{{date('d-m-Y',strtotime($task->created_at))}}</td>
                        <td>{{date('d-m-Y',strtotime($task->current_deadline))}}</td>
                        <td>{{$task->count}}</td>
                        <td>@if($task->processus != null){{$task->processus->domaine->name}}@endif</td>
                        <td class="action">
                            <a href="{{route('edit-skeleton',['$id'=>$task->id])}}" style="color: orange" class="on-default edit-row">
                                <i class="fa fa-pencil"></i>
                            </a>&nbsp;&nbsp;&nbsp;&nbsp;
                            <a href ="#" onclick="remove('{{route('delete-skeleton',['id'=>$task->id])}}','{{$task->name}}')"
                               style="color: red" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                        </td>
                        <td>@if($task->processus != null){{$task->processus->name}}@endif</td>
                        @can('reuse-task')
                        <td>
                            @if($task->frequence != null){{$task->frequence->name}} (
                                @if(floor($task->frequence->number_day) != 0)
                                    {{floor($task->frequence->number_day)}} J
                                @endif
                                @if(floor(abs(100*$task->frequence->number_day - 100*floor($task->frequence->number_day))) != 0)
                                    {{floor(abs(100*$task->frequence->number_day - 100*floor($task->frequence->number_day)))}} H
                                @endif)
                            @endif
                        </td>
                        @endcan
                        <td>@if($task->group != null){{$task->group->name}}@endif</td>
                        <td>@if($task->supervision != null){{$task->supervision->name}}@endif</td>
                        <td>@if($task->escalade != null){{$task->escalade->name}}@endif</td>
                        <td>@if($task->alert != null){{$task->alert->name}}@endif</td>
                        <td>{{$task->comment}}</td>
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
    Toutes les templates de tâches de {{$user->name}}
@endsection