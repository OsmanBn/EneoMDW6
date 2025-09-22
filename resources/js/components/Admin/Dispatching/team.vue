<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="region">Region <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="regionDisable" required
                                        v-on:change="region()" v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="dex">DEC <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" :disabled="dexDisable" required
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="agence">Agence <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Agence"
                                        autocomplete
                                        :disabled="agenceDisable"
                                        v-on:change="agence()"
                                        required
                                        v-model="form.id_agence"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.agences" />
                                </vs-select>
                            </div>
                            <div class="col-md-6">
                                <label for="function">Fonction <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Function"
                                        autocomplete
                                        required
                                        v-model="form.id_function"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.functions" />
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <label for="name">Nom <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom de l'équipe">
                                <span class="help-block " v-if="form.errors.has('name')">
                                                <strong>{{form.errors.get('name')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <button class="btn btn-custom btn-bordred" style="display: inline"
                                    id="confirmStudentMemberButton" type="submit" :disabled="form.errors.any()">
                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                Ajouter
                            </button>
                            &nbsp; &nbsp;&nbsp;&nbsp;
                            <button id="cancelStudent" @click="load"  class="btn btn-default waves-effect" style="display: inline">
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
                form: new Form({ 'name':null,'id_region':null,'id_dex':null,'id_agence':null, 'id_function':4}),
                items:null,
                user:null,
                tmp:null,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
            }
        },
        beforeMount(){
            axios.get('/dispatching/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                    if(this.find(this.user.role,'region-dispatch')) {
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
                    if(this.find(this.user.role,'dex-dispatch')) {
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
                    if(this.find(this.user.role,'agence-dispatch')) {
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
                    console.clear();
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit() {
                this.form.post('saveteam')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            window.location.reload(true);
                        }
                        console.log(err);
                    })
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
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
            },
            load(){
                window.location.reload(true);
            }
        }
    }
</script>

<style scoped>

</style>