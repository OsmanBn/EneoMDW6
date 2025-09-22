<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group ">
                            <div class="col-xs-3">
                                <label for="region">Entreprise <span style="color: red">*</span></label>
                                <select name="company" class="form-control" required v-model="form.id_company">
                                    <option v-if="items.companies.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.companies" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-xs-2">
                                <label for="code">Code <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.code" disabled
                                       required name="name" placeholder="Code de l'équipe">
                                <span class="help-block " v-if="form.errors.has('code')">
                                    <strong>{{form.errors.get('code')}}</strong>
                                </span>
                            </div>
                            <div class="col-xs-3">
                                <label for="zone">Zone <span style="color: red">*</span></label>
                                <select class="form-control" v-on:change="roleIncident()"
                                        v-model="form.zone" required>
                                    <option value="nation" :disabled="nationDisable">Nationale</option>
                                    <option value="region" :disabled="regionDisable">Regionale</option>
                                    <option value="dex" :disabled="dexDisable">Divisionnelle</option>
                                    <option value="agence" :disabled="agenceDisable">Agence</option>
                                </select>
                            </div>
                            <div class="col-xs-4">
                                <label for="name">Nom <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom de l'équipe">
                                <span class="help-block " v-if="form.errors.has('name')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-3" v-if="profond>=1">
                                <label for="region">Region <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="regionDisable" :required="profond>=0?true:false"
                                        v-on:change="region()" v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-xs-4" v-if="profond>=2">
                                <label for="dex">DEX <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" :disabled="dexDisable" :required="profond>=1?true:false"
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-xs-5" v-if="profond>=3">
                                <label for="agence">Agence <span style="color: red">*</span></label>
                                <select name="agence" class="form-control" :disabled="agenceDisable" :required="profond>=2?true:false"
                                        v-on:change="agence()" v-model="form.id_agence">
                                    <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.agences" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12">
                                <button class="btn btn-custom btn-bordred btn-block btn-none waves-effect waves-light"
                                        type="submit" :disabled="form.errors.any()">
                                    <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                    <i v-else="form.submitting" class="fa fa-save"></i>
                                    Sauvegarder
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
                form: new Form({'id':null,'code':null,'name':null, 'id_company':null, 'id_region':null, 'id_dex':null, 'id_agence':null,'zone':null}),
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
            axios.get('/cutoff/data',{params:{assign:false}})
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    if(this.find(this.user.role,'region-cut')) {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.user.town){
                                this.form.id_region = region;
                                this.items.dexes = this.form.id_region.dex;
                                this.items.departs = this.form.id_region.depart;
                                this.items.bases = this.form.id_region.base;
                                this.form.id_region = this.form.id_region.name;
                                return;
                            }
                        });
                        this.regionDisable = true;
                    }
                    if(this.find(this.user.role,'dex-cut')) {
                        this.items.dexes.forEach(dex =>{
                            if(dex.name === this.user.town){
                                this.form.id_dex = dex;
                                this.form.id_region = this.form.id_dex.region.id;
                                this.items.departs = this.form.id_dex.depart;
                                this.items.bases = this.form.id_dex.base;
                                this.form.id_dex = this.form.id_dex.name;
                                return;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                    }
                    if(this.find(this.user.role,'depart-cut')) {
                        this.items.departs.forEach(depart =>{
                            if(depart.name === this.user.town){
                                this.form.id_depart = depart;
                                this.form.id_region = this.form.id_depart.region.id;
                                this.form.id_dex = this.form.id_depart.dex.id;
                                this.items.bases = this.form.id_depart.base;
                                this.form.id_depart = this.form.id_depart.name;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                        this.departDisable = true;
                    }
                    if(this.find(this.user.role,'base-cut')) {
                        this.items.bases.forEach(base => {
                            if (base.name === this.user.town) {
                                this.form.id_base = base;
                                this.form.id_region = this.form.id_depart.region.id;
                                this.form.id_dex = this.form.id_depart.dex.id;
                                this.form.id_depart = this.form.id_depart.depart.name;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                        this.departDisable = true;
                        this.baseDisable = true;
                    }
                    if(!this.find(this.user.role,'admin')) this.nationDisable = true;
                    console.clear();
                    this.init();
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                console.log(form);
                if(this.form.zone === 'nation'){
                    this.form.id_region = 0;
                    this.form.id_dex = 0;
                    this.form.id_agence = 0;
                }else if(this.form.zone === 'region'){
                    this.form.id_dex = 0;
                    this.form.id_agence = 0;
                }else if(this.form.zone === 'dex')this.form.id_agence = 0;
                this.form.post('/cutoff/admin/updateteam')
                    .then(resp =>{
                        window.location.replace('/cutoff/admin/team');
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert('Serveur inaccessible');
                            window.location.reload(true);
                        }
                        console.log(err);
                    })

            },
            roleIncident(){
                if(this.habilitation('nation'))this.profond = 0;
                if(this.habilitation('region'))this.profond = 1;
                if(this.habilitation('dex'))this.profond = 2;
                if(this.habilitation('agence'))this.profond = 3;
            },
            habilitation(text){
                if(this.form.zone === text) return true;
                return false;
            },
            region(){
                this.form.id_dex = null;
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.agences = tmp.agence;
            },
            dex(){
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.agences = tmp.agence;
            },
            agence(){
                let tmp = this.element(this.form.id_agence,this.tmp.agences);
                this.form.id_region = tmp.region.id;
                this.form.id_dex = tmp.dex.id;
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
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
            },
            init(){
                this.form.id = this.team.id;
                this.form.id_company = this.team.id_company;
                this.form.id_region = this.team.id_region;
                this.form.id_dex = this.team.id_dex;
                this.form.id_agence = this.team.id_agence;
                this.form.name = this.team.name;
                this.form.code = this.team.code;
                if(this.form.id_agence !== 0)  this.form.zone = 'agence';
                else if(this.form.id_dex !== 0) {
                    this.form.zone = 'dex';
                    this.dex();
                }
                else if(this.form.id_region !== 0) {
                    this.form.zone = 'region';
                    this.region();
                }
                else this.form.zone = 'nation';
                this.roleIncident();

            },
        },
        props: ['team']
    }
</script>

<style scoped>

</style>