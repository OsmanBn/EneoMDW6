@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
<?php $extension = array(".png", ".jpg", ".jpeg"); ?>
@section('title')
    Auth-Electrician
@endsection
@section('content')
    <div class="panel">
        <div class="panel-body">
            <div class="row" hidden="hidden">
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <button id="addStudentToTable" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Figurine
                        </button>
                    </div>
                </div>
            </div>
            <div class="row" hidden="hidden">
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <button id="removeStudentToTable" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Figurine
                        </button>
                    </div>
                </div>
            </div>
            <div class="row" hidden="hidden">
                <div class="col-sm-4">
                    <div class="m-b-30">
                        <button id="updateStudentToTable" class="btn btn-primary waves-effect waves-light">
                            <i class="fa fa-plus"></i>
                            Figurine
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-20" style="margin-top: -20px;">
                <div class="row">
                    @role('admin-authorization|config-authorization|write-authorization')
                    @can('create-authorization')
                        <div class="col-sm-3">
                            <div class="m-b-30">
                                <a href="{{route('add-electrician-auth')}}" class="btn btn-primary waves-effect waves-light">
                                    <i class="fa fa-plus"></i>
                                    Ajouter un Electricien
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="col-sm-3"></div>
                    @endcan
                    @role('admin-authorization|write-authorization')
                    @can('associate-authorization')
                        <div class="col-sm-3">
                            <div class="m-b-30">
                                <a href="{{route('associate-auth')}}" class="btn btn-warning waves-effect waves-light">
                                    <i class="fa fa-link"></i>
                                    Associer des Electriciens
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="col-sm-3"></div>
                    @endcan
                    @else
                        <div class="col-sm-3"></div>
                        @endrole
                        <div class="col-sm-5"></div>
                        @else
                            <div class="col-sm-11"></div>
                            @endrole
                            <div id="update">
                                <excel link="{{route('excel-auth',['type'=>$type])}}" name="Electrians"></excel>
                            </div>
                </div>
                <div class="editable-responsive table-responsive" >
                    <table class="table table-striped table-bordered dt-responsive nowrap responsive-table datatable-responsive"
                           id="datatable-responsive" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>Région</th>
                            <th>Exploitation</th>
                            <th>Matricule</th>
                            <th>Actions_Possibles_</th>
                            <th>Nom</th>
                            <th>Est-il habilité?</th>
                            <th>Pourquoi?</th>
                            <th>Dernière Habilitation</th>
                            <th>Imprimer l'Habilitation</th>
                            <th>Dernière Décision</th>
                            <th>Dernier Bilan Santé</th>
                            <th>Société</th>
                            <th>Fonction</th>
                            <th>Numéro d'Habilitation</th>
                            <th>Date de prise d'effet de dernière habilitation</th>
                            <th>Date de fin de dernière habilitation</th>
                            <th>Date de signature de dernière habilitation</th>
                            <th>Dernière Habilitation Signé par</th>
                            <th>Dernière Habilitation Signé à</th>
                            <th>Date de prise d'effet de Dernière décision</th>
                            <th>Date de fin de Dernière décision</th>
                            <th>Date de signature de Dernière décision</th>
                            <th>Dernière Décision Signé par</th>
                            <th>Dernière Action corrective</th>
                            <th>Observation Dernière Décision</th>
                            <th>Motif de Dernière Décision</th>
                            <th>Nom de Dernière Formation</th>
                            <th>Code de Dernière Formation</th>
                            <th>Centre de Dernière Formation</th>
                            <th>Habilitation maximale à la Dernière Formation</th>
                            <th>Note obtenue à la Dernière Formation</th>
                            <th>Date de prise d'effet de dernière formation</th>
                            <th>Date de fin de validité de la dernière formation</th>
                            <th>Date de dernière formation</th>
                            <th>Formateur de la dernière formation</th>
                            <th>Numéro du bilan</th>
                            <th>Date de prise d'effet de dernière bilan</th>
                            <th>Date de fin de dernière bilan</th>
                            <th>Date de signature de dernière bilan</th>
                            <th>Dernière bilan Signé par</th>
                            <th>Dernière bilan Signé à</th>
                            <th>Chef d'exploitation</th>
                            <th>Ville</th>
                            <th>Email</th>
                            <th>Age (ans)</th>
                            <th>Date de naissance</th>
                            <th>Mise à jour par</th>
                            <th>Mise à jour le</th>
                            <th>Commentaire</th>
                            <th>Commentaire Habilitation</th>
                            <th>Commentaire décision</th>
                            <th>Commentaire Formation</th>
                            <th>Commentaire Bilan de santé</th>
                            <th>Support</th>
                            <th>Support d'habilitation</th>
                            <th>Support de Décision</th>
                            <th>Support de Formation</th>
                            <th>Support du bilan de santé</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($electricians as $electrician )
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$electrician->region->name}}</td>
                                <td>{{$electrician->exploitation->name}}</td>
                                <td>{{$electrician->matricule}}</td>
                                <td class="action">
                                    <a href="{{route('history-electrician-auth',['id'=>$electrician->id])}}" style="color: blue" class="on-default edit-row hover-text">
                                        <i class="fa fa-history"></i><span class="tooltip-text" id="bottom">Historique</span>&nbsp;
                                    </a>&nbsp;
                                    @role('admin-authorization|write-authorization')
                                    <a href="#" onclick="sante({{$electrician}})"  style="color: grey" class="on-default edit-row hover-text">
                                        <i class="fa fa-heartbeat"></i><span class="tooltip-text" id="bottom">Bilan Santé</span>&nbsp;
                                    </a>&nbsp;
                                    @if($electrician->id_habilitation !==0)
                                    <a href="#" onclick="sanction({{$electrician}})" style="color: palevioletred" class="on-default edit-row hover-text">
                                        <i class="fa fa-minus-circle"></i><span class="tooltip-text" id="bottom">Décision</span>&nbsp;
                                    </a>&nbsp;@else&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@endif
                                    <a href="#" onclick="habilitation({{$electrician}})"  style="color: black" class="on-default edit-row hover-text">
                                        <i class="fa fa-lock"></i><span class="tooltip-text" id="bottom">Habilitation</span>&nbsp;
                                    </a>&nbsp;
                                    <a href="{{route('add-associate-auth')}}" style="color: darkviolet" class="on-default edit-row hover-text">
                                        <i class="fa fa-link"></i><span class="tooltip-text" id="bottom">Associer</span>&nbsp;
                                    </a>
                                    <a href="{{route('edit-electrician-auth',['id'=>$electrician->id])}}" style="color: orange" class="on-default edit-row hover-text">
                                        <i class="fa fa-pencil"></i><span class="tooltip-text" id="bottom">Editer</span>&nbsp;
                                    </a>
                                    @can('admin-authorization')
                                        <a class="on-default remove-row hover-text" style="color: red"
                                           onclick="remove('{{route('delete-electrician-auth',['id'=>$electrician->id])}}','{{str_replace('\'',' ',$electrician->matricule)}} - {{str_replace('\'',' ',$electrician->name)}}')"
                                           href="#">
                                            <i class="fa fa-trash-o"></i><span class="tooltip-text" id="bottom">Supprimer</span>
                                        </a>
                                    @endcan
                                    @endrole
                                </td>
                                <td>{{$electrician->name}}</td>
                                <td>@if($electrician->habilitate) <b style="color: green">OUI</b> @else <b style="color: red">NON</b>@endif</td>
                                <td>{{$electrician->why}}</td>
                                <td>@if($electrician->current !== null)<b style="color:red">{{$electrician->current->habilitation->name}}</b>@endif</td>
                                <td>
                                    @if($electrician->habilitate)
                                        <span style="color:red">
                                            <label for="download">(Publipostage</label> &nbsp;
                                            <a href="{{route('publipostage-auth',['id'=>$electrician->id])}}" class="hover-text">
                                                <i class="fa fa-align-justify" style="color:red"></i>
                                                <span class="tooltip-text" id="bottom">Générer</span>
                                            </a> );
                                        </span>
                                    @endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:darkred">{{$electrician->sanction->result->name}}</b>@endif</td>
                                <td>@if($electrician->health !== null)<b style="color:red">{{$electrician->health->health->name}}</b>@endif</td>
                                <td>{{$electrician->contractor->name}}</td>
                                <td>{{$electrician->function->name}}</td>
                                <td>@if($electrician->current !== null)<b style="color:#0c7cd5">{{$electrician->current->ref}}</b>@endif</td>
                                <td>@if($electrician->current !== null)<b style="color:#0c7cd5">{{date('d-m-Y',strtotime($electrician->current->start_at))}}</b>@endif</td>
                                <td>@if($electrician->current !== null)<b style="color:#0c7cd5">{{date('d-m-Y',strtotime($electrician->current->end_at))}}</b>@endif</td>
                                <td>@if($electrician->current !== null)<b style="color:#0c7cd5">{{date('d-m-Y',strtotime($electrician->current->sign_at))}}</b>@endif</td>
                                <td>@if($electrician->current !== null)<b style="color:#0c7cd5">{{$electrician->current->sign_by}}</b>@endif</td>
                                <td>@if($electrician->current !== null)<b style="color:#0c7cd5">{{$electrician->current->place}}</b>@endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:#8a1f11">{{date('d-m-Y',strtotime($electrician->sanction->start_at))}}</b>@endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:#8a1f11">@if($electrician->sanction->end_at !== null){{date('d-m-Y',strtotime($electrician->sanction->end_at))}}@endif</b>@endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:#8a1f11">{{date('d-m-Y',strtotime($electrician->sanction->sign_at))}}</b>@endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:#8a1f11">{{$electrician->sanction->sign_by}}</b>@endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:darkgreen">{{$electrician->sanction->correction}}</b>@endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:red">{{$electrician->sanction->decision}}</b>@endif</td>
                                <td>@if($electrician->sanction !== null)<b style="color:red">{{$electrician->sanction->motif}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->name}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->code}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->center->name}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->habilitation->name}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->mark}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->start_at}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->end_at}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->date}}</b>@endif</td>
                                <td>@if($electrician->session->count() !== 0)<b style="color:orange">{{$electrician->session[0]->session->trainer}}</b>@endif</td>
                                <td>@if($electrician->health !== null)<b style="color:purple">{{$electrician->health->ref}}</b>@endif</td>
                                <td>@if($electrician->health !== null)<b style="color:purple">{{date('d-m-Y',strtotime($electrician->health->start_at))}}</b>@endif</td>
                                <td>@if($electrician->health !== null)<b style="color:purple">{{date('d-m-Y',strtotime($electrician->health->end_at))}}</b>@endif</td>
                                <td>@if($electrician->health !== null)<b style="color:purple">{{date('d-m-Y',strtotime($electrician->health->sign_at))}}</b>@endif</td>
                                <td>@if($electrician->health !== null)<b style="color:purple">{{$electrician->health->sign_by}}</b>@endif</td>
                                <td>@if($electrician->health !== null)<b style="color:purple">{{$electrician->health->place}}</b>@endif</td>
                                <td>{{$electrician->exploitation->chief}}</td>
                                <td>{{$electrician->town}}</td>
                                <td>{{$electrician->email}}</td>
                                <td>{{$electrician->age}}</td>
                                <td>{{date('d-m-Y',strtotime($electrician->born_at))}}</td>
                                <td>{{($electrician->modify->name)}}</td>
                                <td>{{date('d-m-Y',strtotime($electrician->updated_at))}}</td>
                                <td>{{($electrician->comment)}}</td>
                                <td>@if($electrician->current !== null){{$electrician->current->comment}}@endif</td>
                                <td>@if($electrician->sanction !== null){{$electrician->sanction->comment}}@endif</td>
                                <td>@if($electrician->session->count() !== 0){{$electrician->session[0]->session->comment}}@endif</td>
                                <td>@if($electrician->health !== null){{$electrician->health->comment}}@endif</td>
                                <td>
                                    @foreach($electrician->media as $media)
                                        <label for="download">({{$media->name}}</label> &nbsp;
                                        @if(in_array(strtolower($media->type),$extension))
                                            <a href="{{$media->url}}" target="_blank" class="hover-text">
                                                <i class="fa fa-eye"></i>
                                                <span class="tooltip-text" id="bottom">Visualiser</span>
                                            </a> &nbsp;
                                        @endif
                                        <a href="{{$media->url}}" download="{{$media->name.$media->type}}" class="hover-text">
                                            <i class="fa fa-download"></i>
                                            <span class="tooltip-text" id="bottom">Télécharger</span>
                                        </a> );
                                    @endforeach
                                </td>
                                <td>
                                    @if($electrician->current !== null)
                                        @foreach($electrician->current->media as $media)
                                            <label for="download">({{$media->name}}</label> &nbsp;
                                            @if(in_array(strtolower($media->type),$extension))
                                                <a href="{{$media->url}}" target="_blank" class="hover-text">
                                                    <i class="fa fa-eye"></i>
                                                    <span class="tooltip-text" id="bottom">Visualiser</span
                                                </a> &nbsp;
                                            @endif
                                            <a href="{{$media->url}}" download="{{$media->name.$media->type}}" class="hover-text">
                                                <i class="fa fa-download"></i>
                                                <span class="tooltip-text" id="bottom">Télécharger</span>
                                            </a> );
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if($electrician->sanction !== null)
                                        @foreach($electrician->sanction->media as $media)
                                            <label for="download">({{$media->name}}</label> &nbsp;
                                            @if(in_array(strtolower($media->type),$extension))
                                                <a href="{{$media->url}}" target="_blank" class="hover-text">
                                                    <span class="fa fa-eye"></span>
                                                    <span class="tooltip-text" id="bottom">Visualiser</span>
                                                </a> &nbsp;
                                            @endif
                                            <a href="{{$media->url}}" download="{{$media->name.$media->type}}" class="hover-text">
                                                <span class="fa fa-download"></span>
                                                <span class="tooltip-text" id="bottom">Télécharger</span>
                                            </a> );
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if($electrician->session->count() !== 0)
                                        @foreach($electrician->session[0]->session->media as $media)
                                            <label for="download">({{$media->name}}</label> &nbsp;
                                            @if(in_array(strtolower($media->type),$extension))
                                                <a href="{{$media->url}}" target="_blank" class="hover-text">
                                                    <span class="fa fa-eye"></span>
                                                    <span class="tooltip-text" id="bottom">Visualiser</span>
                                                </a> &nbsp;
                                            @endif
                                            <a href="{{$media->url}}" download="{{$media->name.$media->type}}" class="hover-text">
                                                <span class="fa fa-download"></span>
                                                <span class="tooltip-text" id="bottom">Télécharger</span>
                                            </a> );
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if($electrician->health !== null)
                                        @foreach($electrician->health->media as $media)
                                            <label for="download">({{$media->name}}</label> &nbsp;
                                            @if(in_array(strtolower($media->type),$extension))
                                                <a href="{{$media->url}}" target="_blank" class="hover-text">
                                                    <span class="fa fa-eye"></span>
                                                    <span class="tooltip-text" id="bottom">Visualiser</span>
                                                </a> &nbsp;
                                            @endif
                                            <a href="{{$media->url}}" download="{{$media->name.$media->type}}" class="hover-text">
                                                <span class="fa fa-download"></span>
                                                <span class="tooltip-text" id="bottom">Télécharger</span>
                                            </a> );
                                        @endforeach
                                    @endif
                                </td>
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
                <h4 class="text-uppercase panel-title font-bold m-b-0">
                    Mise à jour des habilitations de
                    <span id="title" style="color: darkred"></span>
                    <span id="habilitation" hidden="hidden" style="color: darkred"></span>
                </h4>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div id="select">
                        <habilitation-auth></habilitation-auth>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- DELETE MODAL -->
    <div id="RemoveModal" class="modal-block mfp-hide">
        <div class="panel panel-color panel-danger">
            <div class="panel-heading">
                <h4 class="text-uppercase panel-title font-bold m-b-0">
                    Mise à jour de décision de
                    <span id="titre" style="color: black"></span>
                    <span id="sanction" hidden="hidden" style="color: darkred"></span>
                </h4>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div id="app">
                        <sanction-auth></sanction-auth>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- DELETE MODAL -->
    <div id="UpdateModal" class="modal-block mfp-hide">
        <div class="panel panel-color panel-default">
            <div class="panel-heading" style="background-color: violet">
                <h4 class="text-uppercase panel-title font-bold m-b-0">
                    Mise à jour du Bilan Santé de
                    <span id="titlu" style="color: black"></span>
                    <span id="health" hidden="hidden" style="color: darkred"></span>
                </h4>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div id="second">
                        <health-auth></health-auth>
                    </div>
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
        //Action of add habilitation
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
        //Action of add sanction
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
        //Action of add Health
        (function ($) {

            'use strict';

            var EditableTable = {

                options: {
                    addButton: '#addToTable',
                    addStudentButton: '#updateStudentToTable',
                    table: '#datatable-editabl',
                    dialog: {
                        wrapper: '#dialog',
                        cancelButton: '#dialogCancel',
                        confirmButton: '#dialogConfirm',
                    },
                    UpdateModal: {
                        wrapper: '#UpdateModal',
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

                    //UpdateModal
                    this.UpdateModal = {};
                    this.UpdateModal.$wrapper = $(this.options.UpdateModal.wrapper);
                    this.UpdateModal.$cancel = $(this.options.UpdateModal.cancel);
                    this.UpdateModal.$confirm = $(this.options.UpdateModal.confirmButton);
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
                                src: _self.options.UpdateModal.wrapper,
                                type: 'inline'
                            },
                            preloader: false,
                            modal: true,
                            callbacks: {
                                change: function () {
                                    _self.UpdateModal.$confirm.on('click', function (e) {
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
                    this.UpdateModal.$cancel.on('click', function (e) {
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

        function habilitation(element){
            document.getElementById('title').innerHTML = element.matricule+" - "+element.name;
            document.getElementById('habilitation').innerHTML = element.id;
            document.getElementById('addStudentToTable').click();
        }

        function sanction(element){
            document.getElementById('titre').innerHTML = element.matricule+" - "+element.name;
            document.getElementById('sanction').innerHTML = element.id;
            document.getElementById('removeStudentToTable').click();
        }

        function sante(element){
            document.getElementById('titlu').innerHTML = element.matricule+" - "+element.name;
            document.getElementById('health').innerHTML = element.id;
            document.getElementById('updateStudentToTable').click();
        }

    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
    <link rel="stylesheet" href="/plugins/magnific-popup/dist/magnific-popup.css">
@endsection
@section('page-title')
    Tous les électriciens @if($type==="yes") <b style="color: lawngreen">HABILITES</b>
    @elseif($type==="no") <b style="color: red">NON HABILITES</b> @endif de la zone {{$user->town}}
@endsection