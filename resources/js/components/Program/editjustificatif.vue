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
                                <label for="service_no">Numéro de contrat  <span style="color: red">*</span><i v-if="search" style="color:blue" class="fa fa-refresh fa-spin"></i>
                                    <span style="color:red" v-show="exit">(inexistant)</span>
                                    <span style="color:red" v-show="zone">(hors zone)</span></label>
                                <input type="text" name="nis_rad" class="form-control" maxlength="9" minlength='9' id="nis_rad"
                                       v-model="form.nis_rad" placeholder="Numéro de contrat"  v-on:keyup="norme" required>
                                <span class="help-block " v-if="form.errors.has('nis_rad')">
                                                    <strong>{{form.errors.has('nis_rad')}}</strong>
                                                </span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Information CMS du client
                            </vs-divider>
                            <div class="col-md-6">
                                <label for="service_no">Agence Client </label>
                                <input type="text" name="agence_cms" class="form-control" disabled
                                       v-model="form.agence_cms" placeholder="Agence CMS">
                                <span class="help-block " v-if="form.errors.has('agence_cms')">
                                                    <strong>{{form.errors.has('agence_cms')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-6">
                                <label for="date_inst">Date installation </label>
                                <input type="date" name="date_inst" class="form-control"  disabled
                                       v-model="form.date_inst" placeholder="dd/mm/yyyy">
                                <span class="help-block " v-if="form.errors.has('date_inst')">
                                                    <strong>{{form.errors.has('date_inst')}}</strong>
                                                </span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-md-6">
                                <label for="compteur_cms">Compteur Client </label>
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
                        <div class="form-group ">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Informations de normalisation
                            </vs-divider>
                            <div class="col-md-4">
                                <label for="x">X  </label>
                                <input type="number" name="agence_cms" class="form-control" min="0"  step="any"
                                       v-model="form.x" placeholder="Coordonées X">
                                <span class="help-block " v-if="form.errors.has('x')">
                                                    <strong>{{form.errors.has('x')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="y">Y  </label>
                                <input type="number" name="date_inst" class="form-control" min="0"  step="any"
                                       v-model="form.y" placeholder="Coordonnées Y">
                                <span class="help-block " v-if="form.errors.has('y')">
                                                    <strong>{{form.errors.has('y')}}</strong>
                                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="meter">Nouveau compteur  <span style="color: red">*</span></label>
                                <input type="text" name="date_inst" class="form-control"
                                       v-model="form.meter" placeholder="Compteur remplacé">
                                <span class="help-block " v-if="form.errors.has('meter')">
                                      <strong>{{form.errors.has('meter')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-md-4">
                                <label for="program">Sous programme <span style="color: red">*</span></label>
                                <select name="program" class="form-control" required v-model="form.id_program">
                                    <option v-if="items.programs.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.programs" :value="item.id">{{item.lib_sous_program}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="budget">Budget <span style="color: red">*</span></label>
                                <select name="budget" class="form-control" required v-model="form.id_budget">
                                    <option v-if="items.budgets.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.budgets" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="date">Date déclaration <span style="color: red">*</span></label>
                                <input type="date" name="date_inst" class="form-control" :max="now"
                                       v-model="form.date" placeholder="dd/mm/yyyy">
                                <span class="help-block " v-if="form.errors.has('date')">
                                                    <strong>{{form.errors.has('date')}}</strong>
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

                                    <div class="col-md-6"style="margin-left: -25px;">
                                        <div class="col-md-10">
                                            <input :name="'file-'+index" :id="'file-'+index" type="file" v-on:input="file(index)"
                                                   class="form-control" :ref="row.file">
                                        </div>
                                        <div class="col-md-2" >
                                            <div class="btn btn-icon btn-info btn-rounded"
                                                 @click="addFile" v-show="index == 0"
                                                 style=" float: left; text-align: center;">
                                                <i class="fa fa-plus"></i></div>
                                            <div class="btn btn-icon btn-danger btn-rounded"
                                                 @click="removeFile" v-show="index == 1"
                                                 style=" float: left; text-align: center;">
                                                <i class="fa fa-minus"></i></div>
                                        </div>
                                    </div>
                                    <br><br><br>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Observation</label>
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
        name: "login",
        data() {
            return {
                form: new Form({ 'id':null,'id_region':null,'id_dex':null,'id_agence':null,'id_budget':null,'id_program':null,
                    'nis_rad':null,'agence_cms':null,'compteur_cms':null,'name_cms':null,'date_inst':null, 'date':null,'comment':null,
                    'x':null, 'y':null,'meter':null,'media':[{'name':null,'file':null,'extension':null}],}),
                items:null,
                user:null,
                tmp:null,
                search: false,
                exit: false,
                zone: false,
                now:null,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
            }
        },
        beforeMount(){
            axios.get('/program/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    if(this.find(this.user.role,'region-program')) {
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
                    if(this.find(this.user.role,'dex-program')) {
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
                    if(this.find(this.user.role,'agence-program')) {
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
            });
            this.now = this.getFormatDate(new Date());
            this.init();
        },
        methods: {
            submit(form) {
                this.form.post('/program/updatejustif')
                    .then(resp =>{
                        window.location.replace('/program/justif');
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
                this.exit = false;
                this.zone = false;
                if(this.form.agence_cms != null) this.match();
                console.clear();
            },
            dex(){
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.agences = tmp.agence;
                this.exit = false;
                this.zone = false;
                if(this.form.agence_cms != null) this.match();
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
                this.form.date_inst = null;
                this.form.service_no =  parseInt($("#nis_rad").val());
                if(Number.isNaN(this.form.service_no)) this.form.service_no = null;
                if((this.form.service_no+'').length === 9){
                    if(this.form.service_no / 200000000 < 1) return alert("Contrat incorrect");
                    this.search = true;
                    axios.get('/program/getcms',{
                        params:{
                            nis_rad:this.form.nis_rad,
                        }
                    }).then(resp =>{
                        this.search = false;
                        if(resp.data.item === null) return this.exit = true;
                        this.form.agence_cms = resp.data.item.agence;
                        this.form.name_cms = resp.data.item.name;
                        this.form.compteur_cms = resp.data.item.compteur;
                        this.form.date_inst = this.getFormatDate(new Date(resp.data.item.date_inst)) ;
                        this.match();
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
            match(){
                let bool = false;
                if(this.find(this.user.role,'agence-program')){
                    this.tmp.agences.forEach(agence => {
                        if(agence.id === this.form.id_agence && agence.name === this.form.agence_cms) return bool = true;
                    });
                }else{
                    this.items.agences.forEach(agence =>{
                        if(agence.name === this.form.agence_cms){
                            bool = true;
                            this.form.id_agence = agence.id;
                        }
                    });
                }
                if(!bool) this.zone = true;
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
            load(){
                window.location.reload(true);
            },
            init(){
                this.form.id = this.program.id;
                this.form.id_region = this.program.id_region;
                this.form.id_dex = this.program.id_dex;
                this.form.id_budget = this.program.id_budget;
                this.form.id_program = this.program.id_program;
                this.form.date = this.getFormatDate(new Date(this.program.date));
                this.form.date_inst = this.getFormatDate(new Date(this.program.date_inst));
                this.form.nis_rad = this.program.nis_rad;
                this.form.agence_cms = this.program.agence;
                if(this.program.sumcon !== null) this.form.compteur_cms = this.program.sumcon.compteur;
                this.form.name_cms = this.program.name;
                this.form.x = this.program.x;
                this.form.y = this.program.y;
                this.form.meter = this.program.meter;
                this.form.comment = this.program.comment;
                this.match();
            },
        },
        props: ['program']
    }
</script>

<style scoped>

</style>