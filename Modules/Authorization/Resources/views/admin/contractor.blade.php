@extends('layouts.layout-dashboard')
@section('title')
    contractor
@endsection
@section('page-title')
    Gestion des Entreprises
@endsection
@section('content')
    <div class="panel">
        <div class="panel-body">
            <div class="row">
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <button id="addStudentToTable" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Ajouter une entreprise
                        </button>
                    </div>
                </div>
            </div>

            <div class="p-20">
                <div class="table-responsive">
                    <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nom</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($items as $item )
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td id="{{'name'.$loop->index}}">{{$item->name}}</td>
                                <input type="hidden" value="{{$item->id}}" id="{{'id'.$loop->index}}">
                                <td class="action">
                                    <a class="on-default edit-row" style="color: orange" id="{{'edit'.$loop->index}}"
                                       href="#" onclick="edit_row({{$loop->index}})">
                                        <i class="fa fa-pencil"></i></a> &nbsp;&nbsp;
                                    <a class=" on-default save-row" id="{{'save'.$loop->index}}"
                                       href="#" onclick="save_row({{$loop->index}})" style="color: green; display:none;">
                                        <i class="fa fa-check-circle"></i></a> &nbsp;&nbsp;
                                    <a href ="#" onclick="remove('{{route('admin-delete-contractor-auth',['id'=>$item->id])}}','{{$item->name}}')"
                                       style="color: red" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                                </td>

{{--                                <td class="action">--}}
{{--                                    <a href="{{route('history-electrician-auth',['id'=>$item->id])}}" style="color: blue" class="on-default edit-row hover-text">--}}
{{--                                        <i class="fa fa-history"></i><span class="tooltip-text" id="bottom">Historique</span>&nbsp;--}}
{{--                                    </a>&nbsp;--}}
{{--                                    @role('admin-authorization|config-authorization|write-authorization')--}}
{{--                                    <a href="#" onclick="sanction({{$item}})" style="color: palevioletred" class="on-default edit-row hover-text">--}}
{{--                                        <i class="fa fa-minus-circle"></i><span class="tooltip-text" id="bottom">Décision</span>&nbsp;--}}
{{--                                    </a>&nbsp;--}}
{{--                                    <a href="#" onclick="habilitation({{$item}})"  style="color: black" class="on-default edit-row hover-text">--}}
{{--                                        <i class="fa fa-lock"></i><span class="tooltip-text" id="bottom">Habilitation</span>&nbsp;--}}
{{--                                    </a>&nbsp;--}}
{{--                                    <a href="{{route('add-associate-auth')}}" style="color: black" class="on-default edit-row hover-text">--}}
{{--                                        <i class="fa fa-link"></i><span class="tooltip-text" id="bottom">Associer</span>&nbsp;--}}
{{--                                    </a>--}}
{{--                                    <a href="{{route('edit-electrician-auth',['id'=>$item->id])}}" style="color: orange" class="on-default edit-row hover-text">--}}
{{--                                        <i class="fa fa-pencil"></i><span class="tooltip-text" id="bottom">Editer</span>&nbsp;--}}
{{--                                    </a>--}}
{{--                                    @can('admin-authorization')--}}
{{--                                        <a class="on-default remove-row hover-text" style="color: red"--}}
{{--                                           onclick="remove('{{route('delete-electrician-auth',['id'=>$item->id])}}','{{str_replace('\'',' ',$item->matricule)}} - {{str_replace('\'',' ',$item->name)}}')"--}}
{{--                                           href="#">--}}
{{--                                            <i class="fa fa-trash-o"></i><span class="tooltip-text" id="bottom">Supprimer</span>--}}
{{--                                        </a>--}}
{{--                                    @endcan--}}
{{--                                    @endrole--}}
{{--                                </td>--}}
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end: panel body -->
    </div> <!-- end panel -->

    <!-- MODAL -->
    <div id="StudentModal" class="modal-block mfp-hide">
        <div class="panel panel-color panel-success">
            <div class="panel-heading">
                <h4 class="text-uppercase panel-title font-bold m-b-0">Ajout d'une nouvelle entreprise</h4>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div id="select">
                        <contractor-auth></contractor-auth>
                    </div>
                    @include('renseignements::pages.script')
                </div>
            </div>
        </div>
    </div>

    <!-- end Modal -->

@endsection
@section('js')
    <script src="/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/plugins/datatables/dataTables.bootstrap.js"></script>
    <script src="/plugins/datatables/dataTables.responsive.min.js"></script>
    <script src="/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <script>
        $('#datatable-responsive').DataTable();
        /**
         * Theme: Projet de Synthèse
         * Author: Kndy
         * Component: Editable
         *
         */

        (function ($) {

            'use strict';

            var EditableTable = {

                options: {
                    addButton: '#addToTable',
                    addTeacherButton: '#addTeacherToTable',
                    addScolarityMemberButton: '#addScolarityMemberToTable',
                    addStudentButton: '#addStudentToTable',
                    addModifyButton: '#addModifyToTable',
                    table: '#datatable-editabl',
                    dialog: {
                        wrapper: '#dialog',
                        cancelButton: '#dialogCancel',
                        confirmButton: '#dialogConfirm',
                    },
                    StudentModal: {
                        wrapper: '#StudentModal',
                        cancel: '#cancelStudent',
                    },

                },

                initialize: function () {
                    this
                        .setVars()
                        .build()
                        .events();
                },

                setVars: function () {
                    this.$table = $(this.options.table);
                    this.$addButton = $(this.options.addButton);
                    this.$addTeacherButton = $(this.options.addTeacherButton);
                    this.$addScolarityMemberButton = $(this.options.addScolarityMemberButton);
                    this.$addStudentButton = $(this.options.addStudentButton);
                    // dialog
                    this.dialog = {};
                    this.dialog.$wrapper = $(this.options.dialog.wrapper);
                    this.dialog.$cancel = $(this.options.dialog.cancelButton);
                    this.dialog.$confirm = $(this.options.dialog.confirmButton);

                    //StudentModal
                    this.StudentModal = {};
                    this.StudentModal.$wrapper = $(this.options.StudentModal.wrapper);
                    this.StudentModal.$cancel = $(this.options.StudentModal.cancel);
                    this.StudentModal.$confirm = $(this.options.StudentModal.confirmButton);
                    return this;
                },

                build: function () {
                    this.datatable = this.$table.DataTable({
                        aoColumns: [
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            { "bSortable": false }
                        ]
                    });

                    window.dt = this.datatable;

                    return this;
                },

                events: function () {
                    var _self = this;

                    this.$table
                        .on('click', 'a.save-row', function (e) {
                            e.preventDefault();

                            _self.rowSave($(this).closest('tr'));
                        })
                        .on('click', 'a.cancel-row', function (e) {
                            e.preventDefault();

                            _self.rowCancel($(this).closest('tr'));
                        })
                        .on('click', 'a.edit-row', function (e) {
                            e.preventDefault();

                            _self.rowEdit($(this).closest('tr'));
                        })
                        .on('click', 'a.remove-row', function (e) {
                            e.preventDefault();

                            var $row = $(this).closest('tr');

                            $.magnificPopup.open({
                                items: {
                                    src: _self.options.dialog.wrapper,
                                    type: 'inline'
                                },
                                preloader: false,
                                modal: true,
                                callbacks: {
                                    change: function () {
                                        _self.dialog.$confirm.on('click', function (e) {
                                            e.preventDefault();

                                            _self.rowRemove($row);

                                            $.magnificPopup.close();
                                        });
                                    },
                                    close: function () {
                                        _self.dialog.$confirm.off('click');
                                    }
                                }
                            });
                        });

                    this.$addButton.on('click', function (e) {
                        e.preventDefault();

                        _self.rowAdd();
                    });
                    this.$addStudentButton.on('click', function (e) {
                        e.preventDefault();
                        $.magnificPopup.open({
                            items: {
                                src: _self.options.StudentModal.wrapper,
                                type: 'inline'
                            },
                            preloader: false,
                            modal: true,
                            callbacks: {
                                change: function () {
                                    _self.StudentModal.$confirm.on('click', function (e) {
                                        e.preventDefault();
                                        console.log('debut');
                                        var Poste = "Etudiant";
                                        var Niveau = $("#levelAdding").val();
                                        var Departement = $("#departmentAdding").val();
                                        var Nom = $("#nameAdding").val();
                                        var Prenom = $("#surnameAdding").val();
                                        var dateNaissance = $("#datepicker-autoclose").val();
                                        var Matricule = $("#matriculeAdding").val();
                                        var Mail = $("#mailAdding").val();
                                        console.log(Id);
                                        var action = "";
                                        var newRow = "";
                                        if ((_self.verifMail($("#mailAdding"))) && (_self.verifDate($("#datepicker-autoclose")))) {
                                            action = "<td class=\"actions\">\n" +
                                                "<a href=\"#\" class=\"hidden on-editing save-row\"><i class=\"fa fa-save\"></i></a>\n" +
                                                "<a href=\"#\" class=\"hidden on-editing cancel-row\"><i class=\"fa fa-times\"></i></a>\n" +
                                                "<a href=\"#\" class=\"on-default edit-row\"><i class=\"fa fa-pencil\"></i></a>\n" +
                                                "<a href=\"#\" class=\"on-default remove-row\"><i class=\"fa fa-trash-o\"></i></a>\n" +
                                                "</td>";
                                            var Id = _self.addDBaseEtudiant(Poste, Niveau, Departement, dateNaissance, Matricule, Nom, Prenom, Mail);
                                            _self.datatable.row.add([Poste, Id, Niveau, Departement, dateNaissance, Matricule, Nom, Prenom, Mail, action]);
                                            _self.datatable.draw();

                                            $.magnificPopup.close();
                                            $('form')[0].reset();
                                        }
                                        //script qui envoie infos vers bd

                                    })
                                },
                                close: function () {
                                    _self.dialog.$confirm.off('click');
                                }
                            }
                        });
                    });
                    this.StudentModal.$cancel.on('click', function (e) {
                        e.preventDefault();
                        $.magnificPopup.close();
                        $('form')[0].reset();
                    });
                    this.dialog.$cancel.on('click', function (e) {
                        e.preventDefault();
                        $.magnificPopup.close();
                    });

                    return this;
                },

                // ==========================================================================================
                // ROW FUNCTIONS
                // ==========================================================================================
                addDBaseEtudiant: function (Poste, Niveau, Departement, dateNaissance, Matricule, Nom, Prenom, Mail) {
                    ///envoie dans BD d'un étudiant à gérer ici. Cette fonction retourne l'id de l'etudiant qui sera placé dans le tableau
                    return null;
                },
                addDBaseProfesseur: function (Poste, Nom, Prenom, Mail) {
                    ///	envoie dans BD d'un professeur à gérer ici. Cette fonction retourne l'id du prof
                    return null;
                },
                addDBaseMembreScolarite: function (Poste, Nom, Prenom, Mail) {
                    ////Gerer l'envoie dans bd d'un membre de la scolarité ici. Cette fonction retourne l'id du membre de la scolarité
                    return null;
                },

                verifDate: function (champ) {
                    var format = /^(\d{1,2}\/){2}\d{4}$/
                    if (!format.test(champ.val())) {
                        $('#datepicker-autoclose').css('color', 'red');
                        return false;
                    } else {
                        var date_temp = champ.val().split('/');
                        console.log(date_temp[0] + 'ddd');
                        console.log(date_temp[1]);
                        console.log(date_temp[2]);
                        var jour = parseInt(date_temp[0]);
                        var mois = parseInt(date_temp[1]);
                        var annee = parseInt(date_temp[2]);
                        if ((!isNaN(jour)) && (!isNaN(mois)) && (!isNaN(annee)) && (jour < 32) && (jour > 1) && (mois < 13) && (mois > 0) && (annee > 0)) {
                            return true;
                        } else {
                            $('#datepicker-autoclose').css('color', 'red');
                            return false;
                        }
                    }
                },
                verifMail: function (champ) {
                    var regex = /^[a-zA-Z0-9._-]+@[a-z0-9._-]{2,}\.[a-z]{2,4}$/;
                    if (!regex.test(champ.val())) {
                        $('#mailAdding').css('color', 'red');
                        $('#mailTeacherAdding').css('color', 'red');
                        $('#mailScolarityMemberAdding').css('color', 'red');
                        return false;
                    }
                    else {
                        return true;
                    }
                },
                rowAdd: function () {
                    this.$addButton.attr({ 'disabled': 'disabled' });

                    var actions,
                        data,
                        $row;

                    actions = [
                        '<a href="#" class="hidden on-editing save-row"><i class="fa fa-save"></i></a>',
                        '<a href="#" class="hidden on-editing cancel-row"><i class="fa fa-times"></i></a>',
                        '<a href="#" class="on-default edit-row"><i class="fa fa-pencil"></i></a>',
                        '<a href="#" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>'
                    ].join(' ');

                    data = this.datatable.row.add(['', '', '', actions]);
                    $row = this.datatable.row(data[0]).nodes().to$();

                    $row
                        .addClass('adding')
                        .find('td:last')
                        .addClass('actions');

                    this.rowEdit($row);

                    this.datatable.order([0, 'asc']).draw(); // always show fields
                },


                rowCancel: function ($row) {
                    var _self = this,
                        $actions,
                        i,
                        data;

                    if ($row.hasClass('adding')) {
                        this.rowRemove($row);
                    } else {

                        data = this.datatable.row($row.get(0)).data();
                        this.datatable.row($row.get(0)).data(data);

                        $actions = $row.find('td.actions');
                        if ($actions.get(0)) {
                            this.rowSetActionsDefault($row);
                        }

                        this.datatable.draw();
                    }
                },

                rowEdit: function ($row) {
                    var _self = this,
                        data;

                    data = this.datatable.row($row.get(0)).data();

                    $row.children('td').each(function (i) {
                        var $this = $(this);

                        if ($this.hasClass('actions')) {
                            _self.rowSetActionsEditing($row);
                        } else {
                            $this.html('<input type="text" class="form-control input-block" value="' + data[i] + '"/>');
                        }
                    });
                },

                rowSave: function ($row) {
                    //sauvegarder dans bd
                    var _self = this,
                        $actions,
                        values = [];

                    if ($row.hasClass('adding')) {
                        this.$addButton.removeAttr('disabled');
                        $row.removeClass('adding');
                    }

                    values = $row.find('td').map(function () {
                        var $this = $(this);

                        if ($this.hasClass('actions')) {
                            _self.rowSetActionsDefault($row);
                            return _self.datatable.cell(this).data();
                        } else {
                            return $.trim($this.find('input').val());
                        }
                    });
                    console.log(values[0]);
                    console.log(values[1]);
                    /////Se servir de l'argument values pour envoyer les valeurs à la bd
                    this.datatable.row($row.get(0)).data(values);

                    $actions = $row.find('td.actions');
                    if ($actions.get(0)) {
                        this.rowSetActionsDefault($row);
                    }

                    this.datatable.draw();
                },

                rowRemove: function ($row) {
                    ///ajouter les requetes pour supprimer de la bd
                    if ($row.hasClass('adding')) {
                        this.$addButton.removeAttr('disabled');
                    }

                    this.datatable.row($row.get(0)).remove().draw();
                },

                rowSetActionsEditing: function ($row) {
                    $row.find('.on-editing').removeClass('hidden');
                    $row.find('.on-default').addClass('hidden');
                },

                rowSetActionsDefault: function ($row) {
                    $row.find('.on-editing').addClass('hidden');
                    $row.find('.on-default').removeClass('hidden');
                }

            };

            $(function () {
                EditableTable.initialize();
                const $level = $('#levelAdding')
                const $dept = $('#departmentAdding')
                $dept.on('change', function () {
                    $level.find('option').prop('disabled', false)
                    const $val = $level.val()
                    if ($dept.val() == 'MSP') {
                        $level.find('option:gt(1)').prop('disabled', true)
                        if ($val > 2) $level.val('1')
                    } else {
                        $level.find('option:lt(2)').prop('disabled', true)
                        if ($val < 3) $level.val('3')
                    }
                })
            });

        }).apply(this, [jQuery]);
        function edit_row(number) {
            document.getElementById('edit'+number).style.display = "none";
            document.getElementById('save'+number).style.display = "inline";
            var name = document.getElementById('name'+number);
            var name_data = name.innerHTML;
            name.innerHTML = "<input type='text' class='form-control' style='width:500px;' id='nom"+number+"' value='"+name_data+"'>";
        }
        function save_row(number) {
            var name_val = document.getElementById('nom'+number).value;
            document.getElementById('name'+number).innerHTML = name_val;
            var id = document.getElementById('id'+number).value;
            document.getElementById('edit'+number).style.display = "inline";
            document.getElementById('save'+number).style.display = "none";
            $.ajax({
                url: 'updateassociate',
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
    <link rel="stylesheet" href="/plugins/magnific-popup/dist/magnific-popup.css">
@endsection