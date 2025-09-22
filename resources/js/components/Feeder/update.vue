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
                                <label for="cause">Feader Leader <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Feeder"
                                        autocomplete
                                        v-on:change="leader()"
                                        required
                                        v-model="form.id_leader"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.leaders" />
                                </vs-select>
                            </div>
                            <div class="col-md-4">
                                <label for="date">Date Formation <span style="color: red">*</span></label>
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
                                <label for="feature">Caractéristique <span style="color: red">*</span></label>
                                <select name="feature" class="form-control" required v-model="form.id_feature">
                                    <option v-if="items.features.length===0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.features" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-4">
                                <label for="name">Nom du chef <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.chief"
                                       required name="chief" placeholder="Village or Block Chief Name">
                                <span class="help-block " v-if="form.errors.has('chief')">
                                          <strong>{{form.errors.get('chief')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-3">
                                <label for="name">Nom du village <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.village"
                                       required name="village" placeholder="Village or Block Name">
                                <span class="help-block " v-if="form.errors.has('village')">
                                          <strong>{{form.errors.get('village')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-2">
<<<<<<< HEAD
                                <label for="name">Téléphone <span style="color: red">*</span></label>
=======
                                <label for="name">Téléphone  <span style="color: red">*</span></label>
>>>>>>> df1323f51c5a9c665a72d2b05256a14aa8983e27
                                <input class="form-control" type="text" required v-model="form.phone"
                                       name="phone" placeholder="Phone Number">
                                <span class="help-block " v-if="form.errors.has('phone')">
                                          <strong>{{form.errors.get('phone')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-3" >
                                <label for="statut">Statut <span style="color: red">*</span></label>
                                <select name="feature" class="form-control" required v-model="form.id_statut" >
                                    <option v-if="items.statuts.length===0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.statuts" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-md-2">
                                <label for="km_bt">Nombre de sensibilisés <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.number" step="1"
                                       required name="number" placeholder="number">
                                <span class="help-block " v-if="form.errors.has('number')">
                                                <strong>{{form.errors.get('number')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Départ ou Feeder HTA </label>
                                <input class="form-control" type="text" v-model="form.depart"
                                       name="depart" placeholder="Departure feeding the block or the village">
                                <span class="help-block " v-if="form.errors.has('depart')">
                                          <strong>{{form.errors.get('depart')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-4">
                                <label for="name">Dérivation ou tronçon </label>
                                <input class="form-control" type="text" v-model="form.trunk"
                                       name="trunk" placeholder="Branch or section of the HV feeder">
                                <span class="help-block " v-if="form.errors.has('trunk')">
                                          <strong>{{form.errors.get('trunk')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-2">
                                <label for="cause">Titre <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Title"
                                        autocomplete
                                        required
                                        v-model="form.id_title"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.titles" />
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Informations Administratives
                            </vs-divider>
                            <div class="col-md-2">
                                <label for="region_admin">Région Administrative <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="form.id_region === null" required
                                        v-on:change="region_admin()"  v-model="form.id_region_admin">
                                    <option v-if="items.region_admins.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.region_admins" :value="item.id">{{Upper(item.name)}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="departement">Département Administratif <span style="color: red">*</span></label>
                                <select name="region" class="form-control" :disabled="form.id_region_admin === null" required
                                        v-on:change="departement()"  v-model="form.id_departement">
                                    <option v-if="items.departements.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.departements" :value="item.id">{{Upper(item.name)}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="arrondissement">Arrondissement Administratif <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Arrondissement"
                                        autocomplete
                                        required
                                        v-on:change="arrondissement()"
                                        :disabled="form.id_departement=== null"
                                        v-model="form.id_arrondissement"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="Upper(item.name)" v-for="(item,index) in items.arrondissements" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="name">Coordonnée X </label>
                                <input class="form-control" type="number" v-model="form.x" step="0.0000000001"
                                       name="trunk" placeholder="X Location">
                                <span class="help-block " v-if="form.errors.has('x')">
                                          <strong>{{form.errors.get('x')}}</strong>
                                    </span>
                            </div>
                            <div class="col-md-2">
                                <label for="name">Coordonnée Y </label>
                                <input class="form-control" type="number" v-model="form.y" step="0.0000000001"
                                       name="trunk" placeholder="Y Location">
                                <span class="help-block " v-if="form.errors.has('y')">
                                          <strong>{{form.errors.get('y')}}</strong>
                                    </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Pièces jointes (documents, photos, etc ...)
                            </vs-divider>
                            <div class="col-md-12">
                                <label for="support">Support </label>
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
                form: new Form({'id':null, 'id_region':null,'id_leader':null,'id_feature':1,'date':null,'chief':null, 'village':null,'phone':null,'depart':null,
                    'id_region_admin':null,'id_departement':null,'id_arrondissement':null,'x':null,'y':null,
                    'id_title':null,'id_statut':1,'number':null,'trunk':null,'comment':null,'media':[{'name':null,'file':null,'extension':null}]}),
                items:null,
                user:null,
                tmp:null,
                min:null,
                now:null,
                index:null,
                regionDisable:false,
                adminDisable:true,
            }
        },
        beforeMount(){
            axios.get('/feeder/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    if(this.find(this.user.role,'region-feeder')) {
                        this.items.regions.forEach(region =>{
                            if(region.name === this.user.town){
                                this.form.id_region = region.id;
                                return;
                            }
                        });
                        this.regionDisable = true;
                    }
                    this.now = this.getFormatDate(new Date());
                    this.min = this.getFormatDate(new Date('01/01/2023'));
                    console.clear();
                    this.init();
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                this.form.post('/feeder/update')
                    .then(resp =>{
                        window.location.replace('/feeder/list');
                    })
                    .catch(err =>{
                        if (err.response.status === 500){
                            alert('Un problème est survenu avec le serveur');
                            // window.location.reload(true);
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
            addFile(){
                this.form.media.push({'name':null,'file':null,'extension':null});
            },
            removeFile(){
                this.form.media.pop();
            },
            region_admin(){
                this.form.id_departement = null;
                this.form.id_arrondissement = null;
                let tmp = this.element(this.form.id_region_admin,this.tmp.region_admins);
                this.items.departements = tmp.departement;
                this.items.arrondissements = tmp.arrondissement;
            },
            departement(){
                this.form.id_arrondissement = null;
                let tmp = this.element(this.form.id_departement,this.tmp.departements);
                this.form.id_region_admin = tmp.region_admin.id;
                this.items.arrondissements = tmp.arrondissement;
            },
            arrondissement(){
                let tmp = this.element(this.form.id_arrondissement,this.tmp.arrondissements);
                this.form.id_region_admin = tmp.region_admin.id;
                this.form.id_departement = tmp.departement.id;
            },
            region(){
                this.form.id_leader = null;
                this.items.leaders = this.tmp.leaders;
                this.adminDisable = false;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.leaders = tmp.leaders;
                this.items.region_admins = tmp.region_admin;
                this.form.id_region_admin = null;
                this.form.id_departement = null;
                this.form.id_arrondissement = null;
            },
            leader(){
                let tmp = this.element(this.form.id_leader,this.tmp.leaders);
                this.form.id_region = tmp.regions.id;
            },
            init(){
                this.form.id = this.feeder.id;
                this.form.id_region = this.feeder.id_region;
                this.form.id_feature = this.feeder.id_feature;
                this.form.id_title = this.feeder.id_title;
                this.region();
                this.form.id_leader = this.feeder.id_leader;
                this.form.id_region_admin = this.feeder.id_region_admin;
                this.region_admin();
                this.form.id_departement = this.feeder.id_departement;
                this.departement();
                this.form.id_arrondissement = this.feeder.id_arrondissement;
                this.form.date = this.getFormatDate(new Date(this.feeder.date));
                this.form.chief = this.feeder.chief;
                this.form.x = this.feeder.x;
                this.form.y = this.feeder.y;
                this.form.village = this.feeder.village;
                this.form.phone = this.feeder.phone;
                this.form.depart = this.feeder.depart;
                this.form.number = this.feeder.number;
                this.form.trunk = this.feeder.trunk;
                this.form.comment = this.feeder.comment;
            },
            //Fonctions Annexes
            Upper(text){
                return text.toUpperCase();
            },
        },
        props:['feeder'],
    }
</script>

<style scoped>

</style>