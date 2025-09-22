<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="region">Region</label>
                                <select name="region" class="form-control" :disabled="regionDisable"
                                        v-on:change="region()" v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="dex">DEX</label>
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
                            <div class="col-md-1" v-show="clear">
                                <label for="clear">Effacer</label>
                                <div class="btn btn-icon btn-danger btn-rounded"
                                     @click="clean"
                                     style=" float: left; text-align: center;">
                                    <i class="fa fa-times"></i></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-4">
                                <label for="agent">Agent à relancer <span style="color: red">*</span></label>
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
                                    <vs-select-item style="font-style: italic; font-weight: bold;" :key="0" :value="0" :text="'Diffusion générale'"/>
                                    <vs-select-item :key="(index+1)" :value="item.id" :text="item.name+' ('+item.town+' - '+item.count+')'" v-for="(item,index) in items.users" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="agent">Agent(s) en copie</label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Agents"
                                        autocomplete
                                        multiple
                                        v-model="form.id_copie"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.email" :text="item.name" v-for="(item,index) in items.copies" />
                                </vs-select>
                            </div>
                            <div class="col-md-4">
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
                                    <i class="fa fa-spin fa-spinner" v-if="refresh"></i>
                                    <i class="fa fa-refresh" v-else="refresh"></i>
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
                                            <th>Dex</th>
                                            <th>Agence</th>
                                            <th>Date_requête</th>
                                            <th>Type</th>
                                            <th>Contrat</th>
                                            <th>PL</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(gc,index) in items.gcs">
                                            <td><input type="checkbox" v-model="gc.tink" v-on:change="compter">&nbsp;{{index+1}}</td>
                                            <td>{{gc.region.name}}</td>
                                            <td><div v-if="gc.dex != null">{{gc.dex.name}}</div></td>
                                            <td><div v-if="gc.agence != null">{{gc.agence.name}}</div></td>
                                            <td>{{getFormatDate(new Date(gc.complaint.date))}}</td>
                                            <td style="color:darkorange; font-weight: bold">{{gc.complaint.complaint_type}}</td>
                                            <td>{{gc.complaint.service_no}}</td>
                                            <td>{{gc.complaint.client}}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </v-scroll>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Observation <span style="color: red">*</span></label>
                                <textarea name="comment" class="form-control" v-model="form.comment" required
                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12">
                                <button class="btn btn-custom btn-bordred btn-block btn-none waves-effect waves-light"
                                        type="submit" :disabled="form.errors.any()">
                                    <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                    <i v-else="form.submitting" class="fa fa-send"></i>
                                    Relancer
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
                form: new Form({ 'id_region': null, 'id_dex':null,'id_agence':null,'id_user':null,'id_copie':[],'text':null,'comment':null,
                    'id_gc':[],'count':0}),
                items:null,
                tmp:null,
                search:false,
                refresh:false,
                exit:false,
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
                settings: {
                    maxScrollbarLength: 100,
                    minScrollbarLength: 30
                }
            }
        },
        beforeMount(){
            axios.get('/gc/data',{params:{assign:true}})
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
                    if(this.find(this.user.role,'region-gc')) {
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
                    if(this.find(this.user.role,'dex-gc')) {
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
                    if(this.find(this.user.role,'agence-gc')) {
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
                }).catch(err =>{
                console.log(err);
            });
        },
        methods: {
            submit() {
                this.form.id_gc = [];
                this.items.gcs.forEach(gc =>{
                    if(gc.tink) this.form.id_gc.push(gc.id);
                });
                if(this.form.id_gc.length === 0) return alert('Vous devez choisir une requête');
                console.log(this.form);
                this.form.post('/gc/team-relaunch')
                    .then(resp =>{
                        alert('La relance a été faite');
                        this.clean();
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
                this.agenceSelect = true;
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
                if(this.find(this.user.role,'nation-gc') || this.find(this.user.role,'admin')){
                    this.form.id_region = null;
                    this.form.id_dex = null;
                    this.form.id_agence = null;
                    this.items.dexes = this.tmp.dexes;
                    this.items.agences = this.tmp.agences;
                    this.items.users = this.tmp.users;
                }else if(this.find(this.user.role,'region-gc'))this.region();
                else if(this.find(this.user.role,'dex-gc'))this.dex();
                this.form.id_user = null;
                this.form.id_copie = [];
                this.form.text = null;
                this.clear = false;
                this.regionSelect=false;
                this.dexSelect=false;
                this.agenceSelect=false;
                this.agentSelect=false;
                this.search=false;
                this.items.gcs = this.tmp.gcs;
                this.allSelect = false;
                this.select();
                console.clear();
            },
            data(){
                this.clear = true;
            },
            recherche(){
                this.items.gcs = this.tmp.gcs;
                if(this.regionSelect) this.items.gcs = this.items.gcs.filter(function(gc) {
                    return gc.id_region === this;
                },this.form.id_region);
                if(this.dexSelect) this.items.gcs = this.items.gcs.filter(function(gc) {
                    return gc.id_dex === this;
                },this.form.id_dex);
                if(this.agenceSelect)  this.items.gcs = this.items.gcs.filter(function(gc) {
                    return gc.id_agence === this;
                },this.form.id_agence);
                if(this.agentSelect){
                    let user = this.userFind();
                    if(user !== undefined && user.id !== this.items.user.id)
                        if(user.hab === 'region-gc'){
                            this.items.gcs = this.items.gcs.filter(function(gc) {
                                return gc.region !== null && gc.region.name === this;
                            },user.town);
                        }else if(user.hab === 'dex-gc'){
                            this.items.gcs = this.items.gcs.filter(function(gc) {
                                return gc.dex !== null && gc.dex.name === this;
                            },user.town);
                        }else if(user.hab === 'agence-gc'){
                            this.items.gcs = this.items.gcs.filter(function(gc) {
                                return gc.agence !== null && gc.agence.name === this;
                            },user.town);
                        }
                }
                if(this.search) this.items.gcs = this.items.gcs.filter(this.barre_recherche);
                this.data();
                this.select();
                console.clear();
            },
            userFind(){
                for(let item in this.items.users){
                    if(this.items.users[item]['id'] === this.form.id_user){
                        return this.items.users[item];
                    }
                }
            },
            isNull(str,contains){
                if(!str || /^\s*$/.test(str)) return false;
                else return str.toString().includes(contains);
            },
            barre_recherche(item){
                let text = this.form.text.toUpperCase();
                return this.isNull(item.region === null?null:item.region.name,text) || this.isNull(item.dex === null?null:item.dex.name,text)||
                    this.isNull(item.agence === null?null:item.agence.name,text)|| this.isNull(item.complaint.date,text)||
                    this.isNull(item.complaint.service_no,text)|| this.isNull(item.complaint.client,text)||
                    this.isNull(item.client.name,text) || this.isNull(item.complaint.client,text)|| this.isNull(item.complaint.numero_rec,text);
            },
            refresh(){
                this.refresh = !this.refresh;
                axios.get('/gc/data',{params:{assign:true}})
                    .then(resp =>{
                        this.items = resp.data.item;
                        this.user = this.items.user;
                        this.tmp = jQuery.extend(true, {}, resp.data.item);
                        this.clean();
                        this.allSelect = false;
                        this.refresh = !this.refresh;
                        console.clear();
                        if(this.items.gcs.length === 0) window.location.replace('/gc/list');
                    }).catch(err =>{
                    console.log(err);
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
            select(){
                this.items.gcs.forEach(gc=> {
                    gc.tink = this.allSelect;
                });
                if(this.allSelect){
                    this.data();
                    this.form.count = this.items.gcs.length;
                }
                else this.form.count = 0;
                console.clear();
            },
            agents(){
                this.agentSelect = true;
                this.recherche();
            },
            compter(){
                this.allSelect = false;
                this.form.count = 0;
                this.items.gcs.forEach(gc=> {
                    if(gc.tink) ++this.form.count;
                });
            },
            global(){
                this.search = true;
                this.recherche();
            },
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