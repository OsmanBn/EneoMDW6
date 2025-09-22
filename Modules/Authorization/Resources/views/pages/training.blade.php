@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
<?php $extension = array(".png", ".jpg", ".jpeg"); ?>
@section('title')
    Auth-Training
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @if(Gate::check('nation-authorization') && Gate::check('add-authorization'))
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <a href="{{route('add-training-auth')}}" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Ajouter une formation
                        </a>
                    </div>
                </div>
                <div class="col-sm-7"></div>
            @else
                <div class="col-sm-11"></div>
            @endif
{{--            <div id="update">--}}
{{--                <excel link="{{route('excel-feeder',['type'=>'all'])}}" name="Training Electrian"></excel>--}}
{{--            </div>--}}
        </div>
        <div class="editable-responsive table-responsive" >
            <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                   id="datatable-responsive" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Validité (En mois)</th>
                    @can('config-authorization')<th>Action</th>@endcan
                    <th>Est Valide?</th>
                    <th>Type</th>
                    <th>Objectif</th>
                    <th>Enregistré le</th>
                    <th>Enregistré par</th>
                    <th>Modifié le</th>
                    <th>Modifié par</th>
                    <th>Commentaire</th>
                    <th>Support</th>
                </tr>
                </thead>
                <tbody>
                @foreach($trainings as $training )
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td style="">{{$training->code}}</td>
                        <td style="">{{$training->name}}</td>
                        <td style="">{{$training->validity}}</td>
                        <td class="action"> @if(Gate::check('add-authorization') && Gate::check('nation-authorization'))
                            <a href="{{route('edit-training-auth',['id'=>$training->id])}}" style="color: orange" class="on-default edit-row">
                                <i class="fa fa-pencil"></i>
                            </a>
                            &nbsp;&nbsp;&nbsp;
                            <a class="on-default remove-row" style="color: red"
                               onclick="remove('{{route('delete-training-auth',['id'=>$training->id])}}','{{str_replace('\'',' ',$training->code)}} - {{str_replace('\'',' ',$training->name)}}')"
                                                    href="#">
                                <i class="fa fa-trash-o"></i>
                            </a>
                        @endif</td>
                        <td>@if($training->activate)<b style="color:green">OUI</b>@else<b style="color:red">NON</b>@endif</td>
                        <td>{{$training->type->name}}</td>
                        <td>{{($training->purpose->name)}}</td>
                        <td>{{date('d-m-Y',strtotime($training->created_at))}}</td>
                        <td>{{($training->creer->name)}}</td>
                        <td>{{date('d-m-Y',strtotime($training->updated_at))}}</td>
                        <td>{{($training->modify->name)}}</td>
                        <td>{{($training->comment)}}</td>
                        <td>
                            @foreach($training->media as $media)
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
    Toutes les formations existantes
@endsection