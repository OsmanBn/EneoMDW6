<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-3" v-show="!regionDisable">
                                <label for="region">Region</label>
                                <select name="region" class="form-control" :disabled="regionDisable"
                                        v-on:change="region()" v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4" v-show="!dexDisable">
                                <label for="dex">DEC</label>
                                <select name="dex" class="form-control" :disabled="dexDisable"
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="region">Agence</label>
                                <select name="region" class="form-control" :disabled="agenceDisable"
                                        v-on:change="agence()" v-model="form.id_agence">
                                    <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.agences" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="agent">Agent <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Agents"
                                        autocomplete
                                        v-on:change="agents"
                                        required
                                        v-model="form.id_user"
                                        width="100%"
                                >
                                    <vs-select-item style="font-style: italic;" :key="0" :value="items.user.id" :text="'Moi même ('+items.user.town+' - '+items.user.count+')'"/>
                                    <vs-select-item :key="(index+1)" :value="item.id" :text="item.name+' ('+item.town+' - '+item.count+')'" v-for="(item,index) in items.users" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="region">Anciennete</label>
                                <select name="region" class="form-control" :disabled="agenceDisable"
                                        v-on:change="moments()" v-model="form.moment">
                                    <option v-if="items.moments.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.moments" :value="item.name">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-1" v-show="clear">
                                <label for="clear">Effacer</label>
                                <div class="btn btn-icon btn-danger btn-rounded"
                                     @click="clean"
                                     style=" float: left; text-align: center;">
                                    <i class="fa fa-times"></i></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div :class="contractShow?'col-md-3':'col-md-4'">
                                <label for="client">statuts</label>
                                <select name="client" class="form-control" v-model="form.statut" v-on:change="statuts" >
                                    <option v-if="items.statuts.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.statuts" :value="item.name">{{item.name}}</option>
                                </select>
                            </div>
                            <div v-show="contractShow" class="col-md-4">
                                <label for="agent">Contractants  <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Agents"
                                        autocomplete
                                        :required="contractShow"
                                        v-on:change="contracts"
                                        v-model="form.contract"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.name" :text="item.name+' ( Equipe: '+item.equipe+' - Qte: '+item.nombre+')'" v-for="(item,index) in items.contracts" />
                                </vs-select>
                            </div>
                            <div :class="contractShow?'col-md-4':'col-md-7'">
                                <div class="app-updated-modify row" style="border-radius: 30px">
                                    <input type="text" placeholder="Recherche une valeur..."
                                           class="form-control" v-model="form.text" v-on:input="global">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <label for="clear">Actualiser</label>
                                <div class="btn btn-icon btn-info btn-rounded"
                                     @click="refresh"
                                     style=" float: left; text-align: center;">
                                    <i class="fa fa-spin fa-spinner" v-if="update"></i>
                                    <i class="fa fa-refresh" v-else="update"></i>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" >
                            <v-scroll class="scroll-area"  :settings="settings">
                                <div class="table-responsive">
                                    <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                                           width="120%">
                                        <thead>
                                        <tr>
                                            <th><input type="checkbox" v-on:change="select" v-model="allSelect">&nbsp;N°</th>
                                            <th>Region</th>
                                            <th>DEC</th>
                                            <th>Agence</th>
                                            <th>Date Paiement</th>
                                            <th>Type</th>
                                            <th>Work request</th>
                                            <th>Nom</th>
                                            <th>PL</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(item,index) in items.imports">
                                            <td><input type="checkbox" v-model="item.tink" v-on:change="compter">&nbsp;{{index+1}}</td>
                                            <td>{{item.region.name}}</td>
                                            <td><div v-if="item.dex != null">{{item.dex.name}}</div></td>
                                            <td><div v-if="item.agence != null">{{item.agence.name}}</div></td>
                                            <td>{{getFormatDate(new Date(item.date_abonnement))}}</td>
                                            <td style="color:darkorange; font-weight: bold">{{item.name}}</td>
                                            <td>{{item.work_request}}</td>
                                            <td>{{item.cust_name}}</td>
                                            <td>{{item.gps}}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </v-scroll>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12">
                                <button class="btn btn-custom btn-bordred btn-block btn-none waves-effect waves-light"
                                        type="submit" :disabled="form.errors.any()">
                                    <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                    Assigner
                                    <span v-if="form.count !== 0" style="color: red;">({{form.count}} cas)</span>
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
    import vueCustomScrollbar from 'vue-custom-scrollbar'

    export default {
        name: "login",
        data() {
            return {
                form: new Form({ 'id_region': null, 'id_dex':null,'id_agence':null,'id_user':null,'statut':null,'id_import':[],
                    'count':0,'text':null, 'contract':null,'moment':null}),
                items:null,
                tmp:null,
                search:false,
                update:false,
                exit:false,
                user:null,
                now:null,
                max:null,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
                allSelect: false,
                regionSelect:false,
                dexSelect:false,
                agenceSelect:false,
                agentSelect:false,
                statutSelect:false,
                contractSelect:false,
                contractShow:false,
                momentSelect:false,
                clear:false,
                settings: {
                    maxScrollbarLength: 100,
                    minScrollbarLength: 30
                }
            }
        },
        beforeMount(){
            this.init();
        },
        methods: {
            submit() {
                this.form.id_import = [];
                this.items.imports.forEach(item =>{
                    if(item.tink) this.form.id_import.push(item.id);
                });
                if(this.form.id_import.length === 0) return alert('Vous devez choisir une requête');
                this.form.post('assign-team')
                    .then(resp =>{
                        this.refresh();
                    })
                    .catch(err =>{
                        console.log(err);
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
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.agences = tmp.agence;
                this.items.users = this.tmp.users.filter(function(user) {
                    let etat = false;
                    if(this.name === user.town) etat = true;
                    this.dex.forEach(dex=>{
                        if(dex.name === user.town) return etat = true;
                    });
                    this.agence.forEach(agence=>{
                        if(agence.name === user.town) return etat = true;
                    });
                    return etat;
                },tmp);
                this.regionSelect = true;
                this.dexSelect = false;
                this.agenceSelect = false;
                this.recherche();
            },
            dex(){
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.agences = tmp.agence;
                this.items.users = this.tmp.users.filter(function(user) {
                    let etat = false;
                    if(this.region.name === user.town) etat = true;
                    if(this.name === user.town) etat = true;
                    this.agence.forEach(agence=>{
                        if(agence.name === user.town) return etat = true;
                    });
                    return etat;
                },tmp);
                this.dexSelect = true;
                this.agenceSelect = false;
                this.recherche();
            },
            agence(){
                let tmp = this.element(this.form.id_agence,this.tmp.agences);
                this.form.id_region = tmp.region.id;
                this.form.id_dex = tmp.dex.id;
                this.items.users = this.tmp.users.filter(function(user) {
                    let etat = false;
                    if(this.region.name === user.town) etat = true;
                    if(this.dex.name === user.town) etat = true;
                    if(this.name === user.town) etat = true;
                    return etat;
                },tmp);
                this.form.id_user = null;
                this.agenceSelect = true;
                this.agentSelect = false;
                this.recherche()
            },
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
            },
            clean(){
                console.clear();
                if(this.find(this.user.role,'nation-task') || this.find(this.user.role,'admin')){
                    this.form.id_region = null;
                    this.form.id_dex = null;
                    this.form.id_agence = null;
                    this.items.dexes = this.tmp.dexes;
                    this.items.agences = this.tmp.agences;
                    this.items.users = this.tmp.users;
                }else if(this.find(this.user.role,'region-task'))this.region();
                else if(this.find(this.user.role,'dex-task'))this.dex();
                this.form.id_user = null;
                this.form.limit = null;
                this.form.statut = null;
                this.form.text = null;
                this.form.contract = null;
                this.form.moment = null;
                this.clear = false;
                this.regionSelect=false;
                this.dexSelect=false;
                this.agenceSelect=false;
                this.agentSelect=false;
                this.contractSelect=false;
                this.momentSelect=false;
                this.statutSelect=false;
                this.items.imports = this.tmp.imports;
                this.allSelect = false;
                this.select();
                console.clear();
            },
            data(){
                this.clear = true;
            },
            recherche(){
                this.items.imports = this.tmp.imports;
                if(this.regionSelect) this.items.imports = this.items.imports.filter(function(item) {
                    return item.id_region === this;
                },this.form.id_region);
                if(this.dexSelect) this.items.imports = this.items.imports.filter(function(item) {
                    return item.id_dex === this;
                },this.form.id_dex);
                if(this.agenceSelect)  this.items.imports = this.items.imports.filter(function(item) {
                    return item.id_agence === this;
                },this.form.id_agence);
                if(this.statutSelect) this.items.imports = this.items.imports.filter(function(item) {
                    return item.name === this;
                },this.form.statut);
                if(this.contractSelect) this.items.imports = this.items.imports.filter(function(item) {
                    return item.compteur === this;
                },this.form.contract);
                if(this.momentSelect) this.items.imports = this.items.imports.filter(function(item) {
                    return item.moment === this;
                },this.form.moment);
                if(this.agentSelect){
                    let user = this.userFind();
                    if(user !== undefined && user.id !== this.items.user.id)
                        if(this.find(user.role,'region-task')){
                            this.items.imports = this.items.imports.filter(function(item) {
                                return item.region !== null && item.region.name === this;
                            },user.town);
                        }else if(this.find(user.role,'dex-task')){
                            this.items.imports = this.items.imports.filter(function(item) {
                                return item.dex !== null && item.dex.name === this;
                            },user.town);
                        }else if(this.find(user.role,'agence-task')){
                            this.items.imports = this.items.imports.filter(function(item) {
                                return item.agence !== null && item.agence.name === this;
                            },user.town);
                            if(this.items.length !== 0)this.form.id_agence = this.items.imports[0].id_agence;
                        }
                }
                if(this.search) this.items.imports = this.items.imports.filter(this.barre_recherche);
                this.data();
                this.select();
                this.clear = true;
                this.contractShow = this.form.statut === 'PAID';
                console.clear();
            },
            userFind(){
                if(this.form.id_user !== this.items.user.id){
                    for(let item in this.items.users){
                        if(this.items.users[item]['id'] === this.form.id_user){
                            return this.items.users[item];
                        }
                    }
                }else return this.items.user;
            },
            refresh(){
                this.update = !this.update;
                this.init();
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
            select(){
                this.items.imports.forEach(item=> {
                    item.tink = this.allSelect;
                });
                if(this.allSelect){
                    this.data();
                    this.form.count = this.items.imports.length;
                }
                else this.form.count = 0;
                console.clear();
            },
            statuts(){
                this.statutSelect = true;
                this.recherche();
            },
            agents(){
                this.agentSelect = true;
                this.recherche();
            },
            contracts(){
                // this.contractSelect = true;
                // this.recherche();
            },
            moments(){
                this.momentSelect = true;
                this.recherche();
            },
            compter(){
                this.allSelect = false;
                this.form.count = 0;
                this.items.imports.forEach(item=> {
                    if(item.tink) ++this.form.count;
                });
            },
            global(){
                this.search = true;
                this.recherche();
            },
            barre_recherche(item){
                let text = this.form.text.toUpperCase();
                return this.isNull(item.region === null?null:item.region.name,text) || this.isNull(item.dex === null?null:item.dex.name,text)||
                    this.isNull(item.agence === null?null:item.agence.name,text)|| this.isNull(item.date_abonnement,text)||
                    this.isNull(item.work_request,text)|| this.isNull(item.cust_name,text)||
                    this.isNull(item.name,text) || this.isNull(item.gps,text)|| this.isNull(item.type_compteur,text);
            },
            isNull(str,contains){
                if(!str || /^\s*$/.test(str)) return false;
                else return str.toString().includes(contains);
            },
            init(){
                axios.get('/todolist/new/data')
                    .then(resp =>{
                        console.clear();
                        this.items = resp.data.item;
                        this.user = this.items.user;
                        let users = [];
                        Object.entries(this.items.users).forEach(item =>{
                            users.push(item[1]);
                        });
                        this.items.users = users;
                        this.tmp = jQuery.extend(true, {}, resp.data.item);
                        let now = new Date();
                        this.now = this.getFormatDate(now);
                        now.setDate(now.getDate()+this.periode);
                        this.max = this.getFormatDate(now);
                        if(this.find(this.user.role,'region-task')) {
                            this.items.regions.forEach(region =>{
                                if(region.name === this.user.town){
                                    this.form.id_region = region.id;
                                    this.items.dexes = region.dex;
                                    this.items.agences = region.agence;
                                    return;
                                }
                            });
                            this.regionDisable = true;
                        }
                        if(this.find(this.user.role,'dex-task')) {
                            this.items.dexes.forEach(dex =>{
                                if(dex.name === this.user.town){
                                    this.form.id_dex = dex.id;
                                    this.form.id_region = dex.region.id;
                                    this.items.agences = dex.agence;
                                    return;
                                }
                            });
                            this.regionDisable = true;
                            this.dexDisable = true;
                        }
                        if(this.find(this.user.role,'agence-task')) {
                            this.items.agences.forEach(agence =>{
                                if(agence.name === this.user.town){
                                    this.form.id_agence = agence.id;
                                    this.form.id_region = agence.region.id;
                                    this.form.id_dex = agence.dex.id;
                                    return;
                                }
                            });
                            this.regionDisable = true;
                            this.dexDisable = true;
                            this.agenceDisable = true;
                        }
                        if(this.items.imports.length === 0) window.location.replace('/todolist/new/list');
                        this.clean();
                        this.allSelect = false;
                        this.update = false;
                        console.clear();
                    }).catch(err =>{
                    console.clear();
                });
            }
        },
        components: {
            'v-scroll':vueCustomScrollbar
        },
        props: ['periode']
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