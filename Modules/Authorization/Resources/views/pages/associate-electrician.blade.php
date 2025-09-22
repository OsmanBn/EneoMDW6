@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
<?php $extension = array(".png", ".jpg", ".jpeg"); ?>
@section('title')
    Auth-Associate
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @can('associate-authorization')
                <div class="col-sm-3">
                    <div class="m-b-30">
                        <a href="{{route('add-associate-auth')}}" class="btn btn-primary waves-effect waves-light   ">
                            <i class="fa fa-plus"></i>
                            Ajouter une association
                        </a>
                    </div>
                </div>
                <div class="col-sm-8"></div>
            @else
                <div class="col-sm-11"></div>
            @endif
            <div id="update">
                <excel link="{{route('associate-excel-auth')}}" name="Training Electrician"></excel>
            </div>
        </div>
        <div class="editable-responsive table-responsive" >
            <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                   id="datatable-responsive" cellspacing="0" width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Région</th>
                    <th>Dex</th>
                    <th>Note</th>
                    <th>Nom_de_la_formation</th>
                    @can('associate-authorization')<th>Action</th>@endcan
                    <th>Date de formation</th>
                    <th>Matricule</th>
                    <th>Nom Electricien</th>
                    <th>Réf</th>
                    <th>Mise à jour par</th>
                    <th>Mise à jour le</th>
                    <th>Support de la session de formation</th>
                </tr>
                </thead>
                <tbody>
                @foreach($electrician_sessions as $item)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <input type="hidden" value="{{$item->id}}" id="{{'id'.$loop->index}}">
                        <td>{{$item->electrician->region->name}}</td>
                        <td>{{$item->electrician->dex->name}}</td>
                        <td style="font-weight: bold; color: @if($item->mark>=12) green @else red @endif" id="{{'name'.$loop->index}}">{{$item->mark}}</td>
                        <td>{{$item->session->name}}</td>
                        @can('associate-authorization')<td class="action">&nbsp;&nbsp;
                            <a class="on-default edit-row hover-text" style="color: orange" id="{{'edit'.$loop->index}}"
                               href="#" onclick="edit_row('{{$loop->index}}','{{$item->session->mark}}')">
                                <i class="fa fa-pencil"></i><span class="tooltip-text" id="bottom">Changer Note</span>&nbsp;&nbsp;</a>
                            <a class=" on-default save-row hover-text" id="{{'save'.$loop->index}}"
                               href="#" onclick="save_row('{{$loop->index}}','{{$item->session->mark}}')" style="color: green; display:none;">
                                <i class="fa fa-check-circle"></i><span class="tooltip-text" id="bottom">Valider</span>&nbsp;&nbsp;</a>
                            <a class="on-default remove-row hover-text" style="color: red"
                               onclick="remove('{{route('delete-associate-auth',['id'=>$item->id])}}','{{str_replace('\'',' ',$item->session->name)}} - {{str_replace('\'',' ',$item->electrician->name)}}')"
                               href="#">
                                <i class="fa fa-trash-o"></i><span class="tooltip-text" id="bottom">Supprimer</span>
                            </a>
                        </td>@endcan
                        <td>{{date('d-m-Y',strtotime($item->session->date))}}</td>
                        <td>{{($item->electrician->matricule)}}</td>
                        <td>{{($item->electrician->name)}}</td>
                        <td>{{$item->session->code}}</td>
                        <td>{{$item->modify->name}}</td>
                        <td>{{date('d-m-Y',strtotime($item->created_at))}}</td>
                        <td>
                            @foreach($item->session->media as $media)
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
        function edit_row(number,mark) {
            document.getElementById('edit'+number).style.display = "none";
            document.getElementById('save'+number).style.display = "inline";
            var name = document.getElementById('name'+number);
            var name_data = name.innerHTML;
            name.innerHTML = "<input type='number' min='0' max='"+mark+"' step='0.1' required class='form-control' style='width:70px;' id='nom"+number+"' value='"+name_data+"'>";
        }
        function save_row(number,mark) {
            var name_val = document.getElementById('nom'+number).value;
            if(parseInt(name_val)<0 || parseInt(name_val)>mark) return alert("La note doit être comprise entre 0 et "+mark);
            document.getElementById('name'+number).innerHTML = name_val;
            var id = document.getElementById('id'+number).value;
            document.getElementById('edit'+number).style.display = "inline";
            document.getElementById('save'+number).style.display = "none";
            $.ajax({
                url: 'updateassociate',
                dataType: 'text',
                type: 'GET',
                data: {'id':id,'mark':name_val},
                success: function(data, textStatus, jQxhr){
                    alert('Modification avec sucess');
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
    Toutes les associations de thèmes de formations existantes de la zone {{$user->town}}
@endsection