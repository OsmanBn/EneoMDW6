<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit()">
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="name">Nom <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom de la tâche">
                                <span class="help-block " v-if="form.errors.has('name')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-2">
                                <label for="count">Nombre <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.count" min="1"
                                       required name="count" placeholder="? de fois">
                                <span class="help-block " v-if="form.errors.has('count')">
                                    <strong>{{form.errors.get('count')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Domaine <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Secteur"
                                        autocomplete
                                        required
                                        v-model="form.id_processus"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name+' ('+item.domaine.name+')'" v-for="(item,index) in items.secteurs" />
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-4">
                                <label for="group" v-show="!person">Agent <span style="color: red">*</span></label>
                                <label for="group" v-show="person">Groupe <span style="color: red">*</span></label>
                                <label for="person"  style="float:right;">
                                    <vs-checkbox
                                            style="color: grey; font-style: italic; font-size: small"
                                            icon="person"
                                            :disabled="items.unique"
                                            v-on:change="form.id_group = null"
                                            v-model="person"
                                    >
                                        Groupes
                                    </vs-checkbox>
                                </label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Groupe"
                                        autocomplete
                                        :disabled="items.unique"
                                        :required="person"
                                        v-show="person"
                                        v-model="form.id_group"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name+' ('+item.users.length+' membres)'" v-for="(item,index) in items.groups" />
                                </vs-select>
                                <vs-select
                                        placeholder="Personnes ..."
                                        class="selectExample"
                                        label-placeholder="Personnes"
                                        autocomplete
                                        :disabled="items.unique"
                                        :required="!person"
                                        v-show="!person"
                                        v-model="form.id_group"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name+' ('+item.users[0].town+')'" v-for="(item,index) in items.persons" />
                                </vs-select>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Superviseur (n+1) <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Superviseur"
                                        autocomplete
                                        required
                                        v-model="form.id_supervision"
                                        width="100%"
                                >
                                    <vs-select-item :key="0" :value="0" text="Aucun"/>
                                    <hr style="margin-bottom: -3px; margin-top: -2px">
                                    <vs-select-item :key="index+1" :value="item.id" :text="item.name" v-for="(item,index) in items.users" />
                                </vs-select>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Directeur <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Directeur"
                                        autocomplete
                                        required
                                        v-model="form.id_escalade"
                                        width="100%"
                                >
                                    <vs-select-item :key="0" :value="0" text="Aucun"/>
                                    <hr style="margin-bottom: -3px; margin-top: -2px">
                                    <vs-select-item :key="index+1" :value="item.id" :text="item.name" v-for="(item,index) in items.users" />
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="name">Frequence <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Frequence"
                                        autocomplete
                                        v-on:change="notifyFreq"
                                        required
                                        v-model="form.id_frequence"
                                        width="100%"
                                >
                                    <vs-select-item :key="0" :value="0" text="Une seule fois"/>
                                    <hr style="margin-bottom: -3px; margin-top: -2px">
                                    <vs-select-item :key="index+1" :value="item.id" :text="item.name+' ('+
                                        (Math.floor(item.number_day) !== 0?
                                            Math.floor(item.number_day)+(Math.floor(item.number_day) === 1?
                                                ' jour ':' jours '):'')+
                                        (Math.floor(Math.abs(100*item.number_day-100*Math.floor(item.number_day))) !== 0?
                                            Math.floor(Math.abs(100*item.number_day-100*Math.floor(item.number_day)))+(
                                                Math.floor(Math.abs(100*item.number_day-100*Math.floor(item.number_day))) === 1?
                                                ' heure':' heures'):'')+')'"
                                                    v-for="(item,index) in items.frequences" />
                                    <hr style="margin-bottom: -3px; margin-top: -2px">
                                    <vs-select-item :key="-1" :value="-1" text="Nouvelle +"/>
                                </vs-select>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Date début <span style="color: red">*</span></label>
                                <input class="form-control" type="datetime-local" v-model="form.date"
                                       required name="date" :max="form.date_fin">
                                <span class="help-block " v-if="form.errors.has('date')">
                                    <strong>{{form.errors.get('date')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-2">
                                <label for="count">Durée tâche <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.delai" min="1"
                                       required name="delai" placeholder="Jour">
                                <span class="help-block " v-if="form.errors.has('delai')">
                                    <strong>{{form.errors.get('delai')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="name">Alerte <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Alerte"
                                        autocomplete
                                        v-on:change="notifyAlert"
                                        required
                                        v-model="form.id_alert"
                                        width="100%"
                                >
                                    <vs-select-item :key="0" :value="0" text="Aucune alerte"/>
                                    <hr style="margin-bottom: -3px; margin-top: -2px">
                                    <vs-select-item :key="index+1" :value="item.id" :text="item.name" v-for="(item,index) in items.alerts" />
                                    <hr style="margin-bottom: -3px; margin-top: -2px">
                                    <vs-select-item :key="-1" :value="-1" text="Nouvelle +"/>
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group" v-show="form.id_frequence == -1">
                            <div class="col-md-6">
                                <label for="frequence">Nom frequence <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.frequence"
                                       :required="form.id_frequence==-1" name="name" placeholder="Nom de la frequence">
                                <span class="help-block " v-if="form.errors.has('frequence')">
                                    <strong>{{form.errors.get('frequence')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <label for="number_day">Nombre de jour <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.day" :min="0"
                                       :required="form.id_frequence==-1"  name="number_day" placeholder="Nombre de jours">
                                <span class="help-block " v-if="form.errors.has('day')">
                                                <strong>{{form.errors.get('day')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-2">
                                <label for="number_day">Nombre d'heure <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.hour" :min="0" :max="23"
                                       :required="form.id_frequence==-1"  name="number_day" placeholder="Nombre de jours">
                                <span class="help-block " v-if="form.errors.has('hour')">
                                                <strong>{{form.errors.get('hour')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-4" v-show="form.id_frequence == 0">
                                <label for="date_fin">Date fin <span style="color: red">*</span></label>
                                <input class="form-control" type="datetime-local" v-model="form.date_fin"
                                       :required="form.id_frequence == 0" name="date_fin" :min="form.date">
                                <span class="help-block " v-if="form.errors.has('date_fin')">
                                    <strong>{{form.errors.get('date_fin')}}</strong>
                                </span>
                            </div>
                            <div :class="'col-md-'+(form.id_frequence == 0?'4':'6')" v-show="form.id_alert == -1">
                                <label for="frequence">Nom alerte <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.alert"
                                       :required="form.id_alert==-1" name="name" placeholder="Nom de l'alerte">
                                <span class="help-block " v-if="form.errors.has('alert')">
                                    <strong>{{form.errors.get('alert')}}</strong>
                                </span>
                            </div>
                            <div :class="'col-md-'+(form.id_frequence == 0?'2':'3')" v-show="form.id_alert == -1">
                                <label for="number_day">Jour <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.number" :min="0"
                                       :required="form.id_alert==-1"  name="number_day" placeholder="Jours">
                                <span class="help-block " v-if="form.errors.has('number')">
                                    <strong>{{form.errors.get('number')}}</strong>
                                </span>
                            </div>
                            <div :class="'col-md-'+(form.id_frequence == 0?'2':'3')" v-show="form.id_alert == -1">
                                <label for="icon">Quand <span style="color: red">*</span></label>
                                <vs-select
                                        class="selectExample"
                                        placeholder="Après ou avant"
                                        label-placeholder="icon"
                                        autocomplete
                                        :required="form.id_alert==-1"
                                        v-model="form.rapport"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.value" :text="item.text" v-for="(item,index) in rapports"/>
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="support">Support document</label>
                                <div class="row" v-for="(row,index) in form.media">
                                    <div class="col-md-6">
                                        <input :name="'name-'+index" type="text" :placeholder="'Nom du document N°'+(index+1)"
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
                                <label for="comment">Description</label>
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
                                    <i v-else="form.submitting" class="fa fa-save"></i>
                                    Sauvegarde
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
        name: "objectif",
        data() {
            return {
                form: new Form({'name':null,'count':1,'id_processus':null,'id_group':null,'id_supervision':null,'hour':0,
                    'id_escalade':null,'id_frequence':null,'date':null, 'id_alert':null,'frequence':null, 'rapport':null,
                    'media':[{'name':null,'file':null,'extension':null}],'number_day':null,'alert':null,'number':null,
                    'date_fin':null,'delai':null,'id':null,'comment':null}),
                items:null,
                user:null,
                tmp:null,
                person:false,
                doubleSend:false,
                time:6000,
                color:'#2C75FF',
                rapports: [
                    {
                        'text':'Avant deadline',
                        'value':-1
                    },
                    {
                        'text':'Après génération',
                        'value':1
                    }
                ],
            }
        },
        beforeMount(){
            axios.get('/todolist/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    if(this.items.persons.length === undefined){
                        let table = Object.entries(this.items.persons);
                        let users = [];
                        table.forEach( item =>{
                            users.push(item[1]);
                        });
                        this.items.persons = users;
                    }
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                    this.init();
                }).catch(err =>{
                console.log(err);
            });
        },
        methods: {
            submit() {
                if(this.form.id_frequence === -1){
                    if(this.form.day === 0 && this.form.hour === 0) return alert('Vous devez mettre un temps de fréquence');
                    let hour;
                    if(this.form.hour < 10) hour = '0'+this.form.hour;
                    else hour = this.form.hour;
                    this.form.number_day = this.form.day+'.'+hour;
                }
                if(this.form.id_frequence === 0)
                    if(new Date(this.form.date_fin).getTime() < new Date().getTime())
                        return alert('La date de fin est inférieure à la date actuelle');
                this.doubleSend = true;
                this.form.post('/todolist/admin/updateskeleton')
                    .then(resp =>{
                        this.doubleSend = false;
                        console.log(resp.data);
                        window.location.replace('/todolist/admin/skeleton');
                    })
                    .catch(err =>{
                        this.doubleSend = false;
                        if (err.response.status === 500) {
                            alert('Serveur inaccessible');
                            // window.location.reload(true);
                        }
                        console.log(err);
                    })

            },
            notifyFreq(){
                if(this.form.id_frequence === -1)this.$vs.notify({
                    text:"Les valeurs négatives seront converties en positives",
                    color:this.color,
                    time:this.time,
                });
                this.updateDate();
            },
            notifyAlert(){
                if(this.form.id_alert === -1)this.$vs.notify({
                    text:"L'heure de notification par défaut est de 06:00.\n" +
                        "Les valeurs négatives seront considérées positives.",
                    color:this.color,
                    time:2.5*this.time,
                })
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
            },
            getFormatDate(date){
                let finish;
                finish = date.getFullYear()+'-';
                if(date.getMonth()+1<10) finish += '0'+(date.getMonth()+1)+'-';
                else finish += (date.getMonth()+1)+'-';
                if(date.getDate()+1<10) finish += '0'+date.getDate();
                else finish += date.getDate();
                finish +='T';
                if(date.getHours()+1<10) finish += '0'+date.getHours();
                else finish += date.getHours();
                finish += ':';
                if(date.getMinutes()+1<10) finish += '0'+date.getMinutes();
                else finish += date.getMinutes();
                return finish;
            },
            updateDate(){
                if(this.form.id_frequence !== 0) this.form.date_fin = null;
                else this.form.date_fin = this.getFormatDate(new Date(this.task.current_deadline));
            },
            init(){
                this.form.id = this.task.id;
                this.form.name = this.task.name;
                this.form.count = this.task.count;
                this.form.delai = this.task.delai;
                this.form.id_processus = this.task.id_processus;
                this.person = this.task.person;
                this.form.id_group = this.task.id_group;
                this.form.id_supervision = this.task.id_supervision;
                this.form.id_escalade = this.task.id_escalade;
                this.form.id_frequence = this.task.id_frequence;
                if(this.task.id_frequence === 0)this.form.date_fin = this.getFormatDate(new Date(this.task.current_deadline));
                this.form.date = this.getFormatDate(new Date(this.task.current_deadline));
                this.form.id_alert = this.task.id_alert;
                this.form.comment = this.task.comment;
            }
        },
        props:['task'],
    }
</script>

<style scoped>

</style>