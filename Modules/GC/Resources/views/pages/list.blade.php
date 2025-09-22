@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Complaint-list
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @hasanyrole('manager-gc|admin-gc')
                @if(count($gcs) != 0)
                    <div class="col-sm-4">
                        <div class="m-b-30">
                            <a href="{{route('assign-team-gc')}}" class="btn btn-primary waves-effect waves-light">
                                <i class="fa fa-group"></i>
                                Assigner des requêtes
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-7"></div>
                @else
                    <div class="col-sm-11"></div>
                @endif
            @else
                <div class="col-sm-11"></div>
            @endhasanyrole
                <div id="update">
                    <excel link="{{route('excel-gc')}}" name="Grands Comptes"></excel>
                </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Region</th>
                    <th>Dex</th>
                    <th>Agence</th>
                    <th>Date</th>
                    <th>Durée</th>
                    <th>Type</th>
                    <th>Contrat</th>
                    <th>Statut</th>
                    @hasanyrole('manager-gc|admin-gc')<th>Action</th>@endhasanyrole
                    <th>Groupe</th>
                    <th>Client</th>
                    <th>Constat</th>
                    <th>Type client</th>
                    <th>Gestionnaire</th>
                    <th>Agent déclaration</th>
                    <th>Reclamation N°</th>
                    <th>N° Téléphone</th>
                    <th>Commentaire</th>
                    <th>Support document</th>
                </tr>
                </thead>
                <tbody>
                @foreach($gcs as $gc)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td>{{$gc->region->name}}</td>
                        <td>@if($gc->dex != null){{$gc->dex->name}}@endif</td>
                        <td>@if($gc->agence != null){{$gc->agence->name}}@endif</td>
                        <td>{{date('d-m-Y',strtotime($gc->complaint->date))}}</td>
                        <td style="color: red; font-weight: bold">{{$gc->remind}}</td>
                        <td style="color:darkorange; font-weight: bold">{{$gc->complaint->complaint_type}}</td>
                        <td>{{$gc->complaint->service_no}}</td>
                        <td style="font-weight: bold; color: red">{{$gc->complaint->etat}}</td>
                        @hasanyrole('manager-gc|admin-gc')
                        <td class="action" style="text-align: center">
                                <a class="on-default edit-row" style="color: blueviolet" id="{{'edit'.$loop->index}}"
                                   href="#" onclick="assign('{{$gc->id}}','{{$loop->index}}')">
                                    <i class="fa fa-arrow-circle-down"></i>&nbsp;&nbsp;</a>
                                <a class="on-default save-row" id="{{'ok'.$loop->index}}"
                                     href="#" style="color: green; display:none;">
                                    <i class="fa fa-check-circle"></i> &nbsp;&nbsp;</a>
                                <a class="on-default save-row" id="{{'error'.$loop->index}}"
                                   href="#" style="color: red; display:none;">
                                    Déjà &nbsp;&nbsp;</a>
                            @if($gc->type == 'request')
                                <a class="on-default edit-row" style="color: orange"
                                   href="{{route('update-request-gc',['$id'=>$gc->id])}}">
                                    <i class="fa fa-pencil"></i>&nbsp;&nbsp;</a>
                            @endif
                        </td>
                        @endhasanyrole
                        <td>@if($gc->client != null){{$gc->client->name}}@endif</td>
                        <td>{{$gc->complaint->client}}</td>
                        <td>{{$gc->complaint->statut}}</td>
                        <td>{{$gc->complaint->costumer_type}}</td>
                        <td>@if($gc->kam != null){{$gc->kam->name}}@endif</td>
                        <td>{{$gc->complaint->create}}</td>
                        <td>{{$gc->complaint->numero_rec}}</td>
                        <td>{{$gc->complaint->phone}}</td>
                        <td>{{$gc->complaint->comment}}</td>
                        <td>
                            @foreach($gc->media as $media)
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
    @role('kam-gc')
        Requêtes non assignées des clients de {{$user->name}}
    @else
        Requêtes non assignées de grands comptes de la zone {{$user->town}}
    @endrole
@endsection