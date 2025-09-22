<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data"
                          @keydown="clearErrors($event.target.name)">
                        <div class="form-group">
                            <div class="col-md-10" style="margin-rigth: -30px;">
                                <div class="col-md-2">
                                    <label for="region">Region <span style="color: red">*</span></label>
                                    <select name="region" class="form-control" :disabled="regionDisable" required
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="dex">DEX <i>(localité)</i></label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="form.id_stateholder==1?false:true"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="depart">Départ</label>
                                    <vs-select
                                            placeholder="Recherche ..."
                                            class="selectExample"
                                            label-placeholder="Départ"
                                            autocomplete
                                            :required="form.id_stateholder==1?false:true"
                                            v-on:change="depart()"
                                            :disabled="departDisable"
                                            v-model="form.id_depart"
                                            width="100%"
                                    >
                                        <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.departs" />
                                    </vs-select>
                                </div>
                                <div class="col-md-3">
                                    <label for="base">Base</label>
                                    <vs-select
                                            placeholder="Recherche ..."
                                            class="selectExample"
                                            label-placeholder="Départ"
                                            autocomplete
                                            v-on:change="base()"
                                            :disabled="baseDisable"
                                            v-model="form.id_base"
                                            width="100%"
                                    >
                                        <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.bases" />
                                    </vs-select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="qte">Nbr localités <span style="color: red">*</span></label>
                                <input class="form-control" name="qte" v-model="form.qte" required
                                       type="number" min="1" step="1" placeholder="Qte">
                                <span class="help-block " v-if="form.errors.has('qte')">
                                                <strong>{{form.errors.get('qte')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Informations Administratives
                            </vs-divider>
                            <div class="col-md-2">
                                <label for="region_admin">Région Administrative <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="form.id_region === null" required
                                        v-on:change="region_admin()"  v-model="form.id_region_admin">
                                    <option v-if="items.region_admins.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.region_admins" :value="item.id">{{Upper(item.name)}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="departement">Département Administratif <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="adminDisable" required
                                        v-on:change="departement()"  v-model="form.id_departement">
                                    <option v-if="items.departements.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.departements" :value="item.id">{{Upper(item.name)}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="arrondissement">Arrondissement Administratif <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Arrondissement"
                                        autocomplete
                                        required
                                        v-on:change="arrondissement()"
                                        :disabled="adminDisable"
                                        v-model="form.id_arrondissement"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="Upper(item.name)" v-for="(item,index) in items.arrondissements" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="chief">Chef lieux ? <span style="color: red">*</span></label>
                                <select name="degat" class="form-control" v-model="form.chief" required>
                                    <option value="1">OUI</option>
                                    <option value="0" selected>NON</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="avg">AVG Conso (Kwh/an) <span style="color: red">*</span></label>
                                <input class="form-control" name="elagage" v-model="form.avg" min="0" required
                                       type="number" step="10" placeholder="En Kwh/an">
                                <span class="help-block " v-if="form.errors.has('avg')">
                                                <strong>{{form.errors.get('avg')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Informations Sur l'incident
                            </vs-divider>
                            <div class="col-md-4">
                                <label for="date_incident">Date incident <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date_incident" class="form-control" :max="now" 
                                           placeholder="dd/mm/yyyy" v-model="form.date_incident"
                                           id="datepicker-autoclose" required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date_incident')">
                                                    <strong>{{form.errors.has('date_incident')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="heure_incident">Heure incident</label>
                                <div class="input-group">
                                    <input type="time" name="heure_incident" class="form-control"
                                           v-model="form.heure_incident"
                                           id="timepicker-autoclose">
                                    <span class="help-block " v-if="form.errors.has('heure_incident')">
                                                    <strong>{{form.errors.has('heure_incident')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="lieu">Lieu du défaut</label>
                                <input class="form-control" name="lieu" v-model="form.lieu"
                                       type="text"
                                       placeholder="Lieu de l'incident">
                                <span class="help-block " v-if="form.errors.has('lieu')">
                                                <strong>{{form.errors.get('lieu')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-2">
                                <label for="reseau" style="color:red">Type de Réseau <span style="color: red">*</span></label>
                                <select name="reseau" style="background-color: orange" required class="form-control"
                                        v-model="form.id_reseau" v-on:change="reseau()">
                                    <option v-if="items.reseaux.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.reseaux" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Description de l'incident</label>
                                <textarea name="comment" class="form-control" id="comment" v-model="form.comment"
                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="cause">Cause <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Cause"
                                        autocomplete
                                        required
                                        v-model="form.id_cause"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.causes" />
                                </vs-select>
                            </div>
                            <div class="col-md-4">
                                <label for="degat">Dégât <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Dégâts"
                                        autocomplete
                                        required
                                        v-model="form.id_degat"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.degats" />
                                </vs-select>
                            </div>
                            <div class="col-md-5">
                                <label for="localite">Localité non alimentée<span style="color: red">*</span></label>
                                <input class="form-control" name="localite" v-model="form.localite"
                                       type="text" required
                                       placeholder="Séparez les localités par des point-virgules;">
                                <span class="help-block " v-if="form.errors.has('localite')">
                                                <strong>{{form.errors.get('localite')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Estimation sur les travaux
                            </vs-divider>
                            <div class="col-md-3">
                                <label for="moyen">Qui a fait le constat <span style="color: red">*</span></label>
                                <input class="form-control" name="moyen" v-model="form.moyen"
                                       type="text" required
                                       placeholder="Equipe d'Intervention">
                                <span class="help-block " v-if="form.errors.has('moyen')">
                                                <strong>{{form.errors.get('moyen')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-3">
                                <label for="date_probable">Date probable de remise</label>
                                <div class="input-group">
                                    <input type="date" name="date_probable" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.date_probable"
                                           id="datepicker-autoclose2">
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date_probable')">
                                                    <strong>{{form.errors.has('date_probable')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="temps">Temps estimatif</label>
                                <input class="form-control" name="temps" v-model="form.temps"
                                       type="number"
                                       placeholder="En jour">
                                <span class="help-block " v-if="form.errors.has('temps')">
                                                <strong>{{form.errors.get('temps')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-2">
                                <label for="elagage">Elagage <span style="color: red">*</span></label>
                                <input class="form-control" name="elagage" v-model="form.elagage"
                                       type="number" step="0.01" placeholder="En Km">
                                <span class="help-block " v-if="form.errors.has('elagage')">
                                                <strong>{{form.errors.get('elagage')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-2">
                                <label for="foyer" style="color:red">Nouvelle construction <span style="color: red">*</span></label>
                                <select style="background-color: orange" required name="foyer" class="form-control" v-model="form.new">
                                    <option value="1">OUI</option>
                                    <option value="0">NON</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Informations sur le réseau
                            </vs-divider>
                            <div class="col-md-2">
                                <label for="statut">Constructeur <span style="color: red">*</span></label>
                                <select name="statut" class="form-control" v-model="form.id_statut" required>
                                    <option v-if="items.statuts.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.statuts" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="statut">Tracking <span style="color: red">*</span></label>
                                <select name="stateholder" class="form-control" v-model="form.id_stateholder" required>
                                    <option v-if="items.stateholders.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.stateholders" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="abandon" style="color:red">Réseau abandonné <span style="color: red">*</span></label>
                                <select name="degat" style="background-color: orange" class="form-control" v-model="form.abandon">
                                    <option value="1">OUI</option>
                                    <option value="0" selected>NON</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="securite" style="color:red">Problème sécuritaire <span style="color: red">*</span></label>
                                <select name="degat" style="background-color: orange" class="form-control" v-model="form.securite">
                                    <option value="1">OUI</option>
                                    <option value="0" selected>NON</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="nombre">Nombre de transfo</label>
                                <input class="form-control" name="nombre" v-model="form.nombre"
                                       type="number"
                                       placeholder="Transformateurs">
                                <span class="help-block " v-if="form.errors.has('nombre')">
                                                <strong>{{form.errors.get('nombre')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-2">
                                <label for="client">Nombre de clients <span style="color: red">*</span></label>
                                <input class="form-control" name="nombre" v-model="form.client"
                                       type="number" required
                                       placeholder="NB Clients">
                                <span class="help-block " v-if="form.errors.has('client')">
                                                <strong>{{form.errors.get('client')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group" v-show="materiel !== 0">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Matériels nécessaires
                            </vs-divider>
                            <div :class="'col-md-'+(12/materiel)" v-show="this.items.cables.length !== 0">
                                <label for="poteau">Câble (Km), connectiques et accessoires</label>
                                <div class="row" v-for="(row,index) in form.cable">
                                    <div class="col-md-6">
                                        <select name="cable" class="form-control" v-model="row.id_cable">
                                            <option v-if="items.cables.length===0" value="" disabled>Aucune valeur</option>
                                            <option v-for="item in items.cables" :value="item.id">{{item.name}}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input class="form-control" :name="'nombre'+index" v-model="row.nombre"
                                               type="number" placeholder="Qte" min="0">
                                        <span class="help-block " v-if="form.errors.has('nombre'+index)">
                                                <strong>{{form.errors.get('nombre'+index)}}</strong>
                                            </span>
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addCable" v-show="index == 0"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removeCable" v-show="index == 1"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                            <div :class="'col-md-'+(12/materiel)" v-show="this.items.poteaux.length !== 0">
                                <label for="poteau">Traverse bois</label>
                                <div class="row" v-for="(row,index) in form.poteau">
                                    <div class="col-md-6">
                                        <select name="poteau" class="form-control" v-model="row.id_poteau">
                                            <option v-if="items.poteaux.length===0" value="" disabled>Aucune valeur</option>
                                            <option v-for="item in items.poteaux" :value="item.id">{{item.name}}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input class="form-control" :name="'nombre'+index" v-model="row.nombre"
                                               type="number" placeholder="Qte" min="0">
                                        <span class="help-block " v-if="form.errors.has('nombre'+index)">
                                                <strong>{{form.errors.get('nombre'+index)}}</strong>
                                            </span>
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addPoteau" v-show="index == 0"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removePoteau" v-show="index == 1"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                            <div :class="'col-md-'+(12/materiel)" v-show="this.items.transfos.length !== 0">
                                <label for="poteau">Transformateur</label>
                                <div class="row" v-for="(row,index) in form.transfo">
                                    <div class="col-md-6">
                                        <select name="poteau" class="form-control" v-model="row.id_transfo">
                                            <option v-if="items.transfos.length==0" value="" disabled>Aucune valeur</option>
                                            <option v-for="item in items.transfos" :value="item.id">{{item.name}}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input class="form-control" :name="'nombre'+index" v-model="row.nombre"
                                               type="number" placeholder="Qte" min="0">
                                        <span class="help-block " v-if="form.errors.has('nombre'+index)">
                                                <strong>{{form.errors.get('nombre'+index)}}</strong>
                                            </span>
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addTransfo" v-show="index == 0"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removeTransfo" v-show="index == 1"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                            <div :class="'col-md-'+(12/materiel)" v-show="this.items.isolateurs.length !== 0">
                                <label for="poteau">Armements <i>(Isolateur)</i></label>
                                <div class="row" v-for="(row,index) in form.isolateur">
                                    <div class="col-md-6">
                                        <select name="isolateur" class="form-control" v-model="row.id_isolateur">
                                            <option v-if="items.isolateurs.length==0" value="" disabled>Aucune valeur</option>
                                            <option v-for="item in items.isolateurs" :value="item.id">{{item.name}}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input class="form-control" :name="'nombre'+index" v-model="row.nombre"
                                               type="number" placeholder="Qte" min="0">
                                        <span class="help-block " v-if="form.errors.has('nombre'+index)">
                                                <strong>{{form.errors.get('nombre'+index)}}</strong>
                                            </span>
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addIsolateur" v-show="index == 0"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removeIsolateur" v-show="index == 1"
                                         style=" float: right; text-align: center; margin-left: -10px;
                                         font-size: 10px!important;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                        </div>
                        <br v-show="materiel === 0">
                        <div class="form-group" v-if="form.id_stateholder===1">
                            <div class="col-md-7">
                                <vs-divider position="center" style="margin-top: -25px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                    Pièces jointes (documents, photos, etc ...)
                                </vs-divider>
                                <label for="support">Pièces jointes (documents, photos, etc...)</label>
                                <div class="row" v-for="(row,index) in form.media">
                                    <div class="col-md-6">
                                        <input :name="'name-'+index" type="text" :placeholder="'Nom du support N°'+(index+1)"
                                               class="form-control" v-model="row.name">
                                        <span class="help-block " v-if="form.errors.has('name-'+index)">
                                                <strong>{{form.errors.get('name-'+index)}}</strong>
                                            </span>
                                    </div>

                                    <div class="col-md-4">
                                        <input :name="'file-'+index" :id="'file-'+index" type="file" v-on:input="file(index)"
                                               required class="form-control" :ref="row.file">
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addFile" v-show="index == 0"
                                         style=" float: left; text-align: center;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removeFile" v-show="index == 1"
                                         style=" float: left; text-align: center;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <vs-divider position="center" style="margin-top: -25px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                    Référence MINEE
                                </vs-divider>
                                <label for="temps">Référence Tracking <span style="color: red">*</span></label>
                                <input class="form-control" name="temps" v-model="form.ref"
                                       type="text" required placeholder="exp: 0000xxxx/19/MINEE/SG/DEL">
                                <span class="help-block " v-if="form.errors.has('ref')">
                                        <strong>{{form.errors.get('ref')}}</strong>
                                    </span>
                            </div>
                        </div>
                        <div class="form-group" v-else>
                            <div class="col-md-12">
                                <vs-divider position="center" style="margin-top: -25px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                    Pièces jointes (documents, photos, etc ...)
                                </vs-divider>
                                <label for="support">Pièces jointes (documents, photos, etc...)</label>
                                <div class="row" v-for="(row,index) in form.media">
                                    <div class="col-md-6">
                                        <input :name="'name-'+index" type="text" :placeholder="'Nom du support N°'+(index+1)"
                                               class="form-control" v-model="row.name">
                                        <span class="help-block " v-if="form.errors.has('name-'+index)">
                                                <strong>{{form.errors.get('name-'+index)}}</strong>
                                            </span>
                                    </div>
                                    <div class="col-md-5">
                                        <input :name="'file-'+index" :id="'file-'+index" type="file" v-on:input="file(index)"
                                               class="form-control" :ref="row.file">
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addFile" v-show="index == 0"
                                         style=" float: left; text-align: center;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removeFile" v-show="index == 1"
                                         style=" float: left; text-align: center;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12">
                                <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light"
                                        type="submit" :disabled="form.errors.any()">
                                    <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                    Créer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import Form from 'acacha-forms'

    export default {
        name: "login",
        data() {
            return {
                form: new Form({ 'id_region': null, 'id_dex': null,'id_depart':null, 'id_base':null,'id_region_admin':null,
                    'id_departement':null, 'id_arrondissement':null, 'qte':null,'chief':null, 'avg':null,
                    'date_incident':null,'heure_incident':null,'lieu':null,'id_cause':null,'id_degat':null,'localite':null,
                    'moyen':null,'date_probable':null,'nombre':null,'id_statut':2,'abandon':0,'securite':0,'temps':null,
                    'poteau':[{'id_poteau':null,'nombre':null}],'transfo':[{'id_transfo':null,'nombre':null}],
                    'cable':[{'id_cable':null,'nombre':null}],'id_reseau':1,'client':null,'elagage':0,'id_stateholder':5,
                    'isolateur':[{'id_isolateur':null,'nombre':null}],'media':[{'name':null,'file':null,'extension':null}],
                    'comment':null,'ref':null,'new':0}),

                items:null,
                tmp:null,
                user:null,
                materiel:4,
                now:null,
                regionDisable:false,
                dexDisable:false,
                departDisable:false,
                baseDisable:false,
                adminDisable:true,
            }
        },
        beforeMount(){
            axios.get('/incident/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                    this.reseau();
                    if(this.find(this.user.role,'region-incident')) {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.user.town){
                                this.form.id_region = region;
                                this.items.dexes = this.form.id_region.dex;
                                this.items.departs = this.form.id_region.depart;
                                this.items.bases = this.form.id_region.base;
                                this.form.id_region = this.form.id_region.id;
                                this.region();
                                return;
                            }
                        });
                        this.regionDisable = true;
                    }
                    if(this.find(this.user.role,'dex-incident')) {
                        this.items.dexes.forEach(dex =>{
                            if(dex.name === this.user.town){
                                this.form.id_dex = dex;
                                this.form.id_region = this.form.id_dex.region.id;
                                this.items.departs = this.form.id_dex.depart;
                                this.items.bases = this.form.id_dex.base;
                                this.form.id_dex = this.form.id_dex.id;
                                this.dex();
                                return;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                    }
                    if(this.find(this.user.role,'depart-incident')) {
                        this.items.departs.forEach(depart =>{
                            if(depart.name === this.user.town){
                                this.form.id_depart = depart;
                                this.form.id_region = this.form.id_depart.region.id;
                                this.form.id_dex = this.form.id_depart.dex.id;
                                this.items.bases = this.form.id_depart.base;
                                this.form.id_depart = this.form.id_depart.id;
                                this.depart();
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                        this.departDisable = true;
                    }
                    if(this.find(this.user.role,'base-incident')) {
                        this.items.bases.forEach(base => {
                            if (base.name === this.user.town) {
                                this.form.id_base = base;
                                this.form.id_region = this.form.id_depart.region.id;
                                this.form.id_dex = this.form.id_depart.dex.id;
                                this.form.id_depart = this.form.id_depart.depart.id;
                                this.base();
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                        this.departDisable = true;
                        this.baseDisable = true;
                    };
                    this.now = this.getFormatDate(new Date());
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                if(this.form.id_dex === null || this.form.id_dex === undefined) this.form.id_dex = 1;
                if(this.form.id_depart === null || this.form.id_depart === undefined) this.form.id_depart = 1;
                if(this.form.id_base === null || this.form.id_base === undefined) this.form.id_base = 1;
                this.form.post('/incident/create')
                    .then(resp =>{
                        if(this.form.id_stateholder === 1) alert('Incident enregistré');
                        else
                            window.location.replace('/incident/list');
                    })
                    .catch(err =>{
                        if (err.response.status === 413) {
                            alert('Fichier supérieur à 7 Mo');
                        }
                        if (err.response.status === 500) {
                            alert('Les mails de notifications n\'ont pas pu être envoyé');
                        }
                    })
            },
            clearErrors(name) {
                if (name === 'password') {
                    this.form.errors.clear('password')

                }
                this.form.errors.clear('matricule')
            },
            filtre(tab, ref){
                let result = [];
                tab.forEach(item =>{
                    if(ref.find(function(element){
                        return element.id === this;
                    },item.id) !== undefined) result.push(item);
                });
                return result;
            },
            element(id,tab){
                let result;
                tab.forEach(item =>{
                    if(item.id === id) return result = item;
                });
                return result;
            },
            region_admin(){
                this.form.id_departement = null;
                this.form.id_arrondissement = null;
                this.adminDisable = false;
                let tmp = this.element(this.form.id_region_admin,this.tmp.region_admins);
                this.items.departements = tmp.departement;
                this.items.arrondissements = tmp.arrondissement;
            },
            departement(){
                this.form.id_arrondissement = null;
                let tmp = this.element(this.form.id_departement,this.tmp.departements);
                this.items.arrondissements = tmp.arrondissement;
            },
            arrondissement(){
                let tmp = this.element(this.form.id_arrondissement,this.tmp.arrondissements);
                this.form.id_departement = tmp.departement.id;
            },
            region(){
                this.form.id_dex = null;
                this.form.id_depart = null;
                this.form.id_base = null;
                this.form.id_region_admin = null;
                this.form.id_departement = null;
                this.form.id_arrondissement = null;
                this.adminDisable = true;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.departs = tmp.depart;
                this.items.bases = tmp.base;
                this.items.region_admins = tmp.region_admin;
            },
            dex(){
                this.form.id_depart = null;
                this.form.id_base = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.departs = tmp.depart;
                this.items.bases = tmp.base;
                tmp = this.element(tmp.region.id,this.tmp.regions);
                this.items.region_admins = tmp.region_admin;
            },
            depart(){
                let tmp = this.element(this.form.id_depart,this.tmp.departs);
                // this.form.id_base = null;
                this.form.id_dex = tmp.dex.id;
                this.form.id_region = tmp.region.id;
                //Les bases techniques
                tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.items.bases = tmp.base;
                //Région administrative
                tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.region_admins = tmp.region_admin;
            },
            base(){
                let tmp = this.element(this.form.id_base,this.tmp.bases);
                // this.form.id_depart = tmp.depart.id;
                this.form.id_dex = tmp.dex.id;
                this.form.id_region = tmp.region.id;
                //Les départs
                tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.items.departs = tmp.depart;
                //Régions administrative
                tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.region_admins = tmp.region_admin;
            },
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
            },
            addPoteau(){
                this.form.poteau.push({'id_poteau':null,'nombre':null});
            },
            addTransfo(){
                this.form.transfo.push({'id_transfo':null,'nombre':null});
            },
            addIsolateur(){
                this.form.isolateur.push({'id_isolateur':null,'nombre':null});
            },
            addCable(){
                this.form.cable.push({'id_cable':null,'nombre':null});
            },
            addFile(){
                this.form.media.push({'name':null,'file':null,'extension':null});
            },
            removePoteau(){
                this.form.poteau.pop();
            },
            Upper(text){
                return text.toUpperCase();
            },
            removeTransfo(){
                this.form.transfo.pop();
            },
            removeIsolateur(){
                this.form.isolateur.pop();
            },
            removeCable(){
                this.form.cable.pop();
            },
            removeFile(){
                this.form.media.pop();
            },
            file(index){
                $('#file-'+index).change(e =>{
                    var fileReader = new FileReader();
                    var split = e.target.files[0].name.split('.');
                    this.form.media[index].extension = split[split.length-1];
                    fileReader.readAsDataURL(e.target.files[0]);
                    fileReader.onload = (e)=>{
                        if(e.total/(Math.pow(1024,2))>=7.5) alert('Le fichier est volumineux');
                        else this.form.media[index].file = e.target.result;
                    }

                });
            },
            getFormatDate(date){
                let finish;
                finish = date.getFullYear()+'-';
                if(date.getMonth()+1<10) finish += '0'+(date.getMonth()+1)+'-';
                else finish += (date.getMonth()+1)+'-';
                if(date.getDate()<10) finish += '0'+date.getDate();
                else finish += date.getDate();
                return finish;
            },
            reseau(){
                let tmp = this.element(this.form.id_reseau,this.tmp.reseaux);
                this.items.cables = tmp.cable;
                this.items.poteaux = tmp.poteau;
                this.items.transfos = tmp.transfo;
                this.items.isolateurs = tmp.isolateur;
                this.form.cable = [{'id_cable':null,'nombre':null}];
                this.form.poteau = [{'id_poteau':null,'nombre':null}];
                this.form.transfo = [{'id_transfo':null,'nombre':null}];
                this.form.isolateur = [{'id_isolateur':null,'nombre':null}];
                this.responsive();
            },
            responsive(){
                this.materiel = 4;
                if(this.items.cables.length === 0) this.materiel--;
                if(this.items.poteaux.length === 0) this.materiel--;
                if(this.items.transfos.length === 0) this.materiel--;
                if(this.items.isolateurs.length === 0) this.materiel--;
            }
        }
    }
</script>

<style scoped>

</style>