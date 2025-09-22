@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    @if($type == 'list')Table-list
    @else Table @endif
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            <div class="col-sm-11"></div>
            <div id="update">
                <excel link="{{route('excel-task',['type'=>$type])}}" name="Task"></excel>
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Zone</th>
                    <th>Module</th>
                    <th>Domaine</th>
                    <th>Nom</th>
                    <th>Responsable</th>
                    <th>Statut</th>
                    <th>Retard</th>
                    <th>Date_création</th>
                    <th>Durée</th>
                    <th>Date_limite</th>
                    <th>Date_alerte</th>
                    <th>Superviseur</th>
                    <th>Directeur</th>
                    <th>Créée par</th>
                    <th>Date réalisation</th>
                    <th>Description tâche</th>
                    <th>Commentaire</th>
                    <th>Support document tâche</th>
                    <th>Support document activité</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tasks as $task)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>{{$task->detail->user->town}}</td>
                        <td>{{$task->processus->domaine->name}}</td>
                        <td>{{$task->processus->name}}</td>
                        <td>{{$task->detail->task->name}}</td>
                        <td>{{$task->detail->user->name}}</td>
                        <td><b>@if($task->detail->cannot) <span style = "color: #0a6aa1">IMPOSSIBLE</span>
                                @elseif($task->detail->resolve) <span style = "color: green">RESOLU</span>
                                @else <span style = "color: red">INSTANCE</span>@endif</b></td>
                        <td>{{$task->reste}}</td>
                        <td>{{date('d-m-Y H:m',strtotime($task->detail->date))}}</td>
                        <td>{{$task->detail->task->delai}} j</td>
                        <td>{{date('d-m-Y H:m',strtotime($task->detail->deadline))}}</td>
                        <td>{{date('d-m-Y H:m',strtotime($task->detail->date_alert))}}</td>
                        <td>@if($task->detail->task->supervision != null){{$task->detail->task->supervision->name}}@endif</td>
                        <td>@if($task->detail->task->escalade != null){{$task->detail->task->escalade->name}}@endif</td>
                        <td>{{$task->detail->task->create->name}}</td>
                        <td>@if($task->detail->date_resolve !=null) <b style="color: green">{{date('d-m-Y H:m',strtotime($task->detail->date_resolve))}}</b> @endif</td>
                        <td>{{$task->detail->task->comment}}</td>
                        <td>{{$task->detail->comment}}</td>
                        <td>
                            @foreach($task->detail->media as $media)
                                <label for="download">({{$media->name}}</label> &nbsp;
                                <a href="{{$media->url}}" download="{{$media->name.$media->type}}">
                                    <span class="fa fa-download"></span>
                                </a> );
                            @endforeach
                        </td>
                        <td>
                            @foreach($task->detail->task->media as $media)
                                <label for="download">({{$media->name}}</label> &nbsp;
                                <a href="{{$media->url}}" download="{{$media->name.$media->type}}">
                                    <span class="fa fa-download"></span>
                                </a> );
                            @endforeach
                        </td>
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
        function assign(id,number) {
            $.ajax({
                url: 'my-assign',
                dataType: 'text',
                type: 'GET',
                data: {'id':id},
                success: function(data, textStatus, jQxhr){
                    document.getElementById('edit'+number).style.display = "none";
                    if(JSON.parse(data).result === 'success') document.getElementById('ok'+number).style.display = "inline";
                    else document.getElementById('error'+number).style.display = "inline";

                },
                error: function(jqXhr, textStatus, errorThrown){
                    alert('Désolé, la modification n\'a pas pu s\'effectuer');
                    window.location.reload(true);
                }
            })
        }
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
@endsection
@section('page-title')
    @if($type == 'list') Les tâches en cours de {{$user->name}}@endif
    @if($type == 'history') L'historique des tâches de {{$user->name}}@endif
    @if($type == 'supervisor') L'ensemble de tâches supervisées par {{$user->name}}@endif
    @if($type == 'team') L'ensemble de tâches de l'équipe de {{$user->name}}@endif
@endsection