@extends('layouts.layout-dashboard')
@section('title')
    Task-domaine
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            <div id="update">
                <secteur-task :icons="{{$icons}}" :domaines="{{$domaines}}"></secteur-task>
            </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="100%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Nom</th>
                    <th>Module</th>
                    <th>Icon</th>
                    <th>Action</th>
                    <th>Commentaire</th>
                </tr>
                </thead>
                <tbody>
                @foreach($secteurs as $secteur)
                    <tr>
                        <td>{{$loop->index+1}}</td>
                        <td id="{{'name'.$loop->index}}">{{$secteur->name}}</td>
                        <td>{{$secteur->domaine->name}}</td>
                        <td><i class="{{$secteur->icon->name}}"></i></td>
                        <input type="hidden" value="{{$secteur->id}}" id="{{'id'.$loop->index}}">
                        <td class="action">
                            <a class="on-default edit-row" style="color: orange" id="{{'edit'.$loop->index}}"
                               href="#" onclick="edit_row({{$loop->index}})">
                                <i class="fa fa-pencil"></i> &nbsp;&nbsp;</a>
                            <a class=" on-default save-row" id="{{'save'.$loop->index}}"
                               href="#" onclick="save_row({{$loop->index}})" style="color: green; display:none;">
                                <i class="fa fa-check-circle"></i> &nbsp;&nbsp;</a>
                            <a href ="#" onclick="remove('{{route('delete-secteur',['id'=>$secteur->id])}}','{{$secteur->name}}')"
                               style="color: red" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                        </td>
                        <td id="{{'comment'.$loop->index}}">{{$secteur->comment}}</td>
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
            var element = document.getElementById('comment'+number);
            var number_data = document.getElementById('comment'+number).innerHTML;
            name.innerHTML = "<input type='text' class='form-control' style='width:300px;' id='nom"+number+"' value='"+name_data+"'>";
            element.innerHTML = "<input type='text' class='form-control' style='width:250px;' id='nombre"+number+"' value='"+number_data+"'>";
        }
        function save_row(number) {
            var name_val = document.getElementById('nom'+number).value;
            document.getElementById('name'+number).innerHTML = name_val;
            var number_val = document.getElementById('nombre'+number).value;
            document.getElementById('comment'+number).innerHTML = number_val;
            var id = document.getElementById('id'+number).value;
            document.getElementById('edit'+number).style.display = "inline";
            document.getElementById('save'+number).style.display = "none";
            $.ajax({
                url: 'updatesecteur',
                dataType: 'text',
                type: 'GET',
                data: {'id':id,'name':name_val, 'comment':number_val},
                success: function(data, textStatus, jQxhr){
                    alert('Modification avec sucess');
                },
                error: function(jqXhr, textStatus, errorThrown){
                    alert('Désolé, la modification n\'a pas pu s\'effectuer');
                    // window.location.reload(true);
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
    Les différents domaines
@endsection