<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-4">
                                <label for="group">Regroupement <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Regroupement"
                                        autocomplete
                                        required
                                        v-model="form.id_client"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.clients" />
                                </vs-select>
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
                        </div>
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="costumer">Type client <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Type requête"
                                        autocomplete
                                        required
                                        v-model="form.costumer_type"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.costumers" />
                                </vs-select>
                            </div>
                            <div class="col-md-6">
                                <label for="type">Type requête <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Type requête"
                                        autocomplete
                                        required
                                        v-model="form.id_type"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.types" />
                                </vs-select>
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
                form: new Form({'id_region': null, 'id_dex':null,'id_agence':null,'date':null,'service_no':null,'client':null,
                    'id_client':null,'id_type':null,'costumer_type':null,'date_update':null,'comment':null,'phone':null,
                    'media':[{'name':null,'file':null,'extension':null}],}),
                items:null,
                tmp:null,
                search:false,
                exit:false,
                user:null,
                now:null,
            }
        },
        beforeMount(){
            axios.get('/gc/data',{params:{assign:false}})
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                }).catch(err =>{
                console.log(err);
            });
            this.now = this.getFormatDate(new Date());
        },
        methods: {
            submit(form) {
                if((this.form.service_no+'').length !== 9 && (this.form.service_no+'').length !== 0)
                    if(!confirm('Le contrat semble incorrect, voulez-vous continuer ?')) return;
                this.form.date_update = this.now;
                if(this.form.id_agence === null || this.form.id_agence === undefined) this.form.id_agence = 0;
                if(this.form.id_dex === null || this.form.id_dex === undefined) this.form.id_dex = 0;
                this.form.post('/gc/create-request')
                    .then(resp =>{
                        window.location.replace('/gc/list-request');
                    })
                    .catch(err =>{
                        if (err.response.status === 413) {
                            alert('Fichier supérieur à 7 Mo');
                        }
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                        window.location.reload(true);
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