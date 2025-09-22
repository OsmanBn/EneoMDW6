<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-2">
                                <label for="region">Region <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="regionDisable" required
                                        v-on:change="region()" v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="dex">DEX</label>
                                <select name="dex" class="form-control" :disabled="dexDisable"
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="agence">Agence</label>
                                <select name="agence" class="form-control" :disabled="agenceDisable"
                                        v-on:change="agence()" v-model="form.id_agence">
                                    <option v-if="items.agences.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.agences" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="date">Date de requête <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control" :max="now"
                                           placeholder="dd/mm/yyyy" v-model="form.date"  :disabled="!kam"
                                           id="datepicker-autoclose" required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date')">
                                                    <strong>{{form.errors.has('date')}}</strong>
                                                </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="client">Nom client CMS</label>
                                <input class="form-control" name="client" v-model="form.client"
                                       type="text" disabled
                                       placeholder="Nom du client dans CMS">
                                <span class="help-block " v-if="form.errors.has('client')">
                                    <strong>{{form.errors.get('client')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="group">Regroupement <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Activité"
                                        autocomplete
                                        required
                                        :disabled="!kam"
                                        v-model="form.id_client"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.clients" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="service_no">Numéro de contrat <i v-if="search" style="color:blue" class="fa fa-refresh fa-spin"></i>
                                    <span style="color:red" v-show="exit">
                                    (contrat inexistant)</span></label>
                                <input type="text" name="service_no" class="form-control" maxlength="9" minlength='9' id="service_no"
                                       v-model="form.service_no" placeholder="Numéro de contrat"  v-on:keyup="norme" :disabled="service_no">
                                <span class="help-block " v-if="form.errors.has('service_no')">
                                                    <strong>{{form.errors.has('service_no')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="phone">N° de téléphone</label>
                                <input class="form-control" name="phone" v-model="form.phone"
                                       type="text"
                                       placeholder="Numéro du client">
                                <span class="help-block " v-if="form.errors.has('phone')">
                                    <strong>{{form.errors.get('phone')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-4">
                                <label for="costumer">Type client <span style="color: red">*</span></label>
                                <select name="costumer" class="form-control" v-model="form.costumer_type" required :disabled="!kam">
                                    <option v-if="items.costumers.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.costumers" :value="item.name">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="kam">KAM du client</label>
                                <input class="form-control" name="kam" v-model="form.kam"
                                       type="text" disabled
                                       placeholder="Nom du KAM du client">
                                <span class="help-block " v-if="form.errors.has('kam')">
                                    <strong>{{form.errors.get('kam')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="type">Type requête <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Type requête"
                                        autocomplete
                                        required
                                        :disabled="!kam"
                                        v-model="form.id_type"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.types" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="type">Résolu</label>
                                <select name="type" :style="form.resolve==='RESOLU'?'background-color: #bfffdb':
                                form.resolve==='TERMINE'?'background-color: orange':'background-color: #ffabd2'"
                                        class="form-control" v-model="form.resolve" required>
                                    <option value="INSTANCE">INSTANCE</option>
                                    <option :disabled="kam" selected value="TERMINE">TERMINE</option>
                                    <option v-if="kam" value="RESOLU">CLOS</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="support">Support document</label>
                                <div class="row" v-for="(row,index) in form.media">
                                    <div class="col-md-6">
                                        <input :name="'name-'+index" type="text" :placeholder="'Nom du support N°'+(index+1)"
                                               class="form-control" v-model="row.name">
                                        <span class="help-block " v-if="form.errors.has('name-'+index)">
                                                <strong>{{form.errors.get('name-'+index)}}</strong>
                                            </span>
                                    </div>

                                    <div class="col-md-5">
                                        <input :name="'file-'+index" :id="'file-'+index" type="file" v-on:input="file(index)"
                                               class="form-control" :ref="row.file">
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addFile" v-show="index == 0"
                                         style=" float: left; text-align: center;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removeFile" v-show="index == 1"
                                         style=" float: left; text-align: center;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Commentaire</label>
                                <textarea name="comment" class="form-control" v-model="form.comment"
                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12">
                                <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light"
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
                form: new Form({'id':null,'id_region': null, 'id_dex':null,'id_agence':null,'date':null,'service_no':null,'client':null,
                    'id_client':null,'id_type':null,'costumer_type':null,'date_update':null,'kam':null,'resolve':null,'comment':null,'old':null,
                    'phone':null,'media':[{'name':null,'file':null,'extension':null}],}),
                items:null,
                tmp:null,
                search:false,
                exit:false,
                user:null,
                service_no:false,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
                now:null,
                kam:false,
            }
        },
        beforeMount(){
            axios.get('/gc/data',{params:{assign:false}})
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.kam = this.items.kam;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                    this.now = this.getFormatDate(new Date());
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
            this.now = this.getFormatDate(new Date());
            this.init();
        },
        methods: {
            submit(form) {
                if((this.form.service_no+'').length !== 9 && (this.form.service_no+'').length !== 0)
                    if(!confirm('Le contrat semble incorrect, voulez-vous continuer ?')) return;
                this.form.date_update = this.now;
                if(this.form.id_agence === null || this.form.id_agence === undefined) this.form.id_agence = 0;
                if(this.form.id_dex === null || this.form.id_dex === undefined) this.form.id_dex = 0;
                this.form.post('/gc/update-request')
                    .then(resp =>{
                        if(this.user.profil === 'kam-gc') window.location.replace('/gc/list-request');
                        if(this.user.profil === 'tech-gc') window.location.replace('/gc/my');
                        else window.location.replace('/gc/list');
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
            norme(){
                this.exit = false;
                this.form.id_agence = null;
                this.form.id_dex = null;
                this.form.id_region = null;
                this.form.client = null;
                this.form.service_no =  parseInt($("#service_no").val());
                if(Number.isNaN(this.form.service_no)) this.form.service_no = null;
                if((this.form.service_no+'').length === 9){
                    this.search = true;
                    axios.get('/gc/getcms',{
                        params:{
                            service_no:this.form.service_no,
                        }
                    }).then(resp =>{
                        this.search = false;
                        if(resp.data.item === null || resp.data.item.length === 0){
                            this.exit = true;
                            return;
                        }
                        this.form.id_agence = resp.data.item[0].agence;
                        this.form.client = resp.data.item[0].name;
                        this.agence();
                    }).catch(err =>{
                        console.log(err);
                        this.search = false;
                    })
                }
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
            init(){
                this.form.id = this.gc.id;
                this.form.id_region = this.gc.id_region;
                this.form.id_dex = this.gc.id_dex;
                this.form.id_agence = this.gc.id_agence;
                this.form.service_no = this.gc.complaint.service_no;
                this.form.complaint_type = this.gc.complaint.complaint_type;
                this.form.date = this.getFormatDate(new Date(this.gc.complaint.date));
                this.form.client = this.gc.complaint.client;
                this.form.phone = this.gc.complaint.phone;
                this.form.id_client = this.gc.id_client;
                this.form.kam = this.gc.kam.name;
                this.form.costumer_type = this.gc.complaint.costumer_type;
                this.form.id_type = this.gc.complaint.id_type;
                this.form.resolve = this.gc.resolve;
                this.form.comment = this.gc.complaint.comment;
                this.form.old = this.gc.complaint.comment;
                if(this.form.service_no !== null) this.service_no = true;
            },
            file(index){
                $('#file-'+index).change(e =>{
                    var fileReader = new FileReader();
                    var split = e.target.files[0].name.split('.');
                    this.form.media[index].extension = split[split.length-1];
                    fileReader.readAsDataURL(e.target.files[0]);
                    fileReader.onload = (e)=>{
                        if(e.total/(Math.pow(1024,2))>=7.5) alert('Le fichier est volumineux');
                        else this.form.media[index].file = e.target.result;
                    }

                });
            },
            addFile(){
                this.form.media.push({'name':null,'file':null,'extension':null});
            },
            removeFile(){
                this.form.media.pop();
            }
        },
        props:['gc'],
    }
</script>

<style scoped>

</style>