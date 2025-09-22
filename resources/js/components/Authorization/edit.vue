<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group">
                            <div class="col-md-2">
                                <label for="region">Region <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="regionDisable" required v-model="form.id_region"
                                        v-on:change="region()">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="dex">Délégation <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="dexDisable" required v-model="form.id_dex"
                                        v-on:change="dex()">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="cause">Exploitation <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Exploitation"
                                        autocomplete
                                        v-on:change="exploitation()"
                                        required
                                        v-model="form.id_exploitation"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.exploitations" />
                                </vs-select>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Matricule <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.matricule"
                                       required name="matricule" placeholder="Matricule">
                                <span class="help-block " v-if="form.errors.has('matricule')">
                                          <strong>{{form.errors.get('matricule')}}</strong>
                                    </span>
                            </div>
                        </div>
                        <div class="from-group">
                            <div class="col-md-6">
                                <label for="name">Nom <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom de l'électricien">
                                <span class="help-block " v-if="form.errors.has('name')">
                                          <strong>{{form.errors.get('name')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-3">
                                <label for="born_at">Date de naissance <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="born_at" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.born_at" :min="min" :max="now"
                                           required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('born_at')">
                                                    <strong>{{form.errors.has('born_at')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="contractor">Société <span style="color: red">*</span></label>
                                <select name="contractor" class="form-control" required v-model="form.id_contractor">
                                    <option v-if="items.contractors.length===0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.contractors" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="from-group">
                            <div class="col-md-3">
                                <label for="function">Fonction <span style="color: red">*</span></label>
                                <select name="function" class="form-control" required v-model="form.id_function">
                                    <option v-if="items.functions.length===0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.functions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="town">Ville <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.town"
                                       required name="town" placeholder="Ville Electricien">
                                <span class="help-block " v-if="form.errors.has('town')">
                                          <strong>{{form.errors.get('town')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-5">
                                <div class="col-md-11">
                                    <label for="name">Email </label>
                                    <input class="form-control" type="text" v-model="form.email" v-on:keyup="check"
                                           name="email" placeholder="Matricule">
                                    <span class="help-block " v-if="form.errors.has('email')">
                                          <strong>{{form.errors.get('email')}}</strong>
                                    </span>
                                </div>
                                <div class="col-md-1" v-if="match === null"></div>
                                <div class="col-md-1" style="margin-top: 20px" v-else-if="match"><i style="color:green;" class="fa fa-check"></i></div>
                                <div class="col-md-1" style="margin-top: 20px" v-else><i style="color:red;" class="fa fa-times-circle"></i></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Pièces jointes (documents, photos, etc ...)
                            </vs-divider>
                            <div class="col-md-12">
                                <label for="support">Support</label>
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
                            <div class="col-md-12" style="margin-top: -20px;">
                                <label for="comment">Commentaire</label>
                                <textarea name="comment" class="form-control" id="comment" v-model="form.comment"
                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12">
                                <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light"
                                        type="submit" :disabled="form.errors.any() || this.match===false">
                                    <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                    Enregistrer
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
                form: new Form({ 'id':null,'id_region':null,'id_dex':null,'id_exploitation':null,'name':null, 'id_function':null,
                    'email':null, 'born_at':null, 'id_contractor':null, 'town':null,'matricule':null,
                    'comment':null,'media':[{'name':null,'file':null,'extension':null}]}),
                items:null,
                user:null,
                tmp:null,
                min:null,
                now:null,
                index:null,
                regionDisable:false,
                dexDisable:false,
                match:null,
            }
        },
        beforeMount(){
            axios.get('/authorization/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    if(this.find(this.user.role,'region-authorization')) {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.user.town){
                                this.form.id_region = region.id;
                            }
                        });
                        this.regionDisable = true;
                        this.region();
                    }
                    if(this.find(this.user.role,'dex-authorization')) {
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
                        this.dex();
                    }
                    this.now = this.getFormatDate(this.addDays(new Date(),-15,"Y"));
                    this.min = this.getFormatDate(this.addDays(new Date(),-60,"Y"));
                    this.init();
                    console.clear();
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                this.form.post('../update')
                    .then(resp =>{
                        window.location.replace('/authorization/list/all');
                    })
                    .catch(err =>{
                        if (err.response.status === 500){
                            alert('Un problème est survenu avec le serveur');
                            // window.location.reload(true);
                        }
                        if (err.response.status === 413) {
                            alert('Fichier(s) chargé(s) supérieur(s) à 7 Mo');
                        }
                        console.log(err);
                    })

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
            addDays(date, pas,type) {
                return new Date(
                    type==="Y"?date.getFullYear()+pas:date.getFullYear(),
                    type==="M"?date.getMonth()+pas:date.getMonth(),
                    type==="D"?date.getDate()+pas:date.getDate(),
                    type==="h"?date.getHours()+pas:date.getHours(),
                    type==="m"?date.getMinutes()+pas:date.getMinutes(),
                    type==="s"?date.getSeconds()+pas:date.getSeconds(),
                    type==="milli"?date.getMilliseconds()+pas:date.getMilliseconds()
                );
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
            load(){
                window.location.reload(true);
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
            region(){
                this.form.id_dex = null;
                this.form.id_exploitation = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
                this.items.exploitations = tmp.exploitation;
            },
            dex(){
                this.form.id_exploitation = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.exploitations = tmp.exploitation;
            },
            exploitation(){
                let tmp = this.element(this.form.id_exploitation,this.tmp.exploitations);
                this.form.id_region = tmp.region.id;
                this.form.id_dex = tmp.dex.id;
            },
            validateEmail(email){
                var emailReg = new RegExp(/^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))/i);
                return emailReg.test(email);
            },
            check(item, index){
                if(this.form.email===null || this.form.email==='') this.match = null;
                else this.match = this.validateEmail(this.form.email);
            },
            addFile(){
                this.form.media.push({'name':null,'file':null,'extension':null});
            },
            removeFile(){
                this.form.media.pop();
            },
            //Fonctions Annexes
            Upper(text){
                return text.toUpperCase();
            },
            init(){
                    this.form.id = this.electrician.id;
                    this.form.id_region = this.electrician.id_region;
                    this.form.id_dex = this.electrician.id_dex;
                    this.form.id_exploitation = this.electrician.id_exploitation;
                    this.form.name = this.electrician.name;
                    this.form.id_function = this.electrician.id_function;
                    this.form.email = this.electrician.email;
                    this.form.born_at = this.electrician.born_at;
                    this.form.id_contractor = this.electrician.id_contractor;
                    this.form.town = this.electrician.town;
                    this.form.matricule = this.electrician.matricule;
                    this.form.comment = this.electrician.comment;
                    this.form.matricule = this.electrician.matricule;

            }
        },
        props:['electrician'],
    }
</script>

<style scoped>

</style>