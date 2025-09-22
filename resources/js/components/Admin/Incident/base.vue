<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group ">
                            <div class="col-md-4">
                                <label for="region">Region</label>
                                <select name="region" class="form-control" required v-model="form.id_region"
                                        v-on:change="region()" :disabled="regionDisable">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="dex">Dex</label>
                                <select name="dex" class="form-control" required v-model="form.id_dex" :disabled="dexDisable"
                                        v-on:change="dex()">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="depart">Départ</label>
                                <select name="depart" class="form-control" :disabled="departDisable"
                                        v-on:change="depart()" v-model="form.id_depart">
                                    <option v-if="items.departs.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.departs" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <label for="name">Base</label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom">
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
                            <button @click="load" class="btn btn-default waves-effect" style="display: inline">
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
                form: new Form({'id_region':null,'id_dex':null,'id_depart':null,'name':null}),
                items:null,
                tmp:null,
                user:null,
                regionDisable:false,
                dexDisable:false,
                departDisable:false,
            }
        },
        beforeMount(){
            axios.get('/incident/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    this.user = this.items.user;
                    console.clear();
                    if(this.find(this.user.role,'region-incident')) {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.user.town){
                                this.form.id_region = region;
                                this.items.dexes = this.form.id_region.dex;
                                this.items.departs = this.form.id_region.depart;
                                this.form.id_region = this.form.id_region.id;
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
                                this.form.id_dex = this.form.id_dex.id;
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
                                this.form.id_depart = this.form.id_depart.id;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                        this.departDisable = true;
                    }
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                this.form.post('savebase')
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
                this.form.id_depart = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.departs = tmp.depart;
            },
            dex(){
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_depart = null;
                this.items.departs = tmp.depart;
                this.form.id_region = tmp.region.id;
            },
            depart(){
                let tmp = this.element(this.form.id_depart,this.tmp.departs);
                this.form.id_dex = tmp.dex.id;
                this.form.id_region = tmp.region.id;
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