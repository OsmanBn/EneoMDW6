@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
<?php $extension = array(".png", ".jpg", ".jpeg"); ?>
@section('title')
    Feeder-list
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @can('create-feeder')
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <a href="{{route('create-feeder')}}" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Ajouter une formation
                        </a>
                    </div>
                </div>
                <div class="col-sm-7"></div>
            @else
                <div class="col-sm-11"></div>
            @endcan
            <div id="update">
                <excel link="{{route('excel-feeder',['type'=>'all'])}}" name="FEEDERS"></excel>
            </div>
        </div>
        <div class="editable-responsive table-responsive" >
            <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                   id="datatable-responsive" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Region</th>
                    <th>Date Formation</th>
                    <th>Nom_Leader_Social</th>
                    @can('edit-feeder')<th>Action</th>@endcan
                    <th>Nom_Feeder_Leader</th>
                    <th>Caract. Leader</th>
                    <th>Titre Officiel</th>
                    <th>Nom village/bloc</th>
                    <th>Statut</th>
                    <th>N° téléphone</th>
                    <th>Départ HTA</th>
                    <th>Dérivation ou tronçon du départ</th>
                    <th>Nombre de sensibilisées</th>
                    <th>Région Administrative</th>
                    <th>Département Administratif</th>
                    <th>Arrondissement Administratif</th>
                    <th>Coordonnées GPS X</th>
                    <th>Coordonnées GPS Y</th>
                    <th>Observation</th>
                    <th>Agent Saisi</th>
                    <th>Support</th>
                </tr>
                </thead>
                <tbody>
                @foreach($feeders as $feeder )
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>@if($feeder->region != null){{$feeder->region->name}}@endif</td>
                        <td style="color:orange;">@if($feeder->date != null){{date('d-m-Y',strtotime($feeder->date))}}@endif</td>
                        <td style="">{{$feeder->chief}}</td>
                        @can('edit-feeder')<td class="action">
                            <a href="{{route('edit-feeder',['id'=>$feeder->id])}}" style="color: orange" class="on-default edit-row">
                                <i class="fa fa-pencil"></i>
                            </a>
                            &nbsp;&nbsp;&nbsp;
                            @can('delete-feeder')<a class="on-default remove-row" style="color: red"
                                                      onclick="remove('{{route('remove-feeder',['id'=>$feeder->id])}}','{{str_replace('\'',' ',$feeder->chief)}} - {{str_replace('\'',' ',$feeder->leader->name)}}')"
                                                      href="#">
                                <i class="fa fa-trash-o"></i>@endcan
                            </a>
                        </td>@endcan
                        <td>{{$feeder->leader->name}}</td>
                        <td>{{($feeder->feature->name)}}</td>
                        <td>{{($feeder->title->name)}}</td>
                        <td>{{($feeder->village)}}</td>
                        <td>{{$feeder->statut->name}}</td>
                        <td>{{$feeder->phone}}</td>
                        <td>{{$feeder->depart}}</td>
                        <td>{{$feeder->trunk}}</td>
                        <td>{{($feeder->number)}}</td>
                        <td>@if($feeder->region_admin != null){{$feeder->region_admin->name}}@endif</td>
                        <td>@if($feeder->departement != null){{$feeder->departement->name}}@endif</td>
                        <td>@if($feeder->arrondissement != null){{$feeder->arrondissement->name}}@endif</td>
                        <td>{{($feeder->x)}}</td>
                        <td>{{($feeder->y)}}</td>
                        <td>{{($feeder->comment)}}</td>
                        <td>@if($feeder->user != null){{($feeder->user->name)}}@endif</td>
                        <td>
                            @foreach($feeder->media as $media)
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
    Toutes les formations de la zone {{$user->town}}
@endsection