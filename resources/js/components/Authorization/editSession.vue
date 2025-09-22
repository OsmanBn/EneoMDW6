<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group">
                            <div class="col-md-2">
                                <label for="region">Region <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="regionDisable" required v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="name">Référence du thème <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.code"
                                       required name="code" placeholder="Référence de la session">
                                <span class="help-block " v-if="form.errors.has('code')">
                                          <strong>{{form.errors.get('code')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Nom <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom de la session">
                                <span class="help-block " v-if="form.errors.has('name')">
                                          <strong>{{form.errors.get('name')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-3">
                                <label for="cause">Schéma formation <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Schéma Formation"
                                        v-on:change="schema()"
                                        autocomplete
                                        required
                                        v-model="form.id_training"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.trainings" />
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="name">Population ciblée<span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="type" disabled
                                       required name="name" placeholder="Nom de la session">
                                <span class="help-block " v-if="form.errors.has('type')">
                                          <strong>{{form.errors.get('type')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-3">
                                <label for="cause">Objectif du thème <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Objectif de la session"
                                        autocomplete
                                        required
                                        v-model="form.id_purpose"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.purposes" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="born_at">Date de formation <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.date" :min="min" :max="now"
                                           required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date')">
                                                    <strong>{{form.errors.has('date')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="name">Objectif Schéma Formation<span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="purpose" disabled
                                       required name="name" placeholder="Objectif initial du schéma">
                                <span class="help-block " v-if="form.errors.has('purpose')">
                                          <strong>{{form.errors.get('purpose')}}</strong>
                                    </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="cause">Thème Prolongation de <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Schéma Formation"
                                        autocomplete
                                        required
                                        v-model="form.id_parent"
                                        width="100%"
                                >
                                    <vs-select-item key="1" value="0" text="Aucun antécédent"/>
                                    <vs-select-item :key="index+1" :value="item.id" :text="item.name" v-for="(item,index) in items.sessions" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="cause">Habilitation maximum <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Habilitation"
                                        autocomplete
                                        required
                                        v-model="form.id_habilitation"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.habilitations" />
                                </vs-select>
                            </div>
                            <div class="col-md-4">
                                <label for="cause">Centre de formation <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Centre"
                                        autocomplete
                                        required
                                        v-model="form.id_center"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.centers" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="hour">Heure <span style="color: red">*</span></label>
                                <input class="form-control" type="time" v-model="form.hour"
                                       required name="hour" placeholder="Heure de formation">
                                <span class="help-block " v-if="form.errors.has('hour')">
                                          <strong>{{form.errors.get('hour')}}</strong>
                                    </span>

                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="duration">Durée de formation (Jr) <span style="color: red">*</span></label>
                                <input class="form-control" min="0" step="1"  type="number" v-model="form.duration"
                                       required name="duration" placeholder="(On Days)">
                                <span class="help-block " v-if="form.errors.has('duration')">
                                          <strong>{{form.errors.get('duration')}}</strong>
                                    </span>

                            </div>
                            <div class="col-md-3">
                                <label for="mark">Note sur ? <span style="color: red">*</span></label>
                                <input class="form-control" min="0" step="1" type="number" v-model="form.mark"
                                       required name="duration" placeholder="Barème de note">
                                <span class="help-block " v-if="form.errors.has('mark')">
                                          <strong>{{form.errors.get('mark')}}</strong>
                                    </span>

                            </div>
                            <div class="col-md-3">
                                <label for="start_at">Date de prise d'effet <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control" v-on:change="end_date()"
                                           placeholder="dd/mm/yyyy" v-model="form.start_at" :min="recent" :max="max" required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date')">
                                                    <strong>{{form.errors.has('date')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="end_at">Date de fin <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.end_at" disabled required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('end_at')">
                                                    <strong>{{form.errors.has('end_at')}}</strong>
                                                </span>
                                </div>
                            </div>
                        </div>
                        <div class="from-group">
                            <div class="col-md-4">
                                <label for="name">Nom du Formateur <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.trainer"
                                       required name="trainer" placeholder="Nom du Formateur">
                                <span class="help-block " v-if="form.errors.has('trainer')">
                                          <strong>{{form.errors.get('trainer')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-4">
                                <label for="place">Lieu de formation <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.place"
                                       required name="place" placeholder="Lieu de formation">
                                <span class="help-block " v-if="form.errors.has('place')">
                                          <strong>{{form.errors.get('place')}}</strong>
                                    </span>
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
                                        type="submit" :disabled="form.errors.any()">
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
                form: new Form({'id':null,'id_region':null,'start_at':null,'end_at':null,'mark':20,'name':null,'id_training':null,'id_purpose':null,
                    'id_parent':null,'id_habilitation':null,'date':null,'hour':null,'duration':null,'code':null,'trainer':null,
                    'id_center':null,'place':null,'comment':null,'media':[{'name':null,'file':null,'extension':null}]}),
                items:null,
                user:null,
                tmp:null,
                min:null,
                now:null,
                recent:null,
                max:null,
                index:null,
                type:null,
                purpose:null,
                regionDisable:false,
                dexDisable:false,
                match:null,
                validity:null,
            }
        },
        beforeMount(){
            axios.get('/authorization/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    this.items.habilitations = this.items.habilitations.filter((value) => value.level>200);
                    if(this.find(this.user.role,'region-authorization')) {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.user.town){
                                this.form.id_region = region.id;
                            }
                        });
                        this.regionDisable = true;
                    }
                    if(this.find(this.user.role,'dex-authorization')) {
                        this.items.dexes.forEach(dex =>{
                            if(dex.name === this.user.town){
                                this.form.id_region = this.form.id_dex.region.id;
                            }
                        });
                        this.regionDisable = true;
                    }
                    this.now = this.getFormatDate(new Date());
                    this.min = this.getFormatDate(this.addDays(new Date(),-1,"Y"));
                    this.recent = this.getFormatDate(this.addDays(new Date(),-3,"M"));
                    this.max = this.getFormatDate(this.addDays(new Date(),+1,"Y"));
                    this.init();
                    console.clear();
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                this.form.post('/authorization/updatesession')
                    .then(resp =>{
                        window.location.replace('/authorization/session');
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
            schema(){
                let tmp = this.element(this.form.id_training,this.tmp.trainings);
                this.type =   tmp.type.name;
                this.validity =   tmp.validity;
                this.purpose =   tmp.purpose.name;
                this.form.id_purpose = tmp.purpose.id;
                this.end_date();
            },
            //Fonctions Annexes
            Upper(text){
                return text.toUpperCase();
            },
            end_date(){
                if(this.form.id_training===null || this.form.id_training===undefined || this.form.start_at ===null) return this.form.end_at = null;
                else return this.form.end_at = this.getFormatDate(this.addDays(new Date(this.form.start_at),this.validity,"M"));
            },
            init(){
                this.form.id = this.session.id;
                this.form.id_region = this.session.id_region;
                this.form.start_at = this.session.start_at;
                this.form.end_at = this.session.end_at;
                this.form.mark = this.session.mark;
                this.form.name = this.session.name;
                this.form.id_training = this.session.id_training;
                this.form.id_purpose = this.session.id_purpose;
                this.form.id_parent = this.session.id_parent;
                this.form.id_habilitation = this.session.id_habilitation;
                this.form.date = this.session.date;
                this.form.hour = this.session.hour;
                this.form.duration = this.session.duration;
                this.form.code = this.session.code;
                this.form.trainer = this.session.trainer;
                this.form.id_center = this.session.id_center;
                this.form.place = this.session.place;
                this.form.comment = this.session.comment;
                this.schema();
            },
        },
        props:['session'],
    }
</script>

<style scoped>

</style>