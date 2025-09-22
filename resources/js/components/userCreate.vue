<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom"
                                       id="nameTeacherAdding">
                                <span class="help-block " v-if="form.errors.has('name')">
                                                <strong>{{form.errors.get('name')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" placeholder="Matricule" name="matricule" v-model="form.matricule"
                                       id="matriculeAdding" required>
                            </div>
                            <span class="help-block " v-if="form.errors.has('matricule')">
                                                <strong>{{form.errors.get('matricule')}}</strong>
                                            </span>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="email" name="email" placeholder="exemple@camlight.cm"
                                       id="mailTeacherAdding" v-model="form.email" required>
                                <span class="help-block " v-if="form.errors.has('email')">
                                                <strong>{{form.errors.get('email')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row" style="margin-left:20px;">
                                <div class="col-md-6">
                                    Module des Tâches : &nbsp;
                                    <input type="checkbox" v-model="form.task.module">
                                </div>
                                <div class="col-md-6">
                                    Module de DMIR : &nbsp;
                                    <input type="checkbox" v-model="form.incident.module">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row" style="margin-left:20px;">
                                <div class="col-md-6">
                                    Module de Contrôle PNT : &nbsp;
                                    <input type="checkbox" v-model="form.freak.module">
                                </div>
                                <div class="col-md-6">
                                    Module de Programme 1-5 : &nbsp;
                                    <input type="checkbox" v-model="form.program.module">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row" style="margin-left:20px;">
                                <div class="col-md-6">
                                    Module des Grands Comptes : &nbsp;
                                    <input type="checkbox" v-model="form.gc.module">
                                </div>
                                <div class="col-md-6">
                                    Module des Approvisionnements : &nbsp;
                                    <input type="checkbox" v-model="form.supply.module">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row" style="margin-left:20px;">
                                <div class="col-md-6">
                                    Module de Monitoring : &nbsp;
                                    <input type="checkbox" v-model="form.monitoring.module">
                                </div>
                                <div class="col-md-6">
                                    Module de Customer : &nbsp;
                                    <input type="checkbox" v-model="form.customer.module">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row" style="margin-left:20px;">
                                <div class="col-md-6">
                                    Module de Dispatching : &nbsp;
                                    <input type="checkbox" v-model="form.dispatch.module">
                                </div>
                                <div class="col-md-6">
                                    Module de Feeder : &nbsp;
                                    <input type="checkbox" v-model="form.feeder.module">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row" style="margin-left:20px;">
                                <div class="col-md-6">
                                    Module d'Habilitation : &nbsp;
                                    <input type="checkbox" v-model="form.auth.module">
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.task.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-11">
                                    <div class="col-xs-6">
                                        <label class="col-xs-5 control-label">Hab Tâche</label>
                                        <div class="col-xs-7">
                                            <select class="form-control" v-on:change="roleIncident()"
                                                    v-model="form.task.role.hab" :required="form.task.module">
                                                <option value="nation" :disabled="nationDisable">Nationale</option>
                                                <option value="region" :disabled="regionDisable">Regionale</option>
                                                <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                                <option value="agence" :disabled="agenceDisable">Agence</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-6">
                                        <label class="col-xs-5 control-label" style="margin-left:0px;">Role Tâche</label>
                                        <div class="col-xs-7" style="margin-right: -30px;">
                                            <select class="form-control"
                                                    v-model="form.task.role.type" :required="form.task.module">
                                                <option value="alone">Simple</option>
                                                <option value="team">Manager</option>
                                                <option value="admin">Administrateur</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-1">
                                    <input type="checkbox" v-model="form.annex">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="profond>=2.5">
                                    <label for="agence">Agence</label>
                                    <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                            v-on:change="agence()" v-model="form.id_agence">
                                        <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.agences" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12" v-if="form.annex">
                                    <label for="annexe">Sous Modules <span style="color: red">*</span></label>
                                    <vs-select
                                            placeholder="Recherche ..."
                                            class="selectExample"
                                            label-placeholder="Modules"
                                            autocomplete
                                            :required="annexe"
                                            multiple
                                            v-model="form.task.role.annex"
                                            width="100%"
                                    >
                                        <vs-select-item :key="1" value="billing" text="Active Pending Billing"/>
                                        <vs-select-item :key="2" value="new" text="Branchements"/>
                                    </vs-select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.incident.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Hab DMIR</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.incident.role.hab" :required="form.incident.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Role DMIR</label>
                                    <div class="col-xs-7">
                                        <select class="form-control"
                                                v-model="form.incident.role.type" :required="form.incident.module">
                                            <option value="read">En lecture</option>
                                            <option value="write">En écriture</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-3" v-if="profond>=3">
                                    <label for="depart">Département</label>
                                    <select name="depart" class="form-control" :disabled="departDisable" :required="profond>=2?true:false"
                                            v-on:change="depart()" v-model="form.id_depart">
                                        <option v-if="items.departs.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.departs" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-3" v-if="profond>=4">
                                    <label for="base">Base</label>
                                    <select name="base" class="form-control" :disabled="baseDisable" :required="profond>=3?true:false"
                                            v-on:change="base()" v-model="form.id_base">
                                        <option v-if="items.bases.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.bases" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.rh.module">
                            <div class="form-group" style="margin-top: 10px;">
                                <div class="col-xs-12">
                                    <label class="col-xs-2 control-label">Hab RH</label>
                                    <div class="col-xs-10">
                                        <select class="form-control"
                                                v-model="form.rh.role" :required="form.rh.module">
                                            <option value="nation">Ressource humaine</option>
                                            <option value="region">Regionale</option>
                                            <option value="user">Utilisateur</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.freak.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Hab Fraude</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.freak.role.hab" :required="form.freak.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                            <option value="agence" :disabled="agenceDisable">Agence</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Role Fraude</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-model="form.freak.role.type"  v-on:change="habFreak()"
                                                :required="form.freak.module">
                                            <option value="read">Lecture</option>
                                            <option value="information">Terrain</option>
                                            <!--option value="facturation">Facturation</option-->
                                            <option value="admin">Administratif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="profond>=2.5">
                                    <label for="agence">Agence</label>
                                    <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                            v-on:change="agence()" v-model="form.id_agence">
                                        <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.agences" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="form.freak.role.type === 'information'">
                                    <label for="equipe">Equipe</label>
                                    <vs-select
                                            placeholder="Recherche ..."
                                            class="selectExample"
                                            label-placeholder="Equipe"
                                            autocomplete
                                            :required="form.freak.role.type === 'information'?true:false"
                                            v-model="form.freak.role.id_equipe"
                                            width="100%"
                                    >
                                        <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.equipes" />
                                    </vs-select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.program.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Hab Program</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.program.role.hab" :required="form.program.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Role Program</label>
                                    <div class="col-xs-7">
                                        <select class="form-control"
                                                v-model="form.program.role.type" :required="form.program.module">
                                            <option value="read">En lecture</option>
                                            <option value="write">En écriture</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.gc.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Hab GC</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.gc.role.hab" :required="form.gc.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                            <option value="agence" :disabled="agenceDisable">Agence</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Role GC</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleGC"
                                                v-model="form.gc.role.type" :required="form.gc.module">
                                            <option value="tech">Technicien</option>
                                            <option value="manager">Manager</option>
                                            <option value="admin">Responsable</option>
                                            <option value="kam">KAM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="profond>=2.5">
                                    <label for="agence">Agence</label>
                                    <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                            v-on:change="agence()" v-model="form.id_agence">
                                        <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.agences" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-8" v-if="form.gc.role.type === 'kam'">
                                    <label for="equipe">Gestionnaire (s)<span style="color: red">*</span></label>
                                    <vs-select
                                            placeholder="Recherche ..."
                                            class="selectExample"
                                            label-placeholder="Gestionnaire"
                                            autocomplete
                                            :required="form.gc.role.type === 'kam'?true:false"
                                            multiple
                                            v-model="form.gc.role.id_kam"
                                            width="100%"
                                    >
                                        <vs-select-item :key="index" :value="item.name" :text="item.name" v-for="(item,index) in items.gestions" />
                                    </vs-select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.supply.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Hab Appro</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.supply.role.hab" :required="form.supply.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Role Appro</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleSupply"
                                                v-model="form.supply.role.type" :required="form.supply.module">
                                            <option value="read">Lecture</option>
                                            <option value="initiator">Requestor</option>
                                            <option value="buyer">Acheteur</option>
                                            <option value="dispach">Manager</option>
                                            <option value="leader">Leader</option>
                                            <option value="controller">Administrateur</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="form.supply.role.type === 'initiator'">
                                    <label for="direction">direction (s) <span style="color: red">*</span></label>
                                    <vs-select
                                            placeholder="Recherche ..."
                                            class="selectExample"
                                            label-placeholder="Direction"
                                            autocomplete
                                            :required="form.supply.role.type === 'initiator'?true:false"
                                            multiple
                                            v-model="form.supply.role.id_direction"
                                            width="100%"
                                    >
                                        <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.directions" />
                                    </vs-select>
                                </div>
                                <div class="col-md-8" v-if="form.supply.role.type === 'buyer' || form.supply.role.type === 'leader'">
                                    <label for="buyer">Acheteur (s) <span style="color: red">*</span></label>
                                    <vs-select
                                            placeholder="Recherche ..."
                                            class="selectExample"
                                            label-placeholder="Buyer"
                                            autocomplete
                                            :required="form.supply.role.type === 'buyer' || form.supply.role.type === 'leader' ?true:false"
                                            multiple
                                            v-model="form.supply.role.id_buyer"
                                            width="100%"
                                    >
                                        <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.buyers" />
                                    </vs-select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.monitoring.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Hab Monitoring</label>
                                    <div class="col-xs-6">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.monitoring.role.hab" :required="form.monitoring.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                            <option value="agence" :disabled="agenceDisable">Agence</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Role Monitoring</label>
                                    <div class="col-xs-6">
                                        <select class="form-control"
                                                v-model="form.monitoring.role.type" :required="form.monitoring.module">
                                            <option value="read" selected>En lecture</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="profond>=2.5">
                                    <label for="agence">Agence</label>
                                    <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                            v-on:change="agence()" v-model="form.id_agence">
                                        <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.agences" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.customer.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Hab Customer</label>
                                    <div class="col-xs-6">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.customer.role.hab" :required="form.customer.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                            <option value="agence" :disabled="agenceDisable">Agence</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Role customer</label>
                                    <div class="col-xs-6">
                                        <select class="form-control"
                                                v-model="form.customer.role.type" :required="form.customer.module">
                                            <option value="read" selected>En lecture</option>
                                            <option value="write">En écriture</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="profond>=2.5">
                                    <label for="agence">Agence</label>
                                    <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                            v-on:change="agence()" v-model="form.id_agence">
                                        <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.agences" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.cut.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Hab CutOff</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.cut.role.hab" :required="form.cut.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                            <option value="agence" :disabled="agenceDisable">Agence</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Role CutOff</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleCut"
                                                v-model="form.cut.role.type" :required="form.cut.module">
                                            <option value="dispatch">Assignation</option>
                                            <option value="particular">Particulier</option>
                                            <option value="simple">Simple</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="profond>=2.5">
                                    <label for="agence">Agence</label>
                                    <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                            v-on:change="agence()" v-model="form.id_agence">
                                        <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.agences" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.dispatch.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Hab Dispatching</label>
                                    <div class="col-xs-6">
                                        <select class="form-control" v-on:change="roleDispatch()"
                                                v-model="form.dispatch.role.hab" :required="form.dispatch.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                            <option value="agence" :disabled="agenceDisable">Agence</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Role Dispatching</label>
                                    <div class="col-xs-6">
                                        <select class="form-control"  v-on:change="roleDispatch()"
                                                v-model="form.dispatch.role.type" :required="form.dispatch.module">
                                            <option value="read" selected>En lecture</option>
                                            <option value="chief" selected>Assignateur</option>
                                            <option value="schedule" selected>Ordonnanceur</option>
                                            <option value="staff" selected>Staff</option>
                                            <option value="admin" selected>Administration</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-5" v-if="profond>=2.5">
                                    <label for="agence">Agence</label>
                                    <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                            v-on:change="agence()" v-model="form.id_agence">
                                        <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.agences" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.feeder.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Hab Feeder</label>
                                    <div class="col-xs-6">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.feeder.role.hab" :required="form.feeder.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-6 control-label">Role Feeder</label>
                                    <div class="col-xs-6">
                                        <select class="form-control"
                                                v-model="form.feeder.role.type" :required="form.feeder.module">
                                            <option value="read" selected>En Lecture</option>
                                            <option value="write" selected>En Ecriture</option>
                                            <option value="admin" selected>Administration</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="border-top-style:ridge;" v-show="form.auth.module">
                            <div class="form-group" style="margin-top: 10px">
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Zone Auth</label>
                                    <div class="col-xs-7">
                                        <select class="form-control" v-on:change="roleIncident()"
                                                v-model="form.auth.role.hab" :required="form.auth.module">
                                            <option value="nation" :disabled="nationDisable">Nationale</option>
                                            <option value="region" :disabled="regionDisable">Regionale</option>
                                            <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <label class="col-xs-5 control-label">Role Auth</label>
                                    <div class="col-xs-7">
                                        <select class="form-control"
                                                v-model="form.auth.role.type" :required="form.auth.module">
                                            <option value="read">En lecture</option>
                                            <option value="write">En écriture</option>
                                            <option value="config">En configuration</option>
                                            <option value="admin">Administratif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3" v-if="profond>=1">
                                    <label for="region">Region</label>
                                    <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                            v-on:change="region()" v-model="form.id_region">
                                        <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.regions" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                                <div class="col-md-4" v-if="profond>=2">
                                    <label for="dex">DEC</label>
                                    <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                            v-on:change="dex()" v-model="form.id_dex">
                                        <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                        <option v-for="item in items.dexes" :value="item.name">{{item.name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <button class="btn btn-custom btn-bordred" style="display: inline"
                                    id="confirmStudentMemberButton" type="submit" :disabled="form.errors.any()">
                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                Ajouter
                            </button>
                            &nbsp; &nbsp;&nbsp;&nbsp;
                            <button id="cancelStudent" class="btn btn-default waves-effect" style="display: inline">
                                Annuler
                            </button>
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
                form: new Form({ 'id_region': null, 'id_dex': null,'id_depart':null, 'id_base':null,'id_agence':null,'annex':false,
                    'incident':{'module':false,'role':{'hab':null,'type':null}},'rh':{'module':false,'role':null},
                    'freak':{'module':false,'role':{'hab':null,'type':null,'id_equipe':null}},
                    'program':{'module':false,'role':{'hab':null,'type':null}},
                    'gc':{'module':false,'role':{'hab':null,'type':null,'id_kam':[]}},
                    'supply':{'module':false,'role':{'hab':null,'type':null,'id_buyer':[],'id_direction':[]}},
                    'cut':{'module':false,'role':{'hab':null,'type':null}},
                    'task':{'module':false,'role':{'hab':null,'type':null,'annex':[]}},
                    'monitoring':{'module':false,'role':{'hab':null,'type':null}},
                    'dispatch':{'module':false,'role':{'hab':null,'type':null}},
                    'customer':{'module':false,'role':{'hab':null,'type':null}},
                    'feeder':{'module':false,'role':{'hab':null,'type':null}},
                    'auth':{'module':false,'role':{'hab':null,'type':null}},
                    'name':null,'matricule':null,'email':null,'town':null}),
                items:null,
                tmp:null,
                user:null,
                nationDisable:false,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
                departDisable:false,
                baseDisable:false,
                profond:0,
            }
        },
        beforeMount(){
            axios.get('/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                if(this.verif())
                    return alert('Bien vouloir lui assigner un module');
                if(this.profond ===1) this.form.town = this.form.id_region;
                else if(this.profond ===2) this.form.town = this.form.id_dex;
                else if(this.profond ===2.5) this.form.town = this.form.id_agence;
                else if(this.profond ===3) this.form.town = this.form.id_depart;
                else if(this.profond ===4) this.form.town = this.form.id_base;
                else this.form.town = 'CAMEROUN';
                console.clear();
                this.form.post('/users')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500){
                            alert('Problème de réseau internet, le mail n\'a pas été envoyé');
                            //window.location.reload(true);
                        }
                        console.log(err);
                    })
            },
            verif(){
                if(!this.form.rh.module && !this.form.incident.module && !this.form.freak.module &&
                    !this.form.program.module && !this.form.gc.module && !this.form.cut.module &&
                    !this.form.task.module && !this.form.supply.module && !this.form.monitoring.module &&
                    !this.form.customer.module && !this.form.dispatch.module && !this.form.feeder.module &&
                    !this.form.auth.module) return true;
                else return false;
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
                    if(item.name === id) return result = item;
                });
                return result;
            },
            region(){
                this.form.id_dex = null;
                this.form.id_agence = null;
                this.form.id_depart = null;
                this.form.id_base = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.agences = tmp.agence;
                this.items.departs = tmp.depart;
                this.items.bases = tmp.base;
            },
            dex(){
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_agence = null;
                this.form.id_depart = null;
                this.form.id_base = null;
                this.items.agences = tmp.agence;
                this.items.departs = tmp.depart;
                this.items.bases = tmp.base;
                this.form.id_region = tmp.region.name;
            },
            agence(){
                let tmp = this.element(this.form.id_agence,this.tmp.agences);
                this.form.id_region = tmp.region.name;
                this.form.id_dex = tmp.dex.name;
            },
            depart(){
                let tmp = this.element(this.form.id_depart,this.tmp.departs);
                this.form.id_base = null;
                this.form.id_dex = tmp.dex.name;
                this.form.id_region = tmp.region.name;
                this.items.bases = tmp.base;
            },
            base(){
                let tmp = this.element(this.form.id_base,this.tmp.bases);
                this.form.id_depart = tmp.depart.name;
                this.form.id_dex = tmp.dex.name;
                this.form.id_region = tmp.region.name;
            },
            habFreak(){
                if(this.form.freak.module && this.form.freak.role.type==='read')this.form.freak.role.hab = 'agence';
                this.roleIncident();
            },
            roleIncident(){
                if(this.form.gc.module)
                    if(this.form.gc.role.hab !== 'nation' && this.form.gc.role.type === 'kam')this.form.gc.role.hab = 'nation';
                if(this.habilitation('nation'))this.profond = 0;
                if(this.habilitation('region'))this.profond = 1;
                if(this.habilitation('dex'))this.profond = 2;
                if(this.habilitation('agence')){
                    this.profond = 2.5;
                    if(this.form.freak.module)this.form.freak.role.type = 'read';
                }
                if(this.habilitation('depart'))this.profond = 3;
                if(this.habilitation('base'))this.profond = 4;
            },
            habilitation(text){
                if(this.form.task.role.hab === text) return true;
                if(this.form.incident.role.hab === text) return true;
                if(this.form.freak.role.hab === text) return true;
                if(this.form.program.role.hab === text) return true;
                if(this.form.gc.role.hab === text) return true;
                if(this.form.supply.role.hab === text) return true;
                if(this.form.monitoring.role.hab === text) return true;
                if(this.form.customer.role.hab === text) return true;
                if(this.form.cut.role.hab === text) return true;
                if(this.form.dispatch.role.hab === text) return true;
                if(this.form.feeder.role.hab === text) return true;
                if(this.form.auth.role.hab === text) return true;
                return false;
            },
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
            },
            roleGC(){
                if(this.form.gc.role.type === 'kam'){
                    this.form.gc.role.hab = 'nation';
                    this.form.gc.role.id_kam = [];
                }
                else if(this.form.gc.role.type === 'tech')this.form.gc.role.hab = 'agence';
                this.roleIncident();
            },
            roleSupply(){
                if(this.form.supply.role.type === 'initiator'){
                    this.form.supply.role.id_direction = [];
                }
                else if(this.form.supply.role.type === 'leader'){
                    this.form.supply.role.hab = 'nation';
                    this.form.supply.role.id_buyer = [];
                }
                else if(this.form.supply.role.type === 'buyer'){
                    this.form.supply.role.hab = 'nation';
                    this.form.supply.role.id_buyer = [];
                }
                else if(this.form.supply.role.type === 'dispach')this.form.supply.role.hab = 'nation';
                this.roleIncident();
            },
            roleDispatch(){
                if(this.form.dispatch.role.type === 'chief')this.form.dispatch.role.hab = 'agence';
                this.roleIncident();
            },
            roleCut(){
                if(this.form.cut.role.type === 'dispatch')this.form.cut.role.hab = 'agence';
                this.roleIncident();
            },
        }
    }
</script>

<style scoped>

</style>