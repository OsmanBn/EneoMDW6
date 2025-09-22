<template>
    <div>
        <vs-row vs-justify="center" style="margin-top: 1%">
            <vs-col type="flex" vs-justify="center" vs-align="center" vs-w="-10">
                <form class="form-horizontal m-t-20" @submit.prevent="submit()">
                    <vs-card class="cardx">
                        <div style="font-size: 170%" class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <div class="col-md-6">
                                            <label for="name">Nom de l'AO <span style="color: red">*</span></label>
                                            <input class="form-control" type="text" v-model="form.name"
                                                   required name="name" disabled placeholder="Nom de l'appel d'offre">
                                            <span class="help-block " v-if="form.errors.has('name')">
                                                    <strong>{{form.errors.get('name')}}</strong>
                                                </span>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="name">Invest. <span style="color: red">*</span></label>
                                            <input class="form-control" type="text" disabled v-model="form.invest"
                                                   required maxlength="6" minlength="6"  name="invest" placeholder="Code CAPEX/OPEX">
                                            <span class="help-block" v-show="validInvest" style="font-size: 10px!important;">
                                                    <strong >Code incorrect</strong>
                                                </span>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="name">Code AO <span style="color: red">*</span></label>
                                            <input class="form-control" type="text" v-model="form.code"
                                                   required name="code" disabled placeholder="Code Appel Offre">
                                            <span class="help-block " v-if="form.errors.has('code')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <label for="comment">Description <span style="color: red">*</span></label>
                                            <textarea name="comment" class="form-control" id="comment" v-model="form.description" disabled
                                                    placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                            <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-8">
                                            <div class="col-md-6">
                                                <label for="name">Date de lancement <span style="color: red">*</span></label>
                                                <input class="form-control" type="date" v-model="form.begin_date" disabled
                                                       required name="chief" placeholder="Launch date"
                                                       style="background-color: cyan; font-weight: bold; color:red;">
                                                <span class="help-block " v-if="form.errors.has('begin_date')">
                                                    <strong>{{form.errors.get('begin_date')}}</strong>
                                                </span>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="name">Date d'accomplissement <span style="color: red">*</span></label>
                                                <input class="form-control" type="date" v-model="form[situation]" :disabled="supply.actual === situation"
                                                       required :name="situation" placeholder="Launch date" :min="this.getFormatDate(new Date(this.supply[this.supply.actual]))"
                                                       :max="this.getFormatDate(new Date())"
                                                       :style="'font-weight: bold; '+(supply.actual === situation?'background-color: #D5D2CF;':form[situation] != null?
                                                   'background-color: #D0EF95;':'background-color: #FE997D;')+'color:green;'">
                                                <span class="help-block " v-if="form.errors.has(situation)">
                                                    <strong>{{form.errors.get(situation)}}</strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="statut">Statut <span style="color: red">*</span></label>
                                            <vs-select
                                                    placeholder="Recherche ..."
                                                    class="selectExample"
                                                    label-placeholder="Irrégularité"
                                                    autocomplete
                                                    v-on:change="statuts"
                                                    required
                                                    v-model="form.id_statut"
                                                    width="100%"
                                            >
                                                <vs-select-item :key="index" :value="item.id" :text="item.name" v-show="supply.id_statut === item.id && item.level<=37" v-for="(item,index) in items.statuts"/>
                                                <vs-select-item :key="items.statuts.length+index" :value="item.id" :text="item.name" v-show="etape.indexOf(supply.actual)+3 === item.id" v-for="(item,index) in items.statuts"/>
                                                <vs-select-item :key="2*items.statuts.length+index" :value="item.id" :text="item.name" v-show="item.level>37" v-for="(item,index) in items.statuts"/>
                                            </vs-select>
                                        </div>
                                        <div class="col-md-1">
                                            <label for="reply">Refus </label>
                                            <vs-checkbox color="danger" icon="check" v-model="form.reply"></vs-checkbox>
                                        </div>
                                    </div>
                                    <div class="form-group" v-show="form.reply">
                                        <div class="col-md-12">
                                            <label for="detail">Explication du refus  <span style="color: red">*</span></label>
                                            <textarea name="detail" class="form-control" v-model="form.detail" :required="form.reply" style="background-color: #FCE2D7;"
                                                          placeholder="Veuiller laisser un commentaire de refus" rows="3"></textarea>
                                            <span class="help-block " v-if="form.errors.has('detail')">
                                                <strong>{{form.errors.get('detail')}}</strong>
                                            </span>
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
                                    <div class="col-md-12">
                                        <label for="support">Supports documents ...</label>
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
                                    <div class="form-group text-center m-t-40">
                                        <div class="col-xs-12">
                                            <vs-button class="btn btn-custom waves-effect waves-light btn-block" @click="submit" color="success" type="gradient" :disabled="form.errors.any()">
                                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i><i v-else="form.submitting" class="fa fa-save"></i>&nbsp;
                                                Sauvegarder </vs-button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                    'id_dex':null,'begin_date':null,'description':null,'comment':null, 'id_statut':1,'analyze_date':null,'buyer_date':null,
                    'cadrage_date':null,'mount_date':null,'sign_date':null,'valid_date':null,'approve_date':null,'launch_date':null,'receive_date':null,
                    'assign_date':null,'end_date':null,'prev':null,'actual':null,'next':null, 'resolve':0,'reply':false,'detail':null,
                    'media':[{'name':null,'file':null,'extension':null}]}),
                items:null,
                user:null,
                tmp:null,
                person:false,
                create:false,
                clear:false,
                index:0,
                etape: ['begin_date','analyze_date','buyer_date','cadrage_date','mount_date','sign_date','valid_date','approve_date','launch_date','receive_date','assign_date','end_date'],
                situation:null,
                regionDisable:false,
                dexDisable:false,
                validInvest:false,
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
                if(this.form[this.situation] == null) return alert("Veuillez remplir la date d'accomplissement");
                this.form.prev = this.situation.replace('_','_prev_');
                this.form.actual = this.situation;
                if(this.etape.indexOf(this.situation)+1< this.etape.length)
                    this.form.next = this.etape[this.etape.indexOf(this.situation)+1].replace('_','_prev_');
                if(this.form.reply && this.form.detail == null) return alert('Veuillez rentrer le motif du refus');
                if(this.form.actual === 'end_date' ){
                    if(confirm("Voulez-vous clôturer cet appel d'offre ?"))this.form.resolve = 1;
                    else return;
                }
                this.form.post('/supply/complete')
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
            getFormatDate(date, controle = false){
                if(controle) return null;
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
                this.form.analyze_date = this.getFormatDate(new Date(this.supply.analyze_date),this.supply.analyze_date == null);
                this.form.buyer_date = this.getFormatDate(new Date(this.supply.buyer_date),this.supply.buyer_date == null);
                this.form.cadrage_date = this.getFormatDate(new Date(this.supply.cadrage_date),this.supply.cadrage_date == null);
                this.form.mount_date = this.getFormatDate(new Date(this.supply.mount_date),this.supply.mount_date == null);
                this.form.sign_date = this.getFormatDate(new Date(this.supply.sign_date),this.supply.sign_date == null);
                this.form.valid_date = this.getFormatDate(new Date(this.supply.valid_date),this.supply.valid_date == null);
                this.form.approve_date = this.getFormatDate(new Date(this.supply.approve_date),this.supply.approve_date == null);
                this.form.launch_date = this.getFormatDate(new Date(this.supply.launch_date),this.supply.launch_date == null);
                this.form.receive_date = this.getFormatDate(new Date(this.supply.receive_date),this.supply.receive_date == null);
                this.form.assign_date = this.getFormatDate(new Date(this.supply.assign_date),this.supply.assign_date == null);
                this.form.end_date = this.getFormatDate(new Date(this.supply.end_date),this.supply.end_date == null);
                this.form.description = this.supply.description;
                this.form.reply = this.supply.reply;
                if(this.supply.reply && this.supply.refus.length !== 0)this.form.detail = this.supply.refus[0].comment;
                this.form.comment = this.supply.comment;
                this.form.id_statut = this.supply.id_statut;
                this.statuts();
            },
            statuts(){
                //On recupère le statut qui est sélectionné
                let index = this.items.statuts.find(function (item){ return item.id === this; }, this.form.id_statut);
                //Au cas où on onchange le statut, on réinitialise les données du formulaire
                if(this.situation != null && this.situation !== this.supply.actual) this.form[this.situation] = null;
                //En cas de choix, on sélection la bonne situation dans le tableau etape si l'étape choisie fait partie de la procédure.
                if(parseInt(index.level/3)< this.etape.length)this.situation = this.etape[parseInt(index.level/3)-1];
                //Sinon, on conserve la position que nous avons actuellement
                else this.situation = this.supply.actual;
            },
        },
        props:['supply'],
    }
</script>

<style scoped>

</style>