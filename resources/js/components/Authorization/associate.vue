<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group">
                            <div class="col-md-2">
                                <label for="region">Region</label>
                                <select name="region" class="form-control" :disabled="regionDisable" v-model="form.id_region"
                                        v-on:change="region()">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="dex">Délégation</label>
                                <select name="region" class="form-control" :disabled="dexDisable" v-model="form.id_dex"
                                        v-on:change="dex()">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="cause">Session de formation <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Session de Formation"
                                        autocomplete
                                        required
                                        :disabled="disabledSession"
                                        v-model="form.id_session"
                                        v-on:change="sync()"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.sessions" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="electrician">Electriciens</label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Electriciens"
                                        autocomplete
                                        v-model="form.id_electrician"
                                        v-on:change="electrician()"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="'('+item.matricule+') '+item.name" v-for="(item,index) in electricians" />
                                </vs-select>
                            </div>
                            <div class="col-md-1" v-show="clear">
                                <label for="clear">Effacer</label>
                                <div class="btn btn-icon btn-danger btn-rounded"
                                     @click="clean"
                                     style=" float: left; text-align: center;">
                                    <i class="fa fa-times"></i></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-2">
                                <label for="habilitation">Habilitation Maximum</label>
                                <input class="form-control" type="text" v-model="hab"
                                       disabled name="habilitation" placeholder="Habilitation">
                                <span class="help-block " v-if="form.errors.has('habilitation')">
                                          <strong>{{form.errors.get('habilitation')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-2">
                                <label for="start_at">Date de début</label>
                                <input class="form-control" type="text" v-model="start_at"
                                       disabled name="start_at" placeholder="Start at?">
                                <span class="help-block " v-if="form.errors.has('start_at')">
                                          <strong>{{form.errors.get('start_at')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-2">
                                <label for="validity">Validité (En mois)</label>
                                <input class="form-control" type="text" v-model="validity"
                                       disabled name="validity" placeholder="En mois">
                                <span class="help-block " v-if="form.errors.has('validity')">
                                          <strong>{{form.errors.get('validity')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-3">
                                <label for="cause">Entreprise</label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Sous traitants"
                                        autocomplete
                                        v-on:change="rechercher()"
                                        v-model="form.id_contractor"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.contractors" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <div class="app-updated-modify row" style="border-radius: 30px; border-color: red;">
                                    <input type="text" placeholder="Rechercher un électricien..." v-on:keyup="rechercher()" class="form-control" v-model="search">
                                </div>
                            </div>
                        </div>
                        <div class="form-group" v-show="form.id_session !== null">
                            <v-scroll class="scroll-area"  :settings="settings">
                                <div class="table-responsive">
                                    <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                                           width="100%">
                                        <thead>
                                        <tr>
                                            <th><input type="checkbox" v-on:change="select" v-model="allSelect">&nbsp;N° ({{items.electricians.length}})</th>
                                            <th>Region</th>
                                            <th>Dex</th>
                                            <th>Entreprise</th>
                                            <th>Matricule</th>
                                            <th>Nom</th>
                                            <th>Note</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(electrician,index) in items.electricians">
                                            <td><input type="checkbox" v-model="electrician.tink" v-on:change="compter">&nbsp;{{index+1}}</td>
                                            <td><div v-if="electrician.region != null">{{electrician.region.name}}</div></td>
                                            <td><div v-if="electrician.dex != null">{{electrician.dex.name}}</div></td>
                                            <td><div v-if="electrician.contractor != null">{{electrician.contractor.name}}</div></td>
                                            <td>{{electrician.matricule}}</td>
                                            <td>{{electrician.name}}</td>
                                            <td>
                                                <input v-show="electrician.tink && form.id_session !== null" class="form-control" type="number" step="0.1"
                                                       :style="'border-radius: 30px; border-color:'+(electrician.mark===null||electrician.mark===''?'red;':'green;')"
                                                       :required="electrician.tink" min="0" v-on:keyup="compter()"
                                                       :max="mark" name="mark" v-model="electrician.mark" :placeholder="'Note /'+mark">
                                                <span class="help-block " v-if="form.errors.has('mark')">
                                                      <strong>{{form.errors.get('mark')}}</strong>
                                                    </span>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </v-scroll>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12" disabled>
                                <button v-show="form.id_session!==null" class="btn btn-custom btn-bordred btn-block waves-effect waves-light"
                                        type="submit" :disabled="form.errors.any() || form.count === 0">
                                    <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                    Associer
                                    <span v-if="form.count !== 0" style="color: red;">({{form.count}} électricien<span v-if="form.count>=2">s</span>)
                                    </span>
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
                form: new Form({ 'id_region': null, 'id_dex':null,'id_session':null,'id_user':null,'limit':null,'id_contractor':null,
                                'id_electrician':null,'electricians':[],'count':0}),
                items:null,
                user:null,
                tmp:null,
                hab:null,
                start_at:null,
                validity:null,
                mark:null,
                search:null,
                electricians:null,
                disabledSession:false,
                regionDisable:false,
                dexDisable:false,
                allSelect:false,
                clear:false,
                settings: {
                    maxScrollbarLength: 100,
                    minScrollbarLength: 30
                }
            }
        },
        beforeMount(){
            axios.get('/authorization/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    this.electricians = this.tmp.electricians;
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
                                this.form.id_dex = dex.id;
                                this.form.id_region = dex.region.id;
                            }
                        });
                        this.regionDisable = true;
                        this.dexDisable = true;
                        this.dex();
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
                this.form.post('/authorization/createassociate')
                    .then(resp =>{
                        window.location.replace('/authorization/associate');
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
                this.form.id_electrician = null;
                // this.form.id_session = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                if(tmp === undefined) return;
                this.items.dexes = tmp.dex;
                this.items.sessions = tmp.session;
                this.electricians = tmp.electrician;
                this.rechercher();
            },
            dex(){
                this.form.id_electrician = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                console.log(tmp);
                if(tmp === undefined) return;
                this.form.id_region = tmp.region.id;
                this.electricians = tmp.electrician;
                this.rechercher();
            },
            electrician(){
                let tmp = this.element(this.form.id_electrician,this.tmp.electricians);
                if(tmp === undefined) return;
              this.form.id_region = tmp.region.id;
              this.form.id_dex = tmp.dex.id;
              // this.items.sessions = tmp.region.session;
              this.rechercher();
            },
            check(item, index){
                if(this.form.email===null || this.form.email==='') this.match = null;
                else this.match = this.validateEmail(this.form.email);
            },
            sync(){
                let tmp = this.element(this.form.id_session,this.tmp.sessions);
                if(tmp === undefined) return;
                // this.form.id_region = tmp.region.id;
                // this.items.dexes = tmp.region.dex;
                // if(!this.dexDisable)this.electricians = tmp.region.electrician;
                this.hab = tmp.habilitation.name;
                this.start_at = tmp.start_at;
                this.mark = tmp.mark;
                this.validity = tmp.training.validity;
                this.rechercher();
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
            push(electrician){
                this.form.electricians.push({'id_electrician':electrician.id,'mark':electrician.mark});
            },
            clean(){
                console.clear();
                if(this.find(this.user.role,'nation-authorization') || this.find(this.user.role,'admin')){
                    this.form.id_session = null;
                    this.form.id_region = null;
                    this.form.id_dex = null;
                    this.form.id_electrician = null;
                    this.items.dexes = this.tmp.dexes;
                    this.items.sessions = this.tmp.sessions;
                    this.items.electricians = this.tmp.electricians;
                    this.electricians = this.tmp.electricians;
                }else if(this.find(this.user.role,'region-authorization'))this.region();
                else if(this.find(this.user.role,'dex-authorization'))this.dex();
                if(this.disabledSession) this.init();
                this.form.id_contractor = null;
                this.form.electricians = [];
                this.search = null;
                this.clear = false;
                this.allSelect = false;
                this.select();
            },
            select(){
                this.items.electricians.forEach(electrician=> {
                    electrician.tink = this.allSelect;
                });
                if(this.allSelect){
                    this.data();
                    this.form.count = this.items.electricians.length;
                }
                else this.form.count = 0;
            },
            data(){
                this.clear = true;
            },
            compter(){
                this.allSelect = false;
                this.form.count = 0;
                this.form.electricians = [];
                this.items.electricians.forEach(electrician=> {
                    if(electrician.tink){
                        ++this.form.count;
                        this.push(electrician);
                    }
                });
                if(this.items.electricians.length === this.form.count) this.allSelect = true;
                console.clear();
            },
            rechercher(){
                this.items.electricians = this.tmp.electricians;
                if(this.form.id_region !== null) this.items.electricians = this.items.electricians.filter(function(electrician) {
                    return electrician.id_region === this;
                },this.form.id_region);
                if(this.form.id_dex !== null) this.items.electricians = this.items.electricians.filter(function(electrician) {
                    return electrician.id_dex === this;
                },this.form.id_dex);
                if(this.form.id_contractor !== null)  this.items.electricians = this.items.electricians.filter(function(electrician) {
                    return electrician.id_contractor === this;
                },this.form.id_contractor);
                if(this.form.id_electrician !== null)  this.items.electricians = this.items.electricians.filter(function(electrician) {
                    return electrician.id === this;
                },this.form.id_electrician);
                if(this.search !== null && this.search !== '')  this.items.electricians = this.items.electricians.filter(function(electrician) {
                    return electrician.name.toUpperCase().includes(this.toUpperCase())
                        || electrician.matricule.toUpperCase().includes(this.toUpperCase());
                },this.search);
                this.data();
                this.select();
                // console.clear();
            },
            init(){
                if(this.associate !== null && this.associate !== undefined){
                    this.form.id_session = this.associate.id;
                    // this.form.id_region = this.associate.region.id;
                    this.disabledSession = true;
                    // this.regionDisable = true;
                    this.sync();
                }
            }
        },
        props:['associate'],
    }
</script>

<style scoped>
    .scroll-area {
        position: relative;
        margin: auto;
        width: 100%;
        height: 300px;
    }

    /* Seach */
    .app-updated-modify {
        position: relative;
    }
    .app-updated-modify .form-control,
    .app-updated-modify .form-control:focus {
        border: 1px solid rgba(152, 166, 173, 0.15);
        font-size: 13px;
        height: 34px;
        color: #435966;
        font-weight: 600;
        margin-top: 18px;
        background: rgba(152, 166, 173, 0.1);
        -webkit-box-shadow: none;
        box-shadow: none;
        border-radius: 30px;
    }
</style>