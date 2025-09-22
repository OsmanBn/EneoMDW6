<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-4">
                                <label for="direction">Direction </label>
                                <select name="direction" class="form-control" v-on:change="directions()" v-model="form.id_direction">
                                    <option v-if="items.directions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.directions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <!--                            <div class="col-md-4">-->
                            <!--                                <label for="direction">Direction </label>-->
                            <!--                                <vs-select-->
                            <!--                                        placeholder="Recherche ..."-->
                            <!--                                        class="selectExample"-->
                            <!--                                        label-placeholder="Direction"-->
                            <!--                                        autocomplete-->
                            <!--                                        v-on:change="directions"-->
                            <!--                                        v-model="form.id_direction"-->
                            <!--                                        width="100%"-->
                            <!--                                >-->
                            <!--                                    <vs-select-item :key="index+1" :value="item.id" :text="item.name"-->
                            <!--                                                    v-for="(item,index) in items.directions" />-->
                            <!--                                </vs-select>-->
                            <!--                            </div>-->
                            <div class="col-md-3">
                                <label for="region">Region </label>
                                <select name="region" class="form-control" v-on:change="region()" v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <!--                                    <option v-else value="0" style="color:red;">Nationale</option>-->
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4" >
                                <label for="dex">DEC </label>
                                <select name="dex" class="form-control" v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" disabled>Aucune valeur</option>
                                    <!--                                    <option v-else value="0" style="color:red;">Régionale</option>-->
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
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
                                <label for="buyer">Acheteur <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="buyers"
                                        autocomplete
                                        v-on:change="buyers"
                                        required
                                        v-model="form.id_buyer"
                                        width="100%"
                                >
                                    <vs-select-item style="font-style: italic; font-weight: bold;" :key="0" :value="0" text="Relance générale"/>
                                    <vs-select-item :key="(index+1)" :value="item.id" :text="item.name+' (Qte: '+item.supplies.length+' - Agent: '+item.responsable.length+')'"
                                                v-show="item.supplies.length !== 0"    v-for="(item,index) in items.buyers" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="statut">Statut </label>
                                <select name="statut" class="form-control" v-on:change="statuts()" v-model="form.id_statut">
                                    <option v-if="items.statuts.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.statuts" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="app-updated-modify row" style="border-radius: 30px">
                                    <label for="text">Recherche </label>
                                    <input type="text" placeholder="Recherche une valeur..."
                                           class="form-control" name="text" v-model="form.text" v-on:input="filter">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <label for="clear">Actualiser</label>
                                <div class="btn btn-icon btn-info btn-rounded"
                                     @click="refresh"
                                     style=" float: left; text-align: center;">
                                    <i class="fa fa-spin fa-spinner" v-if="search"></i>
                                    <i class="fa fa-refresh" v-else="search"></i>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Commentaire  <span style="color: red">*</span></label>
                                <textarea name="comment" class="form-control" v-model="form.comment" required
                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                <span class="help-block " v-if="form.errors.has('comment')">
                                    <strong>{{form.errors.get('comment')}}</strong>
                                </span>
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
                                            <th>Directon</th>
                                            <th>Zone</th>
                                            <th>Nom</th>
                                            <th>Date_CDC</th>
                                            <th>retard</th>
                                            <th>Statut</th>
                                            <th>Code</th>
                                            <th>Acheteur</th>
                                            <th>Prochain Milestone</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(supply,index) in items.supplies">
                                            <td><input type="checkbox" v-model="supply.tink" v-on:change="compter">&nbsp;{{index+1}}</td>
                                            <td>{{supply.direction.name}}</td>
                                            <td>{{supply.zone}}</td>
                                            <td>{{supply.name}}</td>
                                            <td>{{getFormatDate(new Date(supply.begin_date))}}</td>
                                            <td style="color:darkorange; font-weight: bold">{{supply.retard}}</td>
                                            <td style="color:darkorange; font-weight: bold">{{supply.statut.name}}</td>
                                            <td>{{supply.code}}</td>
                                            <td>{{supply.buyer.name}}</td>
                                            <td>{{getFormatDate(new Date(supply[supply.next]))}}</td>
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
                form: new Form({'id_direction':null, 'id_region': null, 'id_dex':null,'id_buyer':null,'text':null,'id_statut':null,'id_supply':[],'count':0,'comment':null}),
                items:null,
                tmp:null,
                search:false,
                exit:false,
                now:null,
                max:null,
                regionDisable:false,
                dexDisable:false,
                allSelect: false,
                directionSelect:false,
                regionSelect:false,
                dexSelect:false,
                buyerSelect:false,
                statutSelect:false,
                clear:false,
                settings: {
                    maxScrollbarLength: 100,
                    minScrollbarLength: 30
                }
            }
        },
        beforeMount(){
            axios.get('/supply/data',{params:{type:'relaunch'}})
                .then(resp =>{
                    console.clear();
                    this.items = resp.data.item;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.log(this.items);
                    if(this.items.user.hab === 'region-supply') {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.items.user.town){
                                this.form.id_region = region.id;
                                this.items.dexes = region.dex;
                                return;
                            }
                        });
                        this.regionDisable = true;
                    }
                    if(this.items.user.hab === 'dex-supply') {
                        this.items.dexes.forEach(dex =>{
                            if(dex.name === this.items.user.town){
                                this.form.id_dex = dex.id;
                                this.form.id_region = dex.region.id;
                                return;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                    }
                }).catch(err =>{
                console.log(err);
            });
        },
        methods: {
            submit() {
                this.form.id_supply = [];
                this.items.supplies.forEach(supply =>{
                    if(supply.tink) this.form.id_supply.push(supply.id);
                });
                if(this.form.id_supply.length === 0) return alert('Vous devez choisir un appel d\'offre');
                console.log(this.form);
                this.form.post('/supply/relaunch')
                    .then(resp =>{
                        this.refresh();
                    })
                    .catch(err =>{
                        alert('Problème de connexion avec le serveur');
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
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.regionSelect = true;
                this.dexSelect = false;
                this.recherche();
            },
            dex(){
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.dexSelect = true;
                this.recherche();
            },
            clean(){
                if(this.items.user.hab ==='nation-supply' || this.items.user.hab === 'admin'){
                    this.form.id_region = null;
                    this.form.id_dex = null;
                    this.items.dexes = this.tmp.dexes;
                }else if(this.items.user.hab ==='region-supply')this.region();
                else if(this.items.user.hab ==='dex-supply')this.dex();
                this.form.id_buyer = null;
                this.form.id_direction = null;
                this.form.id_statut = null;
                this.form.comment = null;
                this.form.text = null;
                this.clear = false;
                this.regionSelect=false;
                this.dexSelect=false;
                this.buyerSelect=false;
                this.directionSelect=false;
                this.statutSelect=false;
                this.items.supplies = this.tmp.supplies;
                this.allSelect = false;
                this.select();
                console.clear();
            },
            data(){
                this.clear = true;
            },
            recherche(){
                this.items.supplies = this.tmp.supplies;
                if(this.directionSelect)  this.items.supplies = this.items.supplies.filter(function(supply) {
                    return supply.id_direction === this;
                },this.form.id_direction);
                if(this.regionSelect) this.items.supplies = this.items.supplies.filter(function(supply) {
                    return supply.id_region === this;
                },this.form.id_region);
                if(this.dexSelect) this.items.supplies = this.items.supplies.filter(function(supply) {
                    return supply.id_dex === this;
                },this.form.id_dex);
                if(this.statutSelect) this.items.supplies = this.items.supplies.filter(function(supply) {
                    return supply.id_statut === this;
                },this.form.id_statut);
                if(this.buyerSelect) this.items.supplies = this.items.supplies.filter(function(supply) {
                    return supply.id_buyer === this;
                },this.form.id_buyer);
                if(this.form.text != null) this.items.supplies = this.items.supplies.filter(function (item) {
                    return (item.region === null?false:item.region.name.includes(this))
                        || (item.dex === null?false:item.dex.name.includes(this))
                        || item.direction.name.includes(this)
                        || item.begin_date.includes(this) || item.retard.toString().includes(this)
                        || item.statut.name.toString().includes(this) || item.buyer.name.toString().includes(this)
                        || item.code.includes(this) || item.chief.includes(this)
                        || item[item.next].includes(this);
                }, this.form.text.toUpperCase());
                this.data();
                this.select();
                console.clear();
            },
            refresh(){
                this.search = !this.search;
                axios.get('/supply/data',{params:{type:'relaunch'}})
                    .then(resp =>{
                        this.items = resp.data.item;
                        this.tmp = jQuery.extend(true, {}, resp.data.item);
                        this.allSelect = false;
                        this.search = !this.search;
                        this.clean();
                        this.clean();
                        console.clear();
                        if(this.items.supplies.length === 0) window.location.replace('/supply/list');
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
                this.items.supplies.forEach(supply=> {
                    supply.tink = this.allSelect;
                });
                if(this.allSelect){
                    this.data();
                    this.form.count = this.items.supplies.length;
                }
                else this.form.count = 0;
                console.clear();
            },
            directions(){
                this.directionSelect = true;
                this.recherche();
            },
            statuts(){
                this.statutSelect = true;
                this.recherche();
            },
            buyers(){
                if(this.form.id_buyer !== 0) this.buyerSelect = true;
                else this.buyerSelect = false;
                this.recherche();
            },
            compter(){
                this.allSelect = false;
                this.form.count = 0;
                this.items.supplies.forEach(supply=> {
                    if(supply.tink) ++this.form.count;
                });
            },
            filter() {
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
        /*margin-top: 18px;*/
        background: rgba(152, 166, 173, 0.1);
        -webkit-box-shadow: none;
        box-shadow: none;
        border-radius: 30px;
    }
</style>