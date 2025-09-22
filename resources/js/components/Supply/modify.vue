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
                                            <div class="col-md-6">
                                                <label for="name">Nom de l'AO <span style="color: red">*</span></label>
                                                <input class="form-control" type="text" v-model="form.name" v-on:keyup="synchro"
                                                       required name="name" placeholder="Nom de l'appel d'offre">
                                                <span class="help-block " v-if="form.errors.has('name')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="name">Invest. <span style="color: red">*</span>
                                                    <i v-if="search" style="color:blue; font-size: 10px;" class="fa fa-refresh fa-spin"></i></label>
                                                <input class="form-control" type="text" v-model="form.invest" v-on:keyup="invest"
                                                       required maxlength="6" minlength="6"  name="invest" placeholder="Code CAPEX/OPEX">
                                                <span class="help-block" v-show="validInvest" style="font-size: 10px!important;">
                                                    <strong >Code incorrect</strong>
                                                </span>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="name">Code AO <span style="color: red">*</span></label>
                                                <input class="form-control" type="text" v-model="form.code" v-on:keyup="synchro"
                                                       required name="code" disabled placeholder="Code Appel Offre">
                                                <span class="help-block " v-if="form.errors.has('code')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <label for="comment">Description <span style="color: red">*</span></label>
                                                <textarea name="comment" class="form-control" id="comment" v-model="form.description"
                                                          v-on:keyup="synchro" placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="index === 1">
                                        <div class="form-group">
                                            <div :class="(form.id_region != 0 && form.id_region != null)?'col-md-5':'col-md-6'">
                                                <label for="direction">Direction <span style="color: red">*</span></label>
                                                <vs-select
                                                        placeholder="Recherche ..."
                                                        class="selectExample"
                                                        label-placeholder="Direction"
                                                        autocomplete
                                                        v-on:change="synchro"
                                                        required
                                                        v-model="form.id_direction"
                                                        width="100%"
                                                >
                                                    <vs-select-item :key="index+1" :value="item.id" :text="item.name"
                                                                    v-for="(item,index) in items.directions" />
                                                </vs-select>
                                            </div>
                                            <div :class="(form.id_region != 0 && form.id_region != null)?'col-md-3':'col-md-6'">
                                                <label for="region">Region <span style="color: red">*</span></label>
                                                <select name="region" class="form-control" :disabled="regionDisable" required
                                                        v-on:change="region()" v-model="form.id_region">
                                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                                    <option v-else value="0" style="color:red;">Nationale</option>
                                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4" v-show="form.id_region != 0 && form.id_region != null">
                                                <label for="dex">DEC <span style="color: red">*</span></label>
                                                <select name="dex" class="form-control" :disabled="dexDisable" :required="form.id_region !== '0'"
                                                        v-on:change="dex()" v-model="form.id_dex">
                                                    <option v-if="items.dexes.length==0" disabled>Aucune valeur</option>
                                                    <option v-else value="0" style="color:red;">Régionale</option>
                                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="index === 2">
                                        <div class="form-group">
                                            <div class="col-md-8">
                                                <label for="name">Chef de projet <span style="color: red">*</span></label>
                                                <input class="form-control" type="text" v-model="form.chief" v-on:keyup="synchro"
                                                       required name="chief" placeholder="Project chief">
                                                <span class="help-block " v-if="form.errors.has('chief')">
                                                    <strong>{{form.errors.get('name')}}</strong>
                                                </span>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="statut">Statut <span style="color: red">*</span></label>
                                                <select name="statut" class="form-control" disabled required v-model="form.id_statut">
                                                    <option v-for="item in items.statuts" :value="item.id">{{item.name}}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <label for="comment">Commentaire </label>
                                                <textarea name="comment" class="form-control" v-model="form.comment"
                                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="index === 3">
                                        <div class="form-group">
                                            <div class="col-md-6">
                                                <label for="name">Date de lancement <span style="color: red">*</span></label>
                                                <input class="form-control" type="date" v-model="form.begin_date" disabled
                                                       required name="chief" placeholder="Launch date"
                                                       style="background-color: cyan; font-weight: bold; color:red;">
                                                <span class="help-block " v-if="form.errors.has('begin_date')">
                                                    <strong>{{form.errors.get('begin_date')}}</strong>
                                                </span>
                                            </div>
                                            <div :class="clear?'col-md-5':'col-md-6'">
                                                <label for="statut">Statut <span style="color: red">*</span></label>
                                                <select name="statut" class="form-control" disabled required v-model="form.id_statut">
                                                    <option v-for="item in items.statuts" :value="item.id">{{item.name}}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-1" v-show="clear">
                                                <label for="clear">Effacer</label>
                                                <div class="btn btn-icon btn-danger btn-rounded"
                                                     @click="clean"
                                                     style=" float: left; text-align: center;">
                                                    <i class="fa fa-times"></i></div>
                                            </div>
                                        </div>
                                        <div class="form-group" v-show="form.mail">
                                            <div class="col-md-12">
                                                <label for="detail">Explication du refus  <span style="color: red">*</span></label>
                                                <textarea name="detail" class="form-control" v-model="form.detail" :required="form.mail" style="background-color: #FCE2D7;"
                                                          placeholder="Veuiller laisser un commentaire de refus" rows="3"></textarea>
                                                <span class="help-block " v-if="form.errors.has('detail')">
                                                <strong>{{form.errors.get('detail')}}</strong>
                                            </span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <label for="support">Cahiers de charges et autres ...</label>
                                                <div class="row" v-for="(row,index) in form.media">
                                                    <div class="col-md-6">
                                                        <input :required="row.file !== null" :name="'name-'+index" type="text" :placeholder="'Nom du document N°'+(index+1)"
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
                                <span style="color: black; font-weight: bold; position:absolute; bottom: 15px; right:7px" v-show="create"><vs-button @click="submit" :disabled="!next" color="success" type="gradient"><i v-if="form.submitting" class="fa fa-refresh fa-spin"></i><i v-else="form.submitting" class="fa fa-save"></i>&nbsp; Sauvegarder </vs-button></span>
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
                form: new Form({'id':null,'name':null,'invest':null,'code':null,'chief':null,'id_direction':null,'id_region':null,
                    'id_dex':null,'begin_date':null,'description':null,'comment':null, 'id_statut':1, 'mail':false,'detail':null,
                    'media':[{'name':null,'file':null,'extension':null}]}),
                items:null,
                user:null,
                tmp:null,
                person:false,
                create:false,
                clear:false,
                regionDisable:false,
                dexDisable:false,
                validInvest:false,
                search:false,
                preview:true,
                next:false,
                index:0,
                titles:[
                    {
                        'name':'Identification',
                        'desc': '',
                    },
                    {
                        'name':'Localisation',
                        'desc':'Direction: Situé la direction qui emet l\'appel d\'offre parmis celles dont vous avez droit;\n' +
                            'Région/DEC: Situé la zone géographique qui emet l\'appel d\'offre.'
                    },
                    {
                        'name':'A Propos',
                        'desc':'Commentaire: Toute remarque annexe qui pourrait aider à l\'avancement de l\'appel d\'offre.'
                    },
                    {
                        'name':'Supports et documents',
                        'desc':"Date de lancement: La date à laquelle le traitement de l'appel d'offre commence. " +
                            "Statut: Le statut actuel de l'appel d'offre."
                    },
                ],
                color:'#2C75FF',
            }
        },
        beforeMount(){
            axios.get('/supply/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    console.clear();
                    if(this.find(this.user.role,'region-supply')) {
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
                    if(this.find(this.user.role,'dex-supply')) {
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
                    this.init();
                }).catch(err =>{
                console.log(err);
            });
        },
        methods: {
            submit() {
                if(this.form.id_region === '0') this.form.id_dex = 0;
                if(this.form.mail)if(!confirm('Le refus sera supposé résolu, voulez vous continuer ?')) return;
                this.form.post('/supply/modify')
                    .then(resp =>{
                        window.location.replace('/supply/list');
                    })
                    .catch(err =>{
                        this.doubleSend = false;
                        if (err.response.status === 500) {
                            alert('Serveur inaccessible');
                        }
                        console.log(err);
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
                this.synchro();
                this.form.id_dex = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
            },
            dex(){
                this.synchro();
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
            getFormatDate(date){
                let finish;
                finish = date.getFullYear()+'-';
                if(date.getMonth()+1<10) finish += '0'+(date.getMonth()+1)+'-';
                else finish += (date.getMonth()+1)+'-';
                if(date.getDate()<10) finish += '0'+date.getDate();
                else finish += date.getDate();
                return finish;
            },
            file(index){
                $('#file-'+index).change(e =>{
                    var fileReader = new FileReader();
                    var split = e.target.files[0].name.split('.');
                    this.form.media[index].extension = split[split.length-1];
                    fileReader.readAsDataURL(e.target.files[0]);
                    fileReader.onload = (e)=>{
                        if(e.total/(Math.pow(1024,2))>=7.5){
                            alert('Le fichier est volumineux');
                        }else{
                            this.form.media[index].file = e.target.result;
                            this.clear = true;
                            if(this.supply.begin_date == null){
                                this.form.begin_date = this.getFormatDate(new Date());
                                this.form.id_statut = 2;
                            }
                        }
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
                    if(this.form.name != null && this.form.name !== '' &&
                        this.form.invest != null && this.form.invest !== '' &&
                        this.form.description != null && this.form.description !== '' ) this.next = true;
                    else this.next = false;
                }
                if(this.index === 1){
                    if(this.form.id_direction != null){
                        if((this.form.id_region != null && this.form.id_dex != null) || this.form.id_region === '0') this.next = true;
                        else this.next = false;
                    }else this.next = false;
                }
                if(this.index === 2){
                    if(this.form.chief != null && this.form.chief !== '') this.next = true;
                    else this.next = false;
                }
                if(this.index === 3){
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

            },
            invest(){
                this.validInvest = false;
                this.form.code = null;
                this.form.invest = this.form.invest.toUpperCase();
                if(this.form.invest.length === 1 && !Number.isNaN(parseInt(this.form.invest[0]))) this.validInvest = true;
                if(this.form.invest.length === 2 && !Number.isNaN(parseInt(this.form.invest[1]))) this.validInvest = true;
                if(this.form.invest.length >= 3)
                    for(let i=2; i<this.form.invest.length; i++)
                        if(Number.isNaN(parseInt(this.form.invest.substring(i,i+1))))this.validInvest = true;
                if(this.form.invest.length === 6 && !this.validInvest){
                    let code = 'AO'+this.form.invest.substring(2);
                    this.search = true;
                    axios.get('/supply/getcode',{
                        params:{
                            code:code,
                        }
                    }).then(resp =>{
                        this.search = false;
                        if(resp.data.item === null){
                            this.form.code = code+'00';
                        }else{
                            if(parseInt(resp.data.item.code.substring(code.length))<10)
                                this.form.code = code+'0'+(parseInt(resp.data.item.code.substring(code.length))+1);
                            else this.form.code = code+(parseInt(resp.data.item.code.substring(code.length))+1);
                        }
                        return;
                    }).catch(err =>{
                        console.log(err);
                        this.search = false;
                    })
                }
                this.synchro();
            },
            clean(){
                this.form.media = [{'name':null,'file':null,'extension':null}];
                this.clear = false;
                if(this.supply.begin_date == null){
                    this.form.begin_date = null;
                    this.form.id_statut = 1;
                }
            },
            init(){
                this.form.id = this.supply.id;
                this.form.name = this.supply.name;
                this.form.invest = this.supply.invest;
                this.form.code = this.supply.code;
                this.form.chief = this.supply.chief;
                this.form.id_direction = this.supply.id_direction;
                this.form.id_region = this.supply.id_region;
                this.form.id_dex = this.supply.id_dex;
                this.form.begin_date = this.getFormatDate(new Date(this.supply.begin_date));
                this.form.description = this.supply.description;
                this.form.comment = this.supply.comment;
                this.form.id_statut = this.supply.id_statut;
                if(this.supply.reply && this.supply.refus.length !== 0){
                    this.index = this.titles.length-1;
                    this.form.mail = this.supply.reply;
                    this.form.detail = this.supply.refus[0].comment;
                    this.preview = false;
                    this.next = true;
                }
                this.synchro();
                console.clear();
            },
        },
        props:['supply'],

    }
</script>

<style scoped>

</style>