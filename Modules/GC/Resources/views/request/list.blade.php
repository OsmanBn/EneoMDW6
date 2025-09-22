@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    request-list
@endsection

@section('content')
    <div class="p-20">
        <div class="row">
            @role('admin')
                <div class="col-sm-11"></div>
            @else
                @can('task-gc')
                    <div class="col-sm-2">
                        <div class="m-b-30">
                            <a href="{{route('create-request-gc')}}" class="btn btn-primary waves-effect waves-light">
                                <i class="fa fa-plus"></i>
                                Créer une requête
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="m-b-30">
                            <a href="{{route('relaunch-gc')}}" class="btn btn-warning waves-effect waves-light">
                                <i class="fa fa-send"></i>
                                Faire une relance
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-4"></div>
                    <div class="col-sm-2">
                        <div class="m-b-30">
                            <div class="m-b-30">
                                <button id="addStudentToTable" class="btn btn-none waves-effect waves-light">
                                    <i class="fa fa-file"></i>
                                    Importer le fichier
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                @else
                    <div class="col-sm-11"></div>
                @endcan
            @endrole
                <div id="update">
                    <excel link="{{route('excel-gc')}}" name="Grands Comptes"></excel>
                </div>
        </div>
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="120%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Region</th>
                    <th>Dex</th>
                    <th>Agence</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Contrat</th>
                    <th>Statut</th>
                    <th>Action</th>
                    <th>Durée</th>
                    <th>Groupe</th>
                    <th>Client</th>
                    <th>Constat</th>
                    <th>Type client</th>
                    <th>Gestionnaire</th>
                    <th>Maitre œuvre</th>
                    <th>Date limite</th>
                    <th>Zone</th>
                    <th>Agent déclaration</th>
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
                        <td style="color:darkorange; font-weight: bold">{{$gc->complaint->complaint_type}}</td>
                        <td>{{$gc->complaint->service_no}}</td>
                        @if($gc->complaint->etat == 'INSTANCE')
                            <td style="color:red; font-weight: bold">
                        @elseif($gc->complaint->etat == 'TERMINE')
                            <td style="color:darkorange; font-weight: bold">
                        @else
                            <td style="color:green; font-weight: bold">
                        @endif{{$gc->complaint->etat}}</td>
                        <td class="action" style="text-align: center">
                            <a class="on-default edit-row" style="color: orange"
                               href="{{route('update-request-gc',['$id'=>$gc->id])}}">
                                <i class="fa fa-pencil"></i>&nbsp;&nbsp;</a>
                            <a class="on-default remove-row" style="color: red"
                                onclick="remove('{{route('delete-request-gc',['id'=>$gc->id])}}',
                                '{{$gc->complaint->complaint_type}}'+' - '+'{{$gc->complaint->client}}')"
                               href="#">
                                <i class="fa fa-trash-o"></i>&nbsp;&nbsp;</a>
                        </td>
                        <td style="color: red">{{$gc->remind}}</td>
                        <td>{{$gc->client->name}}</td>
                        <td>{{$gc->complaint->client}}</td>
                        <td>{{$gc->complaint->statut}}</td>
                        <td>{{$gc->complaint->costumer_type}}</td>
                        <td>{{$gc->kam->name}}</td>
                        <td>@if($gc->user != null)<span style="color:darkorange; font-weight: bold">{{$gc->user->name}}</span>@endif</td>
                        <td>@if($gc->user != null) <span style="color:darkred; font-weight: bold">{{date('d-m-Y',strtotime($gc->assign[0]->limit))}}</span>@endif</td>
                        <td>@if($gc->user != null){{$gc->user->town}}@endif</td>
                        <td>{{$gc->complaint->create}}</td>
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

    <!-- MODAL -->
    <div id="StudentModal" class="modal-block mfp-hide">
        <div class="panel panel-color panel-success">
            <div class="panel-heading">
                <h4 class="text-uppercase panel-title font-bold m-b-0">Ajout de requêtes à travers un fichier</h4>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div id="select">
                        <file-gc></file-gc>
                    </div>
                </div>
                <div class="row">
                    <ol style="margin-left:10px;">
                        <li>Charger un fichier <strong style="color: red">Excel uniquement.</strong></li>
                        <li>Le fichier doit avoir une seule feuille.</li>
                        <li>Nommer les en-têtes de la première ligne A par les noms <strong>«nis_rad», «date», «phone», «comment»</strong>.</li>
                        <li>La date doit suivre le format YYYY-mm-dd (2021-01-31)</li>
                        <li>Y aligner les informations associées en dessous de chaque colonne correspondante.</li>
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
    <link rel="stylesheet" href="/plugins/magnific-popup/dist/magnific-popup.css">
@endsection
@section('page-title')
    Requêtes des clients de {{$user->name}}
@endsection