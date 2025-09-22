<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="agence">DEC <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="DEC"
                                        autocomplete
                                        :disabled="dexDisable"
                                        v-on:change="dex()"
                                        required
                                        v-model="form.id_dex"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.dexes" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="region_client">Region client <span style="color: red">*</span></label>
                                <select :style="client==='true'?'background-color: #ffabd2':'background-color: none'" name="region_client"
                                        v-on:click="click = true" v-on:change="onchange()"
                                        class="form-control" required v-model="form.id_region_client">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="service_no">Numéro de contrat <i v-if="search" style="color:blue" class="fa fa-refresh fa-spin"></i>
                                    <span style="color:red" v-show="exit">
                                    (contrat inexistant)</span></label>
                                <input type="text" name="service_no" class="form-control" maxlength="9" minlength='9' id="service_no"
                                       v-model="form.service_no" placeholder="Numéro de contrat"  v-on:keyup="norme">
                                <span class="help-block " v-if="form.errors.has('service_no')">
                                                    <strong>{{form.errors.has('service_no')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="date">Date de contrôle <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control" :max="now" :min="min"
                                           placeholder="dd/mm/yyyy" v-model="form.date"
                                           id="datepicker-autoclose" required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date')">
                                                    <strong>{{form.errors.has('date')}}</strong>
                                                </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Informations CMS du client
                            </vs-divider>
                            <div class="col-md-3">
                                <label for="agence">Agence client CMS</label>
                                <input class="form-control" name="agence" v-model="form.agence"
                                       type="text" disabled
                                       placeholder="Agence du client">
                                <span class="help-block " v-if="form.errors.has('agence')">
                                    <strong>{{form.errors.get('agence')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="name_cms">Nom client CMS</label>
                                <input class="form-control" name="name_cms" v-model="form.name_cms"
                                       type="text" disabled
                                       placeholder="Nom du client dans CMS">
                                <span class="help-block " v-if="form.errors.has('name_cms')">
                                    <strong>{{form.errors.get('name_cms')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="gps_cms">Géolocalisation CMS</label>
                                <input class="form-control" name="gps_cms" v-model="form.gps_cms"
                                       type="text" disabled
                                       placeholder="Géolocalisation de CMS">
                                <span class="help-block " v-if="form.errors.has('gps_cms')">
                                    <strong>{{form.errors.get('gps_cms')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="compteur_cms">Compteur CMS</label>
                                <input class="form-control" name="compteur_cms" v-model="form.compteur_cms"
                                       type="text" disabled
                                       placeholder="Compteur de CMS">
                                <span class="help-block " v-if="form.errors.has('compteur_cms')">
                                    <strong>{{form.errors.get('compteur_cms')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Informations térrain du client
                            </vs-divider>
                            <div class="col-md-4">
                                <label for="name_cms">Nom du client (terrain)</label>
                                <input class="form-control" name="name_cms" v-model="form.name"
                                       type="text"
                                       placeholder="Nom du client sur terrain">
                                <span class="help-block " v-if="form.errors.has('name')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="compteur">Numéro de compteur (terrain)</label>
                                <input class="form-control" name="compteur" v-model="form.compteur"
                                       type="text"
                                       placeholder="Numéro de compteur">
                                <span class="help-block " v-if="form.errors.has('compteur')">
                                    <strong>{{form.errors.get('compteur')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="cause">Equipe <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Equipe"
                                        autocomplete
                                        required
                                        v-model="form.id_equipe"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.equipes" />
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="gps_cms">Géolocalisation (terrain)</label>
                                <input class="form-control" name="gps_cms" v-model="form.gps"
                                       type="text"
                                       placeholder="Géolocalisation du terrain">
                                <span class="help-block " v-if="form.errors.has('gps')">
                                    <strong>{{form.errors.get('gps')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="cause">Type compteur <span style="color: red">*</span></label>
                                <select name="cause" class="form-control" v-model="form.id_type_cms" required>
                                    <option v-if="items.type_cms.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.type_cms" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="fil">Fil <span style="color: red">*</span></label>
                                <select name="fil" class="form-control" v-model="form.id_fil" required>
                                    <option v-if="items.fils.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.fils" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="puissance">Puissance (terrain)<span style="color: red">*</span></label>
                                <input class="form-control" name="puissance" v-model="form.puissance"
                                       type="text" required
                                       placeholder="Puissance">
                                <span class="help-block " v-if="form.errors.has('puissance')">
                                    <strong>{{form.errors.get('puissance')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-2">
                                <label for="intensite">Intensité (terrain)<span style="color: red">*</span></label>
                                <input class="form-control" name="intensite" v-model="form.intensite"
                                       type="text" required
                                       placeholder="Intensité">
                                <span class="help-block " v-if="form.errors.has('intensite')">
                                    <strong>{{form.errors.get('intensite')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-2">
                                <label for="index">Index <span style="color: red">*</span></label>
                                <input class="form-control" name="index" v-model="form.index"
                                       type="text" required
                                       placeholder="Dernier index lu">
                                <span class="help-block " v-if="form.errors.has('index')">
                                    <strong>{{form.errors.get('index')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="activity">Type d'activité des lieux <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Activité"
                                        autocomplete
                                        required
                                        v-model="form.id_activity"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.activities" />
                                </vs-select>
                                <span class="help-block " v-if="form.errors.has('id_activity')">
                                    <strong>{{form.errors.get('id_activity')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="x">Coordonnée X</label>
                                <input class="form-control" name="x" v-model="form.x" min="0" step="any"
                                       type="number" placeholder="Les coordonnées X du client">
                                <span class="help-block " v-if="form.errors.has('x')">
                                    <strong>{{form.errors.get('x')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-2">
                                <label for="y">Coordonnée Y</label>
                                <input class="form-control" name="y" v-model="form.y" min="0" step="any"
                                       type="number" placeholder="Les coordonnées Y du client">
                                <span class="help-block " v-if="form.errors.has('y')">
                                    <strong>{{form.errors.get('y')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-2">
                                <label for="foyer">Foyer de fraude <span style="color: red">*</span></label>
                                <select name="foyer" class="form-control" v-model="form.foyer">
                                    <option value="1">OUI</option>
                                    <option value="0">NON</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Type de fraude du client
                            </vs-divider>
                            <div class="col-md-2">
                                <label for="fraude">En fraude</label>
                                <select name="fraude" :style="'background-color: '+(form.fraude == 1?'orange':'#FCEDA2')"
                                        class="form-control" v-model="form.fraude" v-on:change="fraude">
                                    <option value="1" selected>OUI</option>
                                    <option value="0">NON</option>
                                </select>
                            </div>
                            <div class="col-md-4"  v-show="form.fraude == 1">
                                <label for="id_type">Type de fraude <span style="color: red">*</span></label>
                                <select name="id_type" class="form-control" v-model="form.id_type" :required="form.fraude == 1">
                                    <option v-if="items.types.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.types" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4" v-show="form.fraude == 1">
                                <label for="id_anomalie">Type d'irrégularité fraude <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Irrégularité"
                                        autocomplete
                                        required
                                        v-model="form.id_anomalie"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.anomalies" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="anomalie">En anomalie</label>
                                <select name="anomalie" class="form-control" v-model="form.anomalie" v-on:change="anomalie">
                                    <option value="1">OUI</option>
                                    <option value="0" selected>NON</option>
                                </select>
                            </div>
                            <div class="col-md-4" v-show="form.fraude != 1">
                                <label for="phone">Téléphone</label>
                                <input class="form-control" name="phone" v-model="form.phone"
                                       type="text" placeholder="Téléphone du client">
                                <span class="help-block " v-if="form.errors.has('phone')">
                                    <strong>{{form.errors.get('phone')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-4" v-show="form.fraude != 1">
                                <label for="premise">Repère maison</label>
                                <input class="form-control" name="premise_cms" v-model="form.premise_cms"
                                       type="text" placeholder="Prémise du client">
                                <span class="help-block " v-if="form.errors.has('premise_cms')">
                                    <strong>{{form.errors.get('premise_cms')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group" v-show="form.fraude == 1">
                            <div class="col-md-3">
                                <label for="phone">Téléphone</label>
                                <input class="form-control" name="phone" v-model="form.phone"
                                       type="text" placeholder="Téléphone du client">
                                <span class="help-block " v-if="form.errors.has('phone')">
                                    <strong>{{form.errors.get('phone')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="premise">Repère maison</label>
                                <input class="form-control" name="premise_cms" v-model="form.premise_cms"
                                       type="text" placeholder="Prémise du client">
                                <span class="help-block " v-if="form.errors.has('premise_cms')">
                                    <strong>{{form.errors.get('premise_cms')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Pièces jointes (documents, photos, etc ...)
                            </vs-divider>
                            <div class="col-md-12">
                                <label for="support">Support</label>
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
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Observation</label>
                                <textarea name="comment" class="form-control" v-model="form.comment"
                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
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
                form: new Form({ 'id_region': null, 'id_dex':null,'id_region_client':null,'service_no':null,'date':null,'gps_cms':null,
                    'compteur':null,'id_equipe':null,'compteur_cms':null,'comment':null,'id_type_cms':null,'id_activity':null,
                    'puissance':null,'puissance_cms':null,'intensite':null,'media':[{'name':null,'file':null,'extension':null}],
                    'id_fil':null,'index':null,'name_cms':null,'name':null,'type':null,'premise_cms':null,'gps':null,
                    'phone':null,'fraude':1,'anomalie':0,'id_anomalie':0,'id_type':0,'agence':null,'x':null,'y':null,'foyer':0}),
                items:null,
                tmp:null,
                search:false,
                exit:false,
                user:null,
                regionDisable:false,
                dexDisable:false,
                departDisable:false,
                baseDisable:false,
                equipe: false,
                now:null,
                min:null,
                doublon:false,
                client:false,
                click:false,
                change:false,
            }
        },
        beforeMount(){
            axios.get('/freak/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                    if(this.find(this.user.role,'region-freak')) {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.user.town){
                                this.form.id_region = region;
                                this.items.dexes = this.form.id_region.dex;
                                this.form.id_region = this.form.id_region.id;
                                return;
                            }
                        });
                        this.regionDisable = true;
                    }
                    if(this.find(this.user.role,'dex-freak')) {
                        this.items.dexes.forEach(dex =>{
                            if(dex.name === this.user.town){
                                this.form.id_dex = dex;
                                this.form.id_region = this.form.id_dex.region.id;
                                this.form.id_dex = this.form.id_dex.id;
                                return;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                    }
                    if(this.find(this.user.role,'information-freak')) {
                        this.user.extra.forEach(extra =>{
                            if(extra.module.name === 'freak'){
                                this.form.id_equipe = extra.param;
                                this.equipe = true;
                                return;
                            }
                        });
                    }
                    this.form.id_region_client = this.form.id_region;

                }).catch(err =>{
                console.log(err);
            });
            this.now = this.getFormatDate(new Date());
            this.min = this.getFormatDate(new Date('01/01/2019'));
        },
        methods: {
            submit(form) {
                if(this.form.fraude === '0'){
                    this.form.id_type = 0;
                    this.form.id_anomalie = 0;
                    this.form.anomalie = 1;
                }else this.form.anomalie = 0;
                if((this.form.service_no+'').length !== 9 && (this.form.service_no+'').length !== 0)
                    if(!confirm('Le contrat semble incorrect, voulez-vous continuer ?')) return;
                this.form.post('/freak/create')
                    .then(resp =>{
                        window.location.replace('/freak/list');
                    })
                    .catch(err =>{
                        if (err.response.status === 413) {
                            alert('Fichier supérieur à 7 Mo');
                        }
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                    })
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
            region(){
                this.form.id_dex = null;
                this.form.id_depart = null;
                this.form.id_base = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.departs = tmp.depart;
                this.items.bases = tmp.base;
            },
            dex(){
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_depart = null;
                this.form.id_base = null;
                this.items.departs = tmp.depart;
                this.form.id_region = tmp.region.id;
                this.items.bases = tmp.base;
            },
            regionClient(){
              if(this.change) return;
              this.items.agences.forEach(item =>{
                  if(item.name === this.form.agence) {
                      this.client = true;
                      return this.form.id_region_client = item.region.id;
                  }
              });
            },
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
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
            addFile(){
                this.form.media.push({'name':null,'file':null,'extension':null});
            },
            removeFile(){
                this.form.media.pop();
            },
            norme(){
                this.exit = false;
                this.form.agence = null;
                this.form.name_cms = null;
                this.form.gps_cms = null;
                this.form.compteur_cms = null;
                this.client = false;
                if(!this.change)this.form.id_region_client = null;
                this.form.service_no =  parseInt($("#service_no").val());
                if(Number.isNaN(this.form.service_no)) this.form.service_no = null;
                if((this.form.service_no+'').length === 9){
                    if(this.form.service_no / 200000000 < 1) return alert("Contrat incorrect");
                    this.doublon = true;
                    this.search = true;
                    axios.get('/freak/getcms',{
                        params:{
                            service_no:this.form.service_no,
                        }
                    }).then(resp =>{
                        this.search = false;
                        if(resp.data.item === null || resp.data.item.length === 0){
                            this.exit = true;
                            return;
                        }
                        this.form.agence = resp.data.item[0].agence;
                        this.form.compteur_cms = resp.data.item[0].compteur;
                        this.form.name_cms = resp.data.item[0].name_cms;
                        this.form.gps_cms = resp.data.item[0].gps_cms;
                        this.form.puissance_cms = resp.data.item[0].power;
                        this.regionClient();
                        if(resp.data.repris !== [] && this.doublon) {
                            alert('Ce constat existe déjà et a été saisi à '+resp.data.repris.dex.name+' par '+resp.data.repris.user.name);
                            this.doublon = false;
                        }
                    }).catch(err =>{
                        console.log(err);
                        this.search = false;
                    })
                }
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
            fraude(){
                if(this.form.fraude === '0'){
                    this.form.id_type = 0;
                    this.form.id_anomalie = 0;
                    this.form.anomalie = 1;
                }else this.form.anomalie = 0;
            },
            anomalie(){
                if(this.form.anomalie === '0') this.form.fraude = 1;
                else this.form.fraude = 0;
            },
            onchange(){
                this.click = false;
                this.change = true;
                this.client = false;
            }
        }
    }
</script>

<style scoped>

</style>