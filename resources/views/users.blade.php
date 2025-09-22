@extends('layouts.layout-dashboard')
@section('title')
    User
@endsection
@section('page-title')
    Gestion des utilisateurs
@endsection
@section('content')
            <div class="row">
                <div class="col-sm-2">
                    <div class="m-b-30">
                        <button id="addStudentToTable" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-user-plus"></i>
                            Ajouter un utilisateur
                        </button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="m-b-30" style="margin-left: 50px;">
                        <button id="removeStudentToTable" class="btn btn-danger waves-effect waves-light">
                            <i class="fa fa-minus"></i>
                            Supprimer les utilisateurs
                        </button>
                    </div>
                </div>
                <div class="col-sm-8"></div>
                <div id="update">
                    <excel link="{{route('excel-user')}}" name="{{'Utilisateurs'}}"></excel>
                </div>
            </div>

            <div class="editable-responsive table-responsive" >
                <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                       id="datatable-editable" cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nom</th>
                        <th>Adresse Mail</th>
                        <th>Matricule</th>
                        <th>Zone</th>
                        <th>Actions</th>
                        <th>created_at</th>
                        <th>updated_at</th>
                        <th>created_by</th>
                        <th>updated_by</th>
                        <th>Habilitation</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user )
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td id="{{'name'.$loop->index}}">{{$user->name}}</td>
                            <td id="{{'email'.$loop->index}}">{{$user->email}}</td>
                            <td id="{{'matricule'.$loop->index}}">{{$user->matricule}}</td>
                            <td>{{$user->town}}</td>
                            <td class="action">&nbsp;&nbsp;&nbsp;
                                @can('update-user',$user)
                                    <a class="on-default edit-row" id="{{'edit'.$loop->index}}"
                                       href="#" onclick="edit_row({{$loop->index}})">
                                        <i class="fa fa-pencil"></i></a> &nbsp;&nbsp;
                                    <a class=" on-default save-row" id="{{'save'.$loop->index}}"
                                       href="#" onclick="save_row({{$loop->index}})" style="display:none;">
                                        <i class="fa fa-check-circle"></i></a> &nbsp;&nbsp;
                                @endcan
                                @can('delete-user',$user)
                                    @if($user->matricule != "admin")
                                        <a href ="#" onclick="remove('{{route('delete-user',['user'=>$user->id])}}','{{$user->name}}')"
                                           class="on-default remove-row"><i class="fa fa-trash-o"></i></a>
                                    @endif
                                @else
                                    <i class="fa fa-times-circle" style="color: red"></i>
                                @endcan
                            </td>
                            <td>{{($user->created_at)->format('d-m-Y')}}</td>
                            <td>{{($user->updated_at)->format('d-m-Y')}}</td>
                            <td>{{$user->first->name}}</td>
                            <td>{{$user->second->name}}</td>
                            <?php
                            $hab = "";
                            foreach ($user->role as $role){
                                $hab = $hab.$role->role->name.'; ';
                            }
                            ?>
                            <td>{{$hab}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>



            <!-- MODAL -->
            <div id="StudentModal" class="modal-block mfp-hide">
                <div class="panel panel-color panel-success">
                    <div class="panel-heading">
                        <h4 class="text-uppercase panel-title font-bold m-b-0">Ajout d'un nouvel utilisateur</h4>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div id="select">
                                <user></user>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- end Modal -->


            <!-- DELETE MODAL -->
            <div id="RemoveModal" class="modal-block mfp-hide">
                <div class="panel panel-color panel-danger">
                    <div class="panel-heading">
                        <h4 class="text-uppercase panel-title font-bold m-b-0">Ajout de fichier des utilisateurs à supprimer</h4>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div id="app">
                                <delete></delete>
                            </div>
                        </div>
                        <div class="row" style="margin-left: 10px;">
                            <ol>
                                <li>Charger un fichier <strong style="color: red">Excel uniquement.</strong></li>
                                <li>Le fichier doit avoir une seule feuille.</li>
                                <li>Nommer la cellule A1 par <strong>«BT»</strong>.</li>
                                <li>Y aligner les <b>MATRICULES</b> en dessous de la cellule A1.</li>
                            </ol>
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
        $('.datatable-responsive').DataTable();
        /**
         * Theme: Projet de Synthèse
         * Author: Kndy
         * Component: Editable
         *
         */
        //Action of add user
        (function ($) {

            'use strict';

            var EditableTable = {

                options: {
                    addButton: '#addToTable',
                    addStudentButton: '#addStudentToTable',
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
                            { "bSortable": true }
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
                    /// envoie dans BD d'un professeur à gérer ici. Cette fonction retourne l'id du prof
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
        //Action of remove users
        (function ($) {

            'use strict';

            var EditableTable = {

                options: {
                    addButton: '#addToTable',
                    addStudentButton: '#removeStudentToTable',
                    table: '#datatable-editabl',
                    dialog: {
                        wrapper: '#dialog',
                        cancelButton: '#dialogCancel',
                        confirmButton: '#dialogConfirm',
                    },
                    RemoveModal: {
                        wrapper: '#RemoveModal',
                        cancel: '#cancelModal',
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
                    this.$addStudentButton = $(this.options.addStudentButton);
                    // dialog
                    this.dialog = {};
                    this.dialog.$wrapper = $(this.options.dialog.wrapper);
                    this.dialog.$cancel = $(this.options.dialog.cancelButton);
                    this.dialog.$confirm = $(this.options.dialog.confirmButton);

                    //RemoveModal
                    this.RemoveModal = {};
                    this.RemoveModal.$wrapper = $(this.options.RemoveModal.wrapper);
                    this.RemoveModal.$cancel = $(this.options.RemoveModal.cancel);
                    this.RemoveModal.$confirm = $(this.options.RemoveModal.confirmButton);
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
                            { "bSortable": true }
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
                                src: _self.options.RemoveModal.wrapper,
                                type: 'inline'
                            },
                            preloader: false,
                            modal: true,
                            callbacks: {
                                change: function () {
                                    _self.RemoveModal.$confirm.on('click', function (e) {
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
                    this.RemoveModal.$cancel.on('click', function (e) {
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
                    /// envoie dans BD d'un professeur à gérer ici. Cette fonction retourne l'id du prof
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
            name.innerHTML = "<input type='text' id='nom"+number+"' value='"+name_data+"'>";
            var matricule = document.getElementById('matricule'+number);
            var matricule_data = matricule.innerHTML;
            matricule.innerHTML = "<input type='text' id='mat"+number+"' value='"+matricule_data+"'>";
        }
        function save_row(number) {
            var name_val = document.getElementById('nom'+number).value;
            var matricule_val = document.getElementById('mat'+number).value;
            var email_val = document.getElementById('email'+number).innerHTML;
            document.getElementById('name'+number).innerHTML = name_val;
            document.getElementById('matricule'+number).innerHTML = matricule_val;

            document.getElementById('edit'+number).style.display = "inline";
            document.getElementById('save'+number).style.display = "none";
            $.ajax({
                url: '/update',
                dataType: 'text',
                type: 'GET',
                data: {'email':email_val,'name':name_val,'matricule':matricule_val},
                success: function(data, textStatus, jQxhr){
                    alert('Modification avec sucess');
                },
                error: function(jqXhr, textStatus, errorThrown){
                    alert('Désolé, la modification n\'a pas pu s\'effectuer');
                }
            })
        }
        function remove(link,name){
            if(confirm('Voulez-vous supprimer '+name+' ?')){
                window.location.href=link;
            }
        }
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
    <link rel="stylesheet" href="/plugins/magnific-popup/dist/magnific-popup.css">
@endsection