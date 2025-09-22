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
                                <label for="dex">DEX <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" :disabled="dexDisable" required
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-md-6">
                                <label for="program">Séléctionner le Sous Programme <span style="color: red">*</span></label>
                                <select name="action" class="form-control" required
                                        v-model="form.id_program">
                                    <option v-if="items.fours.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.fours" :value="item.id">{{item.lib_sous_program}}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="budget">Séléctionner le budget <span style="color: red">*</span></label>
                                <select name="budget" class="form-control" required
                                        v-model="form.id_budget">
                                    <option v-if="items.budgets.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.budgets" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <label for="file">Charger la liste des contrats <span style="color: red">*</span></label>
                                <input name="file" id="file" type="file" v-on:input="file"
                                       required class="form-control" :ref="form.file">
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <button class="btn btn-custom btn-bordred" style="display: inline"
                                    id="confirmStudentMemberButton" type="submit" :disabled="form.errors.any()">
                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                Ajouter
                            </button>
                            &nbsp; &nbsp;&nbsp;&nbsp;
                            <a href="#" @click="load"  id="cancelStudent" class="btn btn-default waves-effect" style="display: inline">
                                Annuler
                            </a>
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
                form: new Form({ 'id_region':null,'id_dex':null, 'id_program':null, 'id_budget':3,'file':null,'extension':null}),
                items:null,
                user:null,
                tmp:null,
                regionDisable:false,
                dexDisable:false,
            }
        },
        beforeMount(){
            axios.get('/program/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    if(this.find(this.user.role,'region-program')) {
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
                    if(this.find(this.user.role,'dex-program')) {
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
                    console.clear();
                    console.log(this.items);
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                console.log(form);
                this.form.post('savefour')
                    .then(resp =>{
                        window.location.reload(true);
                        console.log(resp.data);
                    })
                    .catch(err =>{
                        if (err.response.status === 413) {
                            alert('Fichier supérieur à 7 Mo');
                        }
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                        window.location.reload(true);
                    });
            },
            region(){
                this.form.id_dex = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
            },
            dex(){
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
            },
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
            },
            element(id,tab){
                let result;
                tab.forEach(item =>{
                    if(item.id === id) return result = item;
                });
                return result;
            },
            file(){
                $('#file').change(e =>{
                    var fileReader = new FileReader();
                    var split = e.target.files[0].name.split('.');
                    this.form.extension = split[split.length-1];
                    fileReader.readAsDataURL(e.target.files[0]);
                    fileReader.onload = (e)=>{
                        this.form.file = e.target.result;
                    }
                });
            },
            load(){
                window.location.reload(true);
            }
        }
    }
</script>

<style scoped>

</style>