<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="service_no">Numéro de contrat <i v-if="searchService" style="color:blue" class="fa fa-refresh fa-spin"></i>
                                    <span style="color:red" v-show="exitService">
                                    (contrat inexistant)</span></label>
                                <input type="text" name="service_no" class="form-control" maxlength="9" minlength='9' id="service_no"
                                       v-model="form.service_no" placeholder="Numéro de contrat"  v-on:keyup="norme">
                                <span class="help-block " v-if="form.errors.has('service_no')">
                                                    <strong>{{form.errors.has('service_no')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="service_no">Numéro de Compteur </label>
                                <input type="text" name="meter_no" class="form-control" id="meter_no"
                                       v-model="form.meter_no" placeholder="Numéro de compteur" v-on:keypress="enter($event)">
                                <span class="help-block " v-if="form.errors.has('meter_no')">
                                                    <strong>{{form.errors.has('meter_no')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-4">
                                <div class="app-updated-modify row" style="border-radius: 30px; border-color: red;">
                                    <input type="text" placeholder="Rechercher un token..."  :style="tokenErr? 'border-color: red':'border-color: green'"
                                           v-on:keyup="isValidToken" v-on:keypress="empty"
                                           class="form-control" v-model="form.token">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <span style="color: black; font-weight: bold; position:absolute; top: 20px; left:15px">
                                    <vs-button color="primary" type="gradient" v-on:click="research" :disabled="tokenErr">
                                        <i v-if="search" class="fa fa-refresh fa-spin"></i>
                                        <i v-else="search" class="fa fa-search"></i>
                                    </vs-button>
                                </span>
                                <span style="color: black; font-weight: bold; position:absolute; top: 20px; right:0px">
                                    <vs-button color="danger" type="gradient" v-on:click="clean">
                                        <i class="fa fa-close"></i>
                                    </vs-button>
                                </span>
                            </div>
                        </div>
                        <div style="background-color: #e6e6ff;">
                            <div class="from-group">
                                <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                    Informations du client dans CMS
                                </vs-divider>
                                <div class="col-md-3">
                                    <label for="agence">Agence du client</label>
                                    <input class="form-control" name="agence" v-model="form.info.agence"
                                           type="text" disabled
                                           placeholder="Agence du client">
                                </div>
                                <div class="col-md-3">
                                    <label for="agence">N° du compteur CMS</label>
                                    <input class="form-control" name="agence" v-model="form.info.compteur"
                                           type="text" disabled
                                           placeholder="Compteur du client">
                                </div>
                                <div class="col-md-3">
                                    <label for="agence">N° SERVICE CMS</label>
                                    <input class="form-control" name="agence" v-model="form.info.service_no"
                                           type="text" disabled
                                           placeholder="Contrat du client">
                                </div>
                                <div class="col-md-3">
                                    <label for="agence">Nom du client</label>
                                    <input class="form-control" name="agence" v-model="form.info.name"
                                           type="text" disabled
                                           placeholder="Nom du client">
                                </div>
                                <br><br><br>
                            </div>
                            <div class="from-group">
                                <div class="col-md-3">
                                    <label for="agence">Date Abonnement du client</label>
                                    <input class="form-control" name="agence" v-model="form.info.f_abonnement"
                                           type="text" disabled
                                           placeholder="Agence du client">
                                </div>
                                <div class="col-md-3">
                                    <label for="agence">Statut CMS</label>
                                    <input class="form-control" name="agence" v-model="form.info.statut"
                                           type="text" disabled
                                           placeholder="Compteur du client">
                                </div>
                                <div class="col-md-3">
                                    <label for="agence">Date install. Compteur</label>
                                    <input class="form-control" name="agence" v-model="form.info.f_inst"
                                           type="text" disabled
                                           placeholder="Contrat du client">
                                </div>
                                <div class="col-md-3">
                                    <label for="agence">Puissance souscrite </label>
                                    <input class="form-control" name="agence" v-model="form.info.power"
                                           type="text" disabled
                                           placeholder="Nom du client">
                                </div>
                                <br><br><br>
                            </div>
                            <br>
                        </div>
                        <div class="form-group" v-if="form.purshages.length !== 0">
                            <br>
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                <span style="color:red;  font-weight: bold">{{form.purshages.length}}</span> récharges de Token
                            </vs-divider>
                            <v-scroll class="scroll-area" style="height:500px;"   :settings="settings">
                                <div class="table-responsive">
                                    <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                                           width="120%">
                                        <thead>
                                        <tr>
                                            <th>Contrat Powernet</th>
                                            <th>TOKEN</th>
                                            <th>Date recharge</th>
                                            <th>Conso (Kwh)</th>
                                            <th>Montant (FCFA)</th>
                                            <th>Dette (FCFA)</th>
                                            <th>Compteur Prepaid</th>
                                            <th>Date Inst.</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(refill,index) in form.purshages">
                                            <td>{{refill.nis_rad}}</td>
                                            <td>{{reformat(refill.token)}}</td>
                                            <td>{{refill.date}}</td>
                                            <td>{{format(refill.conso)}}</td>
                                            <td>{{format(refill.montant)}}</td>
                                            <td>{{format(refill.debt)}}</td>
                                            <td>{{refill.num_apa}}</td>
                                            <td>{{refill.f_inst}}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </v-scroll>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import Form from 'acacha-forms'
    import vueCustomScrollbar from 'vue-custom-scrollbar'

    export default {
        name: "login",
        data() {
            return {
                form: new Form({ 'service_no': null, 'meter_no':null,'token':null, 'purshages':[], 'info':{'agence':null, 'compteur':null,'service_no':null,
                        'name':null, 'f_abonnement':null, 'statut':null, 'f_inst':null, 'power':null}}),
                items:null,
                tmp:null,
                search: false,
                searchService:false,
                refresh:false,
                exitService:false,
                user:null,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
                allSelect: false,
                regionSelect:false,
                dexSelect:false,
                agenceSelect:false,
                agentSelect:false,
                clear:false,
                tokenErr: false,
                color:'#2C75FF',
                time:10000,
                reg_token: /^\d{20}$/,
                settings: {
                    maxScrollbarLength: 50,
                    minScrollbarLength: 30
                }
            }
        },
        beforeMount(){
            // axios.get('/program/data',{params:{assign:true}})
            //     .then(resp =>{
            //         console.clear();
            //         this.items = resp.data.item;
            //         this.user = this.items.user;
            //         let users = [];
            //         Object.entries(this.items.users).forEach(item =>{
            //             users.push(item[1]);
            //         });
            //         this.items.users = users;
            //         this.tmp = jQuery.extend(true, {}, resp.data.item);
            //     }).catch(err =>{
            //     console.log(err);
            // });
        },
        methods: {
            submit(form) {
                alert("Bonjour");
            },
            clean(){
                this.form.purshages = [];
                this.form.info = {'agence':null, 'compteur':null,'service_no':null,
                    'name':null, 'f_abonnement':null, 'statut':null, 'f_inst':null, 'power':null};
                this.form.service_no = null;
                this.form.meter_no = null;
                this.form.token = null;
                this.clear = true;
                this.search = false;
                this.tokenErr = false;
                console.clear();
            },
            research(){
                this.search = true;
                console.clear();
                this.wipe();
                if((this.form.service_no === null || this.form.service_no.length === 0)&&
                    (this.form.meter_no === null || this.form.meter_no.length === 0 )&&
                    (this.form.token === null || this.form.token.length === 0)){
                    this.searchService = false;
                    this.search = false;
                    return;
                }
                axios.get('/prepaid/data',{
                    params:{
                        nis_rad:this.form.service_no,
                        num_apa:this.form.meter_no,
                        token:this.form.token,
                    }
                }).then(resp =>{
                    this.searchService = false;
                    this.search = false;
                    console.clear();
                    this.items = resp.data.item;
                    console.log(resp.data.item);
                    if(this.items.length !== 0){
	                    this.form.purshages = this.items.purshages;
	                    this.notify();                    
                    }
                    if(this.items.infos === null) return this.exitService = true;
                    this.form.info = {'agence':this.items.infos.agence, 'compteur':this.items.infos.compteur,'service_no':this.items.infos.nis_rad,
                        'name':this.items.infos.name, 'f_abonnement':this.items.infos.f_abonnement, 'statut':this.items.infos.statut, 'f_inst':this.items.infos.date_inst,
                        'power':this.items.infos.power};
                }).catch(err =>{
                    console.log(err);
                    this.searchService = false;
                    this.search = false;
                })
            },
            wipe(){
                this.exitService = false;
                this.form.purshages = [];
                this.form.info = {'agence':null, 'compteur':null,'service_no':null,
                    'name':null, 'f_abonnement':null, 'statut':null, 'f_inst':null, 'power':null};
            },
            isNull(str,contains){
                if(!str || /^\s*$/.test(str)) return false;
                else return str.toString().includes(contains);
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
            norme(){
                this.wipe();
                this.number();
                if((this.form.service_no+'').length === 9){
                    if(this.form.service_no / 200000000 < 1) return alert("Contrat incorrect");
                    this.searchService = true;
                    this.search = true;
                    this.research();
                }
            },
            number(){
                  this.form.service_no =  parseInt($("#service_no").val());
                  if(Number.isNaN(this.form.service_no)) this.form.service_no = null;
            },
            isValidToken(){
                if( this.form.token === null|| this.form.token === '') return this.tokenErr = false;
                this.reg_token.test(this.form.token) ? this.tokenErr = false : this.tokenErr = true;
            },
            reformat(token){
                return token === null? null : token.substring(0,4)+'-'+token.substring(4,8)+'-'+token.substring(8,12)+'-'+token.substring(12,16)+'-'+token.substring(16,20);
            },
            format(int){
                return new Intl.NumberFormat('fr-FR').format(int);
            },
            notify(){
                if(this.form.purshages.length !== 0)this.$vs.notify({
                    text:"Nous avons retrouvé "+this.form.purshages.length+" recharges effectuées par ce compteur",
                    color:this.color,
                    time:0.5*this.time,
                });
            },
            empty(){
                if(!this.tokenErr) this.research();
            },
            enter(e){
                if(e.keyCode === 13) return this.research();
            }
        },
        components: {
            'v-scroll':vueCustomScrollbar
        },
    }
</script>

<style scoped>
    .scroll-area {
        position: relative;
        margin: auto;
        width: 100%;
        height: 300px;
    }

    /* Seach */
    .app-updated-modify {
        position: relative;
    }
    .app-updated-modify .form-control,
    .app-updated-modify .form-control:focus {
        border: 1px solid rgba(152, 166, 173, 0.15);
        font-size: 13px;
        height: 34px;
        color: #435966;
        font-weight: 600;
        margin-top: 18px;
        background: rgba(152, 166, 173, 0.1);
        -webkit-box-shadow: none;
        box-shadow: none;
        border-radius: 30px;
    }
</style>