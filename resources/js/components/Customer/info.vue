<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="region">Region <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="regionDisable" required
                                        v-on:change="region()" v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="dex">DEC <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" :disabled="dexDisable" required
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="agence">Agence <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" :disabled="agenceDisable" required
                                        v-on:change="agence()" v-model="form.id_agence">
                                    <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.agences" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group ">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Information du client
                            </vs-divider>
                            <div class="col-md-6">
                                <label for="service_no">Agence CMS Client </label>
                                <input type="text" name="agence_cms" class="form-control" disabled
                                       v-model="form.agence_cms" placeholder="Agence CMS">
                                <span class="help-block " v-if="form.errors.has('agence_cms')">
                                                    <strong>{{form.errors.has('agence_cms')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-6">
                                <label for="service_no">Numéro de contrat <i v-if="search" style="color:blue" class="fa fa-refresh fa-spin"></i>
                                    <span style="color:red" v-show="exit">(contrat inexistant)</span>
                                    <span style="color:red" v-show="zone">(contrat hors zone)</span></label>
                                <input type="text" name="nis_rad" class="form-control" maxlength="9" minlength='9' id="nis_rad"
                                       v-model="form.nis_rad" placeholder="Numéro de contrat"  v-on:keyup="norme" required>
                                <span class="help-block " v-if="form.errors.has('nis_rad')">
                                                    <strong>{{form.errors.has('nis_rad')}}</strong>
                                                </span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-md-6">
                                <label for="compteur_cms">Compteur CMS Client </label>
                                <input type="text" name="compteur_cms" class="form-control" disabled
                                       v-model="form.compteur_cms" placeholder="Compteur client">
                                <span class="help-block " v-if="form.errors.has('compteur_cms')">
                                                    <strong>{{form.errors.has('compteur_cms')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-6">
                                <label for="name_cms">Nom Client </label>
                                <input type="text" name="name_cms" class="form-control" disabled
                                       v-model="form.name_cms" placeholder="Nom client">
                                <span class="help-block " v-if="form.errors.has('name_cms')">
                                                    <strong>{{form.errors.has('name_cms')}}</strong>
                                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Contacts du client
                            </vs-divider>
                            <div class="col-md-12">
                                <label for="support">Contacts</label>
                                <div class="row" v-for="(row,index) in form.contact">
                                    <div class="col-md-6">
                                        <input :name="'name-'+index" type="text" :placeholder="'Adresse N°'+(index+1)"
                                               class="form-control" v-model="row.name" v-on:keyup="check(row,index)">
                                        <span class="help-block " v-if="form.errors.has('name-'+index)">
                                                <strong>{{form.errors.get('name-'+index)}}</strong>
                                            </span>
                                    </div>
                                    <div class="col-md-6"style="margin-left: -25px;">
                                        <div class="col-md-1" v-if="row.match === null"></div>
                                        <div class="col-md-1" v-else-if="row.match"><i style="color:green;" class="fa fa-check"></i></div>
                                        <div class="col-md-1" v-else><i style="color:red;" class="fa fa-times-circle"></i></div>
                                        <div class="col-md-9">
                                            <select name="region" class="form-control" required
                                                    v-model="row.id_type">
                                                <option v-if="items.types.length==0" value="" disabled>Aucune valeur</option>
                                                <option v-for="item in items.types" :value="item.id">{{item.name}}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2" >
                                            <div class="btn btn-icon btn-info btn-rounded"
                                                 @click="addContact" v-show="index == 0"
                                                 style="float: left!important; text-align: center;">
                                                <i class="fa fa-plus"></i></div>
                                            <div class="btn btn-icon btn-danger btn-rounded"
                                                 @click="removeContact" v-show="index == 1"
                                                 style=" float: left; text-align: center;">
                                                <i class="fa fa-minus"></i></div>
                                        </div>
                                    </div>
                                    <br><br><br>
                                </div>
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
                form: new Form({ 'id_region':null,'id_dex':null,'id_agence':null,'nis_rad':null,'agence_cms':null,'compteur_cms':null,'name_cms':null,
                    'contact':[{'name':null,'id_type':1,'match':null}],}),
                items:null,
                user:null,
                tmp:null,
                search: false,
                exit: false,
                zone: false,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
            }
        },
        beforeMount(){
            axios.get('/customer/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    if(this.find(this.user.role,'region-customer')) {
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
                    if(this.find(this.user.role,'dex-customer')) {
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
                    if(this.find(this.user.role,'agence-customer')) {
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
            submit(form) {
                console.log(form);
                this.form.post('save')
                    .then(resp =>{
                        window.location.reload(true);
                        // console.log(resp.data);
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
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.agences = tmp.agence;
                console.clear();
            },
            dex(){
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.agences = tmp.agence;
                console.clear();
            },
            agence(){
                let tmp = this.element(this.form.id_agence,this.tmp.agences);
                this.form.id_region = tmp.region.id;
                this.form.id_dex = tmp.dex.id;
                console.clear();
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
            norme(){
                this.exit = false;
                this.zone = false;
                this.form.agence_cms = null;
                this.form.name_cms = null;
                this.form.compteur_cms = null;
                this.form.service_no =  parseInt($("#nis_rad").val());
                if(Number.isNaN(this.form.service_no)) this.form.service_no = null;
                if((this.form.service_no+'').length === 9){
                    if(this.form.service_no / 200000000 < 1) return alert("Contrat incorrect");
                    this.search = true;
                    axios.get('/customer/getcms',{
                        params:{
                            nis_rad:this.form.nis_rad,
                        }
                    }).then(resp =>{
                        this.search = false;
                        if(resp.data.item === null) return this.exit = true;
                        this.form.agence_cms = resp.data.item.agence;
                        this.form.name_cms = resp.data.item.name;
                        this.form.compteur_cms = resp.data.item.compteur;
                        this.match();
                    }).catch(err =>{
                        console.log(err);
                        this.search = false;
                    })
                }
            },
            match(){
                let bool = false;
                if(this.find(this.user.role,'agence-customer')){
                        this.tmp.agences.forEach(agence => {
                            if(agence.id === this.form.id_agence && agence.name === this.form.agence_cms) return bool = true;
                        });
                }else{
                    this.items.agences.forEach(agence =>{
                        if(agence.name === this.form.agence_cms){
                            bool = true;
                            this.form.id_agence = agence.id;
                            return this.agence();
                        }
                    });
                }
                if(!bool) this.zone = true;
            },
            check(item, index){
                /*this.items.types.forEach(type =>{
                   if(type.id === item.id_type){
                       var re = new RegExp(type.exp_reg);
                       console.log(re);
                       console.log(item.name);
                       return console.log(re.test(item.name));
                       ;
                       // return console.log( (new RegExp(type.exp_reg)).test(item.name));
                   }
                });*/
            },
            addContact(){
                this.form.contact.push({'name':null,'id_type':1,'match':null});
            },
            removeContact(){
                this.form.contact.pop();
            },
            load(){
                window.location.reload(true);
            }
        }
    }
</script>

<style scoped>

</style>