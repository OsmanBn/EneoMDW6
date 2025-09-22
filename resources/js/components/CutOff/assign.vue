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
                            <div class="col-md-3">
                                <label for="team">Equipe <span style="color: red">*</span></label>
                                <select name="team" class="form-control" v-model="form.id_team" v-on:change="team" required>
                                    <option v-if="items.teams.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.teams" :value="item.id">{{item.name}} ({{item.zone}})</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="category">Catégorie</label>
                                <select name="category" class="form-control"
                                        v-on:change="category()" v-model="form.category">
                                    <option v-if="items.categories.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.categories" :value="item.name">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="limit">A partir du</label>
                                <div class="input-group">
                                    <input type="date" name="limit" class="form-control" :max="now"
                                           placeholder="dd/mm/yyyy" v-model="form.limit"
                                           id="datepicker-autoclose" v-on:change="interval()">
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('limit')">
                                                    <strong>{{form.errors.has('limit')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="app-updated-modify row" style="border-radius: 30px">
                                    <input type="text" placeholder="Recherche ..."
                                           class="form-control" v-model="search" v-on:input="global">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <label for="clear">Actualiser</label>
                                <div class="btn btn-icon btn-info btn-rounded"
                                     @click="refresh"
                                     style=" float: left; text-align: center;">
                                    <i class="fa fa-spin fa-spinner" v-if="updated"></i>
                                    <i class="fa fa-refresh" v-else="updated"></i>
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
                                            <th>Date création</th>
                                            <th>Catégorie</th>
                                            <th>Type</th>
                                            <th>GPS</th>
                                            <th>Contrat</th>
                                            <th>N° OS</th>
                                            <th>Client</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(cut,index) in items.cuts">
                                            <td><input type="checkbox" v-model="cut.tink" v-on:change="compter">&nbsp;{{index+1}}</td>
                                            <td><div v-if="cut.region != null">{{cut.region.name}}</div></td>
                                            <td><div v-if="cut.dex != null">{{cut.dex.name}}</div></td>
                                            <td><div v-if="cut.agence != null">{{cut.agence.name}}</div></td>
                                            <td>{{getFormatDate(new Date(cut.cut.date))}}</td>
                                            <td>{{cut.category}}</td>
                                            <td style="color:darkorange; font-weight: bold">{{cut.type}}</td>
                                            <td>{{cut.cut.gps}}</td>
                                            <td>{{cut.cut.nis_rad}}</td>
                                            <td>{{cut.cut.num_os}}</td>
                                            <td>{{cut.cut.name}}</td>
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
                form: new Form({ 'id_region': null, 'id_dex':null,'id_agence':null,'id_user':null,'limit':null,
                    'id_company':null,'id_team':null,'id_cut':[],'count':0,'category':null}),
                items:null,
                tmp:null,
                search:null,
                exit:false,
                user:null,
                now:null,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
                allSelect: false,
                regionSelect:false,
                dexSelect:false,
                agenceSelect:false,
                categorySelect:false,
                teamSelect:false,
                limitSelect:false,
                clear:false,
                updated:false,
                settings: {
                    maxScrollbarLength: 100,
                    minScrollbarLength: 30
                }
            }
        },
        beforeMount(){
            axios.get('/cutoff/data',{params:{assign:true}})
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                    console.log(this.items.teams);
                    this.now = this.getFormatDate(new Date());
                    if(this.find(this.user.role,'region-cut')) {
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
                    if(this.find(this.user.role,'dex-cut')) {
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
                    if(this.find(this.user.role,'agence-cut')) {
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
                this.form.id_cut = [];
                this.items.cuts.forEach(cut =>{
                    if(cut.tink) this.form.id_cut.push(cut.id);
                });
                if(this.form.id_cut.length === 0) return alert('Vous devez choisir un ordre');
                this.form.post('/cutoff/team-assign')
                    .then(resp =>{
                        this.refresh();
                        if(this.items.cuts.length === 0) window.location.replace('/cut/list');
                    })
                    .catch(err =>{
                        console.log(err);
                    });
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
                this.regionSelect = true;
                this.dexSelect = false;
                this.agenceSelect = false;
                this.global();
            },
            dex(){
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.agences = tmp.agence;
                this.dexSelect = true;
                this.agenceSelect = false;
                this.global();
            },
            agence(){
                let tmp = this.element(this.form.id_agence,this.tmp.agences);
                this.form.id_region = tmp.region.id;
                this.form.id_dex = tmp.dex.id;
                this.agenceSelect = true;
                this.global()
            },
            team(){
                this.teamSelect = true;
                this.global();
            },
            category(){
                this.categorySelect = true;
                this.global();
            },
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
            },
            clean(){
                if(this.find(this.user.role,'nation-cut') || this.find(this.user.role,'admin')){
                    this.form.id_region = null;
                    this.form.id_dex = null;
                    this.form.id_agence = null;
                    this.items.dexes = this.tmp.dexes;
                    this.items.agences = this.tmp.agences;
                }else if(this.find(this.user.role,'region-cut'))this.region();
                else if(this.find(this.user.role,'dex-cut'))this.dex();
                this.form.limit = null;
                this.form.category = null;
                this.form.id_team = null;
                this.clear = false;
                this.regionSelect=false;
                this.dexSelect=false;
                this.agenceSelect=false;
                this.categorySelect=false;
                this.teamSelect=false;
                this.items.cuts = this.tmp.cuts;
                this.allSelect = false;
                this.search = null;
                this.select();
                console.clear();
            },
            data(){
                this.clear = true;
            },
            recherche(){
                if(this.regionSelect) this.items.cuts = this.items.cuts.filter(function(cut) {
                    return cut.id_region === this;
                },this.form.id_region);
                if(this.dexSelect) this.items.cuts = this.items.cuts.filter(function(cut) {
                    return cut.id_dex === this;
                },this.form.id_dex);
                if(this.agenceSelect)  this.items.cuts = this.items.cuts.filter(function(cut) {
                    return cut.id_agence === this;
                },this.form.id_agence);
                if(this.categorySelect) this.items.cuts = this.items.cuts.filter(function(cut) {
                    return cut.category === this;
                },this.form.category);
                if(this.teamSelect){
                    this.items.teams.forEach(team=>{
                        if(team.id === this.form.id_team){
                            return this.items.cuts = this.items.cuts.filter(function(cut) {
                                if(this.id_region === 0) return cut;
                                if(this.id_dex === 0) return cut.region.name === this.zone;
                                if(this.id_agence === 0) return cut.dex.name === this.zone;
                                if(this.id_agence !== 0) return cut.agence.name === this.zone;
                            },team);
                        }
                    });
                }
                if(this.limitSelect) {
                    if(this.form.limit === null) return;
                    this.items.cuts = this.items.cuts.filter(function(cut) {
                        return cut.cut.date >= this;
                    },this.getFormatDate(new Date(this.form.limit)))
                };
                console.clear();
            },
            refresh(){
                this.updated = !this.updated;
                axios.get('/cutoff/data',{params:{assign:true}})
                    .then(resp =>{
                        this.items = resp.data.item;
                        this.user = this.items.user;
                        this.tmp = jQuery.extend(true, {}, resp.data.item);
                        this.clean();
                        this.allSelect = false;
                        this.updated = !this.updated;
                        console.clear();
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
                this.items.cuts.forEach(cut=> {
                    cut.tink = this.allSelect;
                });
                if(this.allSelect){
                    this.data();
                    this.form.count = this.items.cuts.length;
                }
                else this.form.count = 0;
                console.clear();
            },
            interval(){
                this.limitSelect = true;
                this.global();
            },
            compter(){
                this.allSelect = false;
                this.form.count = 0;
                this.items.cuts.forEach(cut=> {
                    if(cut.tink) ++this.form.count;
                });
            },
            filter(){
                this.items.cuts = this.items.cuts.filter(function (item){
                    return item.region.name.includes(this) || item.dex.name.includes(this)|| item.agence.name.includes(this)
                        || item.cut.date.includes(this)|| item.cut.nis_rad.toString().includes(this)
                        || item.cut.num_os.toString().includes(this) || item.type.includes(this)
                        || item.category.includes(this) || item.cut.name.includes(this) || item.cut.gps.includes(this);
                },this.search.toUpperCase());
            },
            global(){
                this.items.cuts = this.tmp.cuts;
                this.recherche();
                if(this.search !== null)this.filter();
                this.data();
                this.select();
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