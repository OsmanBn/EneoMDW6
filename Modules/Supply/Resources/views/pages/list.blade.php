@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Supply-list
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @can('create-supply')
                <div class="col-sm-3" style="margin-right: -5%;">
                    <div class="m-b-30">
                        <a href="{{route('create-supply')}}" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Ajouter un Appel d'Offre
                        </a>
                    </div>
                </div>
            @endcan
            @can('assign-supply')
                @if($assign != 0)
                <div class="col-sm-3" style="margin-right: -5%;">
                    <div class="m-b-30">
                        <a href="{{route('assign-supply')}}" class="btn btn-outline-primary btn-warning waves-effect waves-light">
                            <i class="fa fa-group"></i>
                            Assigner aux acheteurs
                        </a>
                    </div>
                </div>
                @endif
            @endcan
            @can('relaunch-supply')
                @if($relaunch != 0)
                <div class="col-sm-3">
                    <div class="m-b-30">
                        <a href="{{route('relaunch-supply')}}" class="btn btn-danger waves-effect waves-light">
                            <i class="fa fa-send"></i>
                            Relancer les acheteurs
                        </a>
                    </div>
                </div>
                @endif
            @endcan
            <div id="update" style="float: right; margin-right: -7%">
                @if(count($supplies) != 0)<excel link="{{route('excel-supply',['type'=>'list'])}}" name="{{'Appels d\'Offre - '.$user->name}}"></excel>@endif
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Direction</th>
                    <th>Zone</th>
                    <th>Nom</th>
                    <th>Code AO</th>
                    <th>Date</th>
                    <th>Retard (Jrs)</th>
                    <th>Action</th>
                    <th>Statut</th>
                    <th>Prochain Milestone</th>
                    <th>Investissement</th>
                    <th>Chef projet</th>
                    <th>Acheteur</th>
                    <th>Description</th>
                    <th>Date d'analyse</th>
                    <th>Date prévue d'analyse</th>
                    <th>Date reception par l'acheteur</th>
                    <th>Date prévue reception par l'acheteur</th>
                    <th>Date de cadrage</th>
                    <th>Date prévue de cadrage</th>
                    <th>Date de montage de dossier</th>
                    <th>Date prévue de montage de dossier</th>
                    <th>Date de visage</th>
                    <th>Date prévue de visage</th>
                    <th>Date de validation</th>
                    <th>Date prévue de validation</th>
                    <th>Date de approbation</th>
                    <th>Date prévue de approbation</th>
                    <th>Date de lancement</th>
                    <th>Date prévue de lancement</th>
                    <th>Date de reception des offres</th>
                    <th>Date prévue de reception des offres</th>
                    <th>Date d'attribution</th>
                    <th>Date prévue d'attribution</th>
                    <th>Date de clôture</th>
                    <th>Date prévue de clôture</th>
                    <th>Agent déclarateur</th>
                    <th>Commentaire</th>
                    <th>Supports documents</th>
                </tr>
                </thead>
                <tbody>
                @foreach($supplies as $supply)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($supply->direction != null){{$supply->direction->name}}@endif</td>
                        <td>{{$supply->zone}}</td>
                        <td>{{$supply->name}}</td>
                        <td>{{$supply->code}}</td>
                        <td>@if($supply->begin_date != null){{date('d-m-Y',strtotime($supply->begin_date))}}@endif</td>
                        @if($supply->retard > 0)<td style="color: red; font-weight: bold">{{$supply->retard}}</td>
                        @elseif($supply->retard < 0)<td style="color: green; font-weight: bold">{{$supply->retard}}</td>
                        @else<td style="color: orange; font-weight: bold">{{$supply->retard}}</td>@endif
                        <td class="action" style="text-align: center">
                            @can('modify-supply')
                                <a href="{{route('modify-supply',['$id'=>$supply->id])}}" style="color: orange" class="on-default edit-row">
                                    <i class="fa fa-pencil"></i>&nbsp;&nbsp;
                                </a>
                            @endcan
                            @can('complete-supply')
                                @hasanyrole('buyer-supply|controller-supply|admin')
                                <a href="{{route('complete-supply',['$id'=>$supply->id])}}" style="color: green" class="on-default edit-row">
                                    <i class="fa fa-mail-forward"></i>&nbsp;&nbsp;
                                </a>
                                @endhasanyrole
                            @endcan
                            @can('remove-supply')
                                @if($supply->buyer != null)
                                <a class="on-default edit-row" style="color: blueviolet" id="{{'edit'.$loop->index}}"
                                       href="#" onclick="unassign('{{$supply->id}}','{{$loop->index}}')">
                                    <i class="fa fa-arrow-circle-up"></i>&nbsp;&nbsp;
                                </a>
                                @endif
                            @endcan
                        </td>
                        <td style="font-weight: bold; color: orange;">{{$supply->statut->name}}</td>
                        <td style="font-weight: bold; color: red">@if($supply[$supply->next] != null){{date('d-m-Y',strtotime($supply[$supply->next]))}}@endif</td>
                        <td>{{$supply->invest}}</td>
                        <td>{{$supply->chief}}</td>
                        <td>@if($supply->buyer != null) <b style="color: orange">{{$supply->buyer->name}}</b>@endif</td>
                        <td>{{$supply->description}}</td>
                        <td>@if($supply->analyze_date != null)
                                @if(intval((new \DateTime($supply->analyze_date))->diff(new \DateTime($supply->analyze_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                @else <b style="color: red">@endif
                                {{date('d-m-Y',strtotime($supply->analyze_date))}}</b>@endif
                        </td>
                        <td>@if($supply->analyze_prev_date != null){{date('d-m-Y',strtotime($supply->analyze_prev_date))}}@endif</td>
                        <td>@if($supply->buyer_date != null)
                                @if(intval((new \DateTime($supply->buyer_date))->diff(new \DateTime($supply->buyer_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->buyer_date))}}</b>@endif
                        </td>
                        <td>@if($supply->buyer_prev_date != null){{date('d-m-Y',strtotime($supply->buyer_prev_date))}}@endif</td>
                        <td>@if($supply->cadrage_date != null)
                                @if(intval((new \DateTime($supply->cadrage_date))->diff(new \DateTime($supply->cadrage_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->cadrage_date))}}</b>@endif
                        </td>
                        <td>@if($supply->cadrage_prev_date != null){{date('d-m-Y',strtotime($supply->cadrage_prev_date))}}@endif</td>
                        <td>@if($supply->mount_date != null)
                                @if(intval((new \DateTime($supply->mount_date))->diff(new \DateTime($supply->mount_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->mount_date))}}</b>@endif
                        </td>
                        <td>@if($supply->mount_prev_date != null){{date('d-m-Y',strtotime($supply->mount_prev_date))}}@endif</td>
                        <td>@if($supply->sign_date != null)
                                @if(intval((new \DateTime($supply->sign_date))->diff(new \DateTime($supply->sign_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->sign_date))}}</b>@endif
                        </td>
                        <td>@if($supply->sign_prev_date != null){{date('d-m-Y',strtotime($supply->sign_prev_date))}}@endif</td>
                        <td>@if($supply->valid_date != null)
                                @if(intval((new \DateTime($supply->valid_date))->diff(new \DateTime($supply->valid_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->valid_date))}}</b>@endif
                        </td>
                        <td>@if($supply->valid_prev_date != null){{date('d-m-Y',strtotime($supply->valid_prev_date))}}@endif</td>
                        <td>@if($supply->approve_date != null)
                                @if(intval((new \DateTime($supply->approve_date))->diff(new \DateTime($supply->approve_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->approve_date))}}</b>@endif
                        </td>
                        <td>@if($supply->approve_prev_date != null){{date('d-m-Y',strtotime($supply->approve_prev_date))}}@endif</td>
                        <td>@if($supply->launch_date != null)
                                @if(intval((new \DateTime($supply->launch_date))->diff(new \DateTime($supply->launch_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->launch_date))}}</b>@endif
                        </td>
                        <td>@if($supply->launch_prev_date != null){{date('d-m-Y',strtotime($supply->launch_prev_date))}}@endif</td>
                        <td>@if($supply->receive_date != null)
                                @if(intval((new \DateTime($supply->receive_date))->diff(new \DateTime($supply->receive_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->receive_date))}}</b>@endif
                        </td>
                        <td>@if($supply->receive_prev_date != null){{date('d-m-Y',strtotime($supply->receive_prev_date))}}@endif</td>
                        <td>@if($supply->assign_date != null)
                                @if(intval((new \DateTime($supply->assign_date))->diff(new \DateTime($supply->assign_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->assign_date))}}</b>@endif
                        </td>
                        <td>@if($supply->assign_prev_date != null){{date('d-m-Y',strtotime($supply->assign_prev_date))}}@endif</td>
                        <td>@if($supply->end_date != null)
                                @if(intval((new \DateTime($supply->end_date))->diff(new \DateTime($supply->end_prev_date))->format('%r%a'))>=0)<b style="color: green">
                                    @else <b style="color: red">@endif
                                        {{date('d-m-Y',strtotime($supply->end_date))}}</b>@endif
                        </td>
                        <td>@if($supply->end_prev_date != null){{date('d-m-Y',strtotime($supply->end_prev_date))}}@endif</td>
                        <td>{{$supply->user->name}}</td>
                        <td>{{$supply->comment}}</td>
                        <td>
                            @foreach($supply->media as $media)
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
        function unassign(id,number) {
            $.ajax({
                url: 'unassign',
                dataType: 'text',
                type: 'GET',
                data: {'id':id},
                success: function(data, textStatus, jQxhr){
                    document.getElementById('edit'+number).style.display = "none";
                    document.getElementById('save'+number).style.display = "inline";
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
    @role('admin')
        Tous les appels d'offre en cours de la zone {{$user->town}}
    @else
        @role('initiator-supply')
            Tous les appels d'offre en cours de la zone {{$user->town}}
        @else
            @role('buyer-supply')
                Tous les appels d'offre en cours de l'acheteur {{$user->name}}
            @else
                Tous les appels d'offre en cours de la zone {{$user->town}}
            @endrole
        @endrole
    @endrole
@endsection