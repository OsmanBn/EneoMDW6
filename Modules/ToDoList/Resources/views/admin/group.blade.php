@extends('layouts.layout-dashboard')
<?php $me = Auth::user() ?>
@section('title')
    Task-group
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            <div id="update">
                <group-task :users="{{$users}}"></group-task>
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Nom</th>
                    <th>Date création</th>
                    <th>Membres</th>
                    <th>Action</th>
                    <th>Commentaire</th>
                </tr>
                </thead>
                <tbody>
                @foreach($groups as $group)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td id="{{'name'.$loop->index}}">{{$group->name}}</td>
                        <input type="hidden" value="{{$group->id}}" id="{{'id'.$loop->index}}">
                        <td>{{date('d-m-Y',strtotime($group->created_at))}}</td>
                        <td>
                            @foreach($group->users as $user)
                                {{$user->name}};
                            @endforeach
                        </td>
                        <td class="action">
                            @if($me->name != $group->name)
                            <a class="on-default edit-row" style="color: orange" id="{{'edit'.$loop->index}}"
                               href="#" onclick="edit_row({{$loop->index}})">
                                <i class="fa fa-pencil"></i> &nbsp;&nbsp;</a>
                            <a class=" on-default save-row" id="{{'save'.$loop->index}}"
                               href="#" onclick="save_row({{$loop->index}})" style="color: green; display:none;">
                                <i class="fa fa-check-circle"></i> &nbsp;&nbsp;</a>
                            <a href ="#" onclick="remove('{{route('delete-group',['id'=>$group->id])}}','{{$group->name}}'+
                                    ' sachant que toutes les tâches y associées seront supprimées')"
                               style="color: red" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                            @endif
                        </td>
                        <td>{{$group->comment}}</td>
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
        function edit_row(number) {
            document.getElementById('edit'+number).style.display = "none";
            document.getElementById('save'+number).style.display = "inline";
            var name = document.getElementById('name'+number);
            var name_data = name.innerHTML;
            name.innerHTML = "<input type='text' class='form-control' style='width:300px;' id='nom"+number+"' value='"+name_data+"'>";
        }
        function save_row(number) {
            console.log(document.getElementById('nom'+number));
            var name_val = document.getElementById('nom'+number).value;
            document.getElementById('name'+number).innerHTML = name_val;
            var id = document.getElementById('id'+number).value;
            document.getElementById('edit'+number).style.display = "inline";
            document.getElementById('save'+number).style.display = "none";
            $.ajax({
                url: 'updategroup',
                dataType: 'text',
                type: 'GET',
                data: {'id':id,'name':name_val},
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
        Les groupes créés par {{$me->name}}
@endsection