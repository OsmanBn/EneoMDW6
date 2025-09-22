@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
<?php $extension = array(".png", ".jpg", ".jpeg"); ?>
@section('title')
    Auth-Training
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @can('associate-authorization')
                <div class="col-sm-3">
                    <div class="m-b-30">
                        <a href="{{route('add-session-auth')}}" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Ajouter un thème
                        </a>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="m-b-30">
                        <a href="{{route('associate-auth')}}" class="btn btn-warning waves-effect waves-light">
                            <i class="fa fa-link"></i>
                            Associer les électriciens
                        </a>
                    </div>
                </div>
{{--                <div class="col-sm-3">--}}
{{--                    <div class="m-b-30">--}}
{{--                        <a href="{{route('add-training-auth')}}" class="btn btn-inverse waves-effect waves-light">--}}
{{--                            <i class="fa fa-user-plus"></i>--}}
{{--                            Habilitation aux sous-traitants--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="col-sm-5"></div>
            @else
                <div class="col-sm-11"></div>
            @endif
            <div id="update">
                <excel link="{{route('session-excel-auth')}}" name="Thèmes de formation"></excel>
            </div>
        </div>
        <div class="editable-responsive table-responsive" >
            <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                   id="datatable-responsive" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Région</th>
                    <th>Réf</th>
                    <th>Nom_du_thème</th>
                    @can('associate-authorization')<th>Action</th>@endcan
                    <th>Date de formation</th>
                    <th>Habilitation maximum</th>
                    <th>Validité</th>
                    <th>Début de validité</th>
                    <th>Organe de formation</th>
                    <th>Nombre de participants</th>
                    <th>Formateur</th>
                    <th>Population</th>
                    <th>Objectif de formation</th>
                    <th>Centre de formation</th>
                    <th>Barème de note</th>
                    <th>Heure de formation</th>
                    <th>Durée de la formation (Jr)</th>
                    <th>Thème de formation parent</th>
                    <th>Schéma de formation</th>
                    <th>Fin de validité</th>
                    <th>Créé le</th>
                    <th>Créé par</th>
                    <th>Modifié le</th>
                    <th>Modifié par</th>
                    <th>Commentaire</th>
                    <th>Support</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sessions as $session )
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td style="">{{$session->region->name}}</td>
                        <td style="">{{$session->code}}</td>
                        <td style="">{{$session->name}}</td>
                        @can('associate-authorization')<td class="action">
                            @if($session->active)
                            <a href="{{route('add-associate-auth',['id'=>$session->id])}}" style="color: black" class="on-default edit-row hover-text">
                                <i class="fa fa-link"></i><span class="tooltip-text" id="bottom">Associer</span>
                            </a>@else &nbsp;&nbsp;&nbsp; @endif &nbsp;
                            <a href="{{route('edit-session-auth',['id'=>$session->id])}}" style="color: orange" class="on-default edit-row hover-text">
                                <i class="fa fa-pencil"></i><span class="tooltip-text" id="bottom">Editer</span>
                            </a>
                            <a class="on-default remove-row hover-text" style="color: red"
                               onclick="remove('{{route('delete-session-auth',['id'=>$session->id])}}','{{str_replace('\'',' ',$session->code)}} - {{str_replace('\'',' ',$session->name)}}')"
                               href="#">
                                <i class="fa fa-trash-o"></i><span class="tooltip-text" id="bottom">Supprimer</span>
                            </a>
                        </td>@endcan
                        <td>{{date('d-m-Y',strtotime($session->date))}}</td>
                        <td>{{($session->habilitation->name)}}</td>
                        <td>@if($session->active)<b style="color:green">OUI</b>@else<b style="color:red">NON</b>@endif</td>
                        <td>{{date('d-m-Y',strtotime($session->start_at))}}</td>
                        <td>{{$session->place}}</td>
                        <td>{{($session->electricians->count())}}</td>
                        <td>{{$session->trainer}}</td>
                        <td>{{$session->training->type->name}}</td>
                        <td>{{($session->purpose->name)}}</td>
                        <td>@if($session->center !== null){{$session->center->name}}@endif</td>
                        <td>{{$session->mark}}</td>
                        <td>{{$session->hour}}</td>
                        <td>{{$session->duration}}</td>
                        <td>@if($session->parent !== null){{$session->parent->name}} &nbsp;-&nbsp;({{$session->parent->code}})@endif</td>
                        <td>{{$session->training->name}}</td>
                        <td><b style="color: red">{{date('d-m-Y',strtotime($session->end_at))}}</b></td>
                        <td>{{date('d-m-Y',strtotime($session->created_at))}}</td>
                        <td>{{($session->creer->name)}}</td>
                        <td>{{date('d-m-Y',strtotime($session->updated_at))}}</td>
                        <td>{{($session->modify->name)}}</td>
                        <td>{{($session->comment)}}</td>
                        <td>
                            @foreach($session->media as $media)
                                <label for="download">({{$media->name}}</label> &nbsp;
                                @if(in_array(strtolower($media->type),$extension))
                                    <a href="{{$media->url}}" target="_blank" class="hover-text">
                                        <span class="fa fa-eye"></span>
                                        <span class="tooltip-text" id="bottom">Visualiser</span>
                                    </a> &nbsp;
                                @endif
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
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
@endsection
@section('page-title')
    Toutes les thèmes de formations existantes de la zone {{$user->town}}
@endsection