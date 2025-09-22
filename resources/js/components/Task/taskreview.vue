<template>
    <div>
        <vs-row vs-justify="center" style="margin-top: 5%">
            <vs-col type="flex" vs-justify="center" vs-align="center" vs-w="10">
                <form class="form-horizontal m-t-20" @submit.prevent="submit()">
                    <vs-card class="cardx">
                        <div slot="header">
                            <h3 style="color: #337ab7; font-weight: bold;">
                                {{titles[index].name}}
                            </h3>
                        </div>
                        <div style="font-size: 170%" class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                        <div v-if="index === 0">
                                            <div class="form-group">
                                                <div class="col-md-8">
                                                    <label for="name">Nom de la tâche <span style="color: red">*</span></label>
                                                    <input class="form-control" type="text" v-model="form.name" v-on:keyup="synchro"
                                                           required name="name" placeholder="Nom de la tâche">
                                                    <span class="help-block " v-if="form.errors.has('name')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="name">Domaine <span style="color: red">*</span></label>
                                                    <vs-select
                                                            placeholder="Recherche ..."
                                                            class="selectExample"
                                                            label-placeholder="Secteur"
                                                            autocomplete
                                                            v-on:change="synchro"
                                                            required
                                                            v-model="form.id_processus"
                                                            width="100%"
                                                    >
                                                        <vs-select-item :key="index" :value="item.id" :text="item.name+' ('+item.domaine.name+')'" v-for="(item,index) in items.secteurs" />
                                                    </vs-select>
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
                                        </div>
                                        <div class="form-group" v-if="index === 1">
                                            <div class="col-md-4">
                                                <label for="group" v-show="!person">Agent <span style="color: red">*</span></label>
                                                <label for="group" v-show="person">Groupe <span style="color: red">*</span></label>
                                                <label for="person"  style="float:right;">
                                                    <vs-checkbox
                                                            style="color: grey; font-style: italic; font-size: small"
                                                            icon="person"
                                                            :disabled="items.unique"
                                                            v-on:change="form.id_group = []"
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
                                                        multiple
                                                        v-on:change="synchro"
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
                                                        multiple
                                                        v-on:change="synchro"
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
                                                        v-on:change="synchro"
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
                                                        v-on:change="synchro"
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
                                        <div v-if="index === 2">
                                            <div class="form-group">
                                                <div class="col-md-5">
                                                    <label for="frequence">Frequence <span style="color: red">*</span></label>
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
                                                    <label for="date">Date début <span style="color: red">*</span></label>
                                                    <input class="form-control" type="datetime-local" v-model="form.date"
                                                           required name="date" :max="form.date_fin" v-on:keyup="synchro">
                                                    <span class="help-block " v-if="form.errors.has('date')">
                                    <strong>{{form.errors.get('date')}}</strong>
                                </span>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="count">Durée tâche <span style="color: red">*</span></label>
                                                    <input class="form-control" type="number" v-model="form.delai" min="1"
                                                           required name="delai" placeholder="Jour" v-on:keyup="synchro">
                                                    <span class="help-block " v-if="form.errors.has('delai')">
                                    <strong>{{form.errors.get('delai')}}</strong>
                                </span>
                                                </div>
                                            </div>
                                            <div class="form-group" v-show="form.id_frequence === -1">
                                                <div class="col-md-6">
                                                    <label for="frequence">Nom frequence <span style="color: red">*</span></label>
                                                    <input class="form-control" type="text" v-model="form.frequence" v-on:keyup="synchro"
                                                           :required="form.id_frequence===-1" name="frequence" placeholder="Nom de la frequence">
                                                    <span class="help-block " v-if="form.errors.has('frequence')">
                                                        <strong>{{form.errors.get('frequence')}}</strong>
                                                    </span>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="day">Nombre de jour <span style="color: red">*</span></label>
                                                    <input class="form-control" type="number" v-model="form.day" :min="0"  v-on:keyup="synchro"
                                                           :required="form.id_frequence===-1"  name="day" placeholder="Nombre de jours">
                                                    <span class="help-block " v-if="form.errors.has('day')">
                                                    <strong>{{form.errors.get('day')}}</strong>
                                                </span>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="hour">Nombre d'heure <span style="color: red">*</span></label>
                                                    <input class="form-control" type="number" v-model="form.hour" :min="0" :max="23" v-on:keyup="synchro"
                                                           :required="form.id_frequence===-1"  name="hour" placeholder="Nombre d'heure">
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
                                                           :required="form.id_alert==-1"  name="number" placeholder="Jours">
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
                                        </div>
                                        <div  v-if="index === 3">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label for="count">Nombre d'occurence<span style="color: red">*</span></label>
                                                    <input class="form-control" type="number" v-model="form.count" min="1"
                                                           required name="count" placeholder="Combien de fois" v-on:keyup="synchro">
                                                    <span class="help-block " v-if="form.errors.has('count')">
                                                        <strong>{{form.errors.get('count')}}</strong>
                                                    </span>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="regroupement">Synchronisation <span style="color: red">*</span></label>
                                                    <select name="regroupement" class="form-control" required v-model="form.transfert">
                                                        <option :value="true">Synchroniser</option>
                                                        <option :value="false">Ne pas Synchroniser</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div  v-if="index === 4">
                                            <div class="form-group">
                                                <div class="col-md-6">
                                                    <label for="alert">Alerte <span style="color: red">*</span></label>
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
                                            <div class="form-group" v-show="form.id_alert === -1">
                                                <div class="col-md-6">
                                                    <label for="frequence">Nom alerte <span style="color: red">*</span></label>
                                                    <input class="form-control" type="text" v-model="form.alert" v-on:keyup="synchro"
                                                           :required="form.id_alert===-1" name="frequence" placeholder="Nom de l'alerte">
                                                    <span class="help-block " v-if="form.errors.has('alert')">
                                    <strong>{{form.errors.get('alert')}}</strong>
                                </span>
                                                </div>
                                                <div class="col-md-3" >
                                                    <label for="number_day">Jour <span style="color: red">*</span></label>
                                                    <input class="form-control" type="number" v-model="form.number" :min="0" v-on:keyup="synchro"
                                                           :required="form.id_alert===-1"  name="number" placeholder="Jours">
                                                    <span class="help-block " v-if="form.errors.has('number')">
                                    <strong>{{form.errors.get('number')}}</strong>
                                </span>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="icon">Quand <span style="color: red">*</span></label>
                                                    <vs-select
                                                            class="selectExample"
                                                            placeholder="Après ou avant"
                                                            label-placeholder="icon"
                                                            autocomplete
                                                            :required="form.id_alert===-1"
                                                            v-model="form.rapport"
                                                            width="100%"
                                                    >
                                                        <vs-select-item :key="index" :value="item.value" :text="item.text" v-for="(item,index) in rapports"/>
                                                    </vs-select>
                                                </div>
                                            </div>
                                        </div>
                                        <div  v-if="index === 5">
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
                                                             @click="addFile" v-show="index === 0"
                                                             style=" float: left; text-align: center;">
                                                            <i class="fa fa-plus"></i></div>
                                                        <div class="btn btn-icon btn-danger btn-rounded"
                                                             @click="removeFile" v-show="index === 1"
                                                             style=" float: left; text-align: center;">
                                                            <i class="fa fa-minus"></i></div>
                                                        <br><br><br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="form-group">
                                            <div class="col-md-12" style="text-align: justify;">
                                                <span style="color:grey; font-style:italic;font-size:90%">
                                                    {{titles[index].desc}}
                                                </span>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div slot="footer">
                            <vs-row style="margin-top: 8%;">
                                <span style="color: black; position:absolute; bottom: 15px; left:7px;"><vs-button @click="crementale(-1)" :disabled="preview" color="rgb(177, 177, 177)" type="filled" >< Précédent</vs-button></span>
                                <span style="color: black; font-weight: bold; position:absolute; bottom: 15px; right:7px" v-show="!create"><vs-button @click="crementale(1)" :disabled="!next" color="success" type="gradient">Suivant ></vs-button></span>
                                <span style="color: black; font-weight: bold; position:absolute; bottom: 15px; right:7px" v-show="create"><vs-button @click="submit" :disabled="!next" color="success" type="gradient"><i v-if="form.submitting" class="fa fa-refresh fa-spin"></i> Créer </vs-button></span>
                            </vs-row>
                        </div>
                    <br><br>
                </vs-card>
                </form>
            </vs-col>
        </vs-row>
    </div>
</template>

<script>
    import Form from 'acacha-forms'

    export default {
        name: "objectif",
        data() {
            return {
                form: new Form({'name':null,'count':1,'id_processus':null,'id_group':[],'id_supervision':null,'hour':0,
                    'id_escalade':null,'id_frequence':null,'date':null, 'id_alert':null,'frequence':null, 'rapport':null,
                    'media':[{'name':null,'file':null,'extension':null}],'number_day':null,'alert':null,'number':null,
                    'transfert':false, 'date_fin':null,'delai':null,'day':null,'comment':null}),
                items:null,
                user:null,
                tmp:null,
                person:false,
                create:false,
                doubleSend:false,
                time:10000,
                preview:true,
                next:false,
                index:0,
                titles:[
                    {
                        'name':'Identification',
                        'desc': '',
                    },
                    {
                        'name':'Affectation',
                        'desc':'Agent: L\'agent à qui vous voulez affecter la tâche;\n' +
                            'selectionner Groupes si vous voulez affecter à plusieurs personnes.\n' +
                            'Superviseur (n+1): Celui qui recevra les alertes en cas de non réalisation'
                    },
                    {
                        'name':'Fréquence',
                        'desc':'Fréquence: La fréquence à laquelle vous devez répéter la tâche.\n' +
                            'Date début: La date à laquelle la tâche prend effet.\n' +
                            'Durée tâche: La durée d\'exécution de la tâche'
                    },
                    {
                        'name':'Occurence',
                        'desc': 'Le nombre de fois que vous devez faire la même action pour achever complètement la tâche. Exple: Vous devez faire (02) visites de chantier par mois, le chiffre 2 est la valeur demandée.\n'+
                                'Synchronisation: Permet d\'assigner à un groupe de personne la même tâche (Une tâche pour plusieurs personnes)'
                    },
                    {
                        'name':'Alerte',
                        'desc': "En cas d'oublie, quand aimeriez vous qu'on vous rappelle que vous n'avez pas exécuté la tâche au cas où elle n'est pas clôturée?"
                    },
                    {
                        'name':'Supports et documents',
                        'desc':"Pour une tâche qui nécessite un document d'aide pour son accomplissement, bien vouloir l'attacher. Exple: Le template d'un rapport à produire périodiquement"
                    },
                ],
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
                    this.form.date = this.getFormatDate(new Date());
                    console.clear();
                    if(this.items.unique)this.form.id_group.push(this.items.individual);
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
                console.log(this.form);
                this.form.post('/todolist/create')
                    .then(resp =>{
                        this.doubleSend = false;
                        window.location.replace('/todolist/list');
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
                this.synchro();
                if(this.form.id_frequence === -1)this.$vs.notify({
                    text:"Vous configurez une nouvelle fréquence qui sera appliquée à votre tâche et sera visible désormais dans la liste des fréquences",
                    color:this.color,
                    time:this.time,
                });
                this.updateDate();
            },
            notifyAlert(){
                this.synchro();
                if(this.form.id_alert === -1)this.$vs.notify({
                    text:"Vous configurez une nouvelle alerte qui sera appliquée à votre tâche et sera visible désormais dans la liste des alertes",
                    color:this.color,
                    time:2.5*this.time,
                });
            },
            updateDate(){
                if(this.form.id_frequence !== 0){
                    this.form.date_fin = null;
                    this.form.date = this.getFormatDate(new Date());
                }else{
                    let now = new Date();
                    this.form.date_fin = this.getFormatDate(now);
                    now.setDate(now.getDate()-2);
                    this.form.date = this.getFormatDate(now);
                }
            },
            getFormatDate(date){
                let finish;
                date.setDate(date.getDate()+1);
                finish = date.getFullYear()+'-';
                if(date.getMonth()+1<10) finish += '0'+(date.getMonth()+1)+'-';
                else finish += (date.getMonth()+1)+'-';
                if(date.getDate()<10) finish += '0'+date.getDate();
                else finish += date.getDate();
                finish += 'T06:00';
                return finish;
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
            synchro(){
                this.create = false;
                if(this.index === 0){
                    if(this.form.name != null && this.form.name !== '' && this.form.id_processus !=null) this.next = true;
                    else this.next = false;
                }
                if(this.index === 1){
                    if(this.form.id_group.length !== 0 && this.form.id_supervision !=null && this.form.id_escalade !=null) this.next = true;
                    else this.next = false;
                }
                if(this.index === 2){
                    if(this.form.id_frequence != null && this.form.date !=null && this.form.delai !=null && this.form.delai !=='') {
                        this.form.delai = Math.abs(this.form.delai);
                        if (this.form.id_frequence === -1)
                            if (this.form.frequence != null && this.form.frequence !== '')
                                if (this.form.day != null && this.form.day !== '')
                                    if (this.form.hour != null && this.form.hour !== '') this.next = true;
                                    else this.next = false;
                                else this.next = false;
                            else this.next = false;
                        else this.next = true;
                    }else this.next = false;
                }
                if(this.index === 3){
                    if(this.form.count !=null &&this.form.count !=='' && this.form.transfert != null){
                        this.form.count = Math.abs(this.form.count);
                        if(this.form.count === 0) this.form.count = 1;
                        this.next = true;
                    } else this.next = false;
                }
                if(this.index === 4){
                    if(this.form.id_alert != null) {
                        if (this.form.id_alert === -1)
                            if (this.form.alert != null && this.form.alert !== '')
                                if (this.form.number != null && this.form.number !== '')this.next = true;
                                else this.next = false;
                            else this.next = false;
                        else this.next = true;
                    }else this.next = false;
                }
                if(this.index === 5){
                    this.create = true;
                }
            },
            crementale(value){
                this.index += value;
                if(this.index >= this.titles.length) this.index = this.titles.length-1;
                if(this.index < 0) this.index = 0;
                this.synchro();
                if(this.index === 0) this.preview = true;
                else this.preview = false;

            }
        },
    }
</script>

<style scoped>

</style>