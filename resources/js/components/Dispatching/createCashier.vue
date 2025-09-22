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
                                <label for="dex">DEC <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" :disabled="dexDisable" required
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="agence">Agence <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Agence"
                                        autocomplete
                                        :disabled="agenceDisable"
                                        v-on:change="agence()"
                                        required
                                        v-model="form.id_agence"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.agences" />
                                </vs-select>
                            </div>
                            <div class="col-md-3">
                                <label for="date">Date</label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control" disabled
                                           placeholder="dd/mm/yyyy" v-model="form.date"
                                           id="datepicker-autoclose" required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date')">
                                                    <strong>{{form.errors.has('date')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-1" style="margin-left: -10px;">
                                <label for="hour">Heure <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="time" name="time" class="form-control" min="06:00" max="19:00"
                                           required v-model="form.time">
                                    <span class="help-block " v-if="form.errors.has('time')">
                                                    <strong>{{form.errors.has('time')}}</strong>
                                                </span>
                                </div>
                            </div>
                        </div>
                        <br><br>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Assignations (Caisses & Caissières)
                            </vs-divider>
                            <div class="col-md-12">
                                <div class="row" v-for="(row,index) in form.assign">
                                    <div class="col-md-4">
                                        <label for="caisse">Caisses <span style="color: red">*</span></label>
                                        <vs-select
                                                placeholder="Recherche ..."
                                                class="selectExample"
                                                label-placeholder="Caisse"
                                                autocomplete
                                                v-on:change="clear = true"
                                                required
                                                v-model="row.id_caisse"
                                                width="100%"
                                        >
                                            <vs-select-item :key="ligne" :value="item.id" :text="item.name" v-for="(item,ligne) in reduct(items.caisses,index,'id_caisse')" />
                                        </vs-select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="caisse">caissières <span style="color: red">*</span></label>
                                        <vs-select
                                                placeholder="Recherche ..."
                                                class="selectExample"
                                                label-placeholder="cashier"
                                                autocomplete
                                                v-on:change="clear = true"
                                                required
                                                v-model="row.id_cashier"
                                                width="100%"
                                        >
                                            <vs-select-item :key="ligne" :value="item.id" :text="item.name+' ('+item.function.name+')'" v-for="(item,ligne) in reduct(items.cashiers,index,'id_cashier')" />
                                        </vs-select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="name">Commentaire</label>
                                        <input class="form-control" type="text" v-model="row.comment"
                                               name="name" placeholder="Commentaire">
                                    </div>
                                    <div class="btn btn-icon btn-info btn-rounded"
                                         @click="addFile" v-show="index === 0 && form.assign.length < items.caisses.length && form.assign.length < items.cashiers.length"
                                         style=" float: left; text-align: center; margin-top: 22px;">
                                        <i class="fa fa-plus"></i></div>
                                    <div class="col-md-1" style="margin-left: 30px;" v-show="index === 0 && clear">
                                        <label for="clear">Effacer</label>
                                        <div class="btn btn-icon btn-danger btn-rounded"
                                             @click="clean"
                                             style=" float: left; text-align: center;">
                                            <i class="fa fa-times"></i></div>
                                    </div>
                                    <div class="btn btn-icon btn-danger btn-rounded"
                                         @click="removeFile" v-show="index === 1"
                                         style=" float: left; text-align: center; margin-top: 22px;">
                                        <i class="fa fa-minus"></i></div>
                                    <br><br><br>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Observation générale</label>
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
                                    Assigner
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
                form: new Form({ 'id_region': null, 'id_dex':null,'id_agence':null,'date':null,'time':null,
                    'assign':[{'id_caisse':null,'id_cashier':null,'comment':null}],'comment':null,}),
                items:null,
                tmp:null,
                search:false,
                exit:false,
                user:null,
                regionDisable:false,
                dexDisable:false,
                agenceDisable:false,
                clear: false,
            }
        },
        beforeMount(){
            axios.get('/dispatching/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    if(this.find(this.user.role,'region-dispatch')) {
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
                    if(this.find(this.user.role,'dex-dispatch')) {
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
                    if(this.find(this.user.role,'agence-dispatch')) {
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
            this.form.date = this.getFormatDate(new Date());
            console.log(this.items);
        },
        methods: {
            submit(form) {
                this.form.post('/dispatching/createcashier')
                    .then(resp =>{
                        // console.log(resp.data);
                        window.location.replace('/dispatching/cashier');
                    })
                    .catch(err =>{
                        if (err.response.status === 413) {
                            alert('Fichier supérieur à 7 Mo');
                        }
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                    });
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
                this.clear = true;
            },
            dex(){
                this.form.id_agence = null;
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_region = tmp.region.id;
                this.items.agences = tmp.agence;
                this.clear = true;
            },
            agence(){
                let tmp = this.element(this.form.id_agence,this.tmp.agences);
                this.form.id_region = tmp.region.id;
                this.form.id_dex = tmp.dex.id;
                this.clear = true;
            },
            reduct(tab, index, type){
                let tmp;
                tmp = this.form.assign.filter(item =>{
                    return item[type] !== undefined && item[type] !== null && this.form.assign.indexOf(item) !== index;
                });
                if(tmp.length === 0) return tab;
                return tab.filter(item => {
                    return tmp.find(element => {
                        return element[type] === item.id;
                    }) === undefined;
                });
            },
            find(arr,text){
                let tmp = false;
                arr.forEach(element=>{
                    if(element.role.name === text) return tmp=true;
                });
                return tmp;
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
            clean(){
                if(this.find(this.user.role,'nation-dispatch') || this.find(this.user.role,'admin')){
                    this.form.id_agence = null;
                    this.form.id_dex = null;
                    this.form.id_region = null;
                    this.items.dexes = this.tmp.dexes;
                    this.items.agences = this.tmp.agences;
                    this.items.caisses = this.tmp.caisses;
                    this.items.cashiers = this.tmp.cashiers;
                }
                else if(this.agenceDisable === true) this.agence();
                else if(this.dexDisable === true) this.dex();
                else if(this.regionDisable === true) this.region();
                this.form.assign = [{'id_caisse':null,'id_cashier':null,'comment':null}];
                console.clear();
                return this.clear = false;
            },
            addFile(){
                this.form.assign.push({'id_caisse':null,'id_cashier':null,'comment':null});
                console.clear();

            },
            removeFile(){
                this.form.assign.pop();
                console.clear();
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
        }
    }
</script>

<style scoped>

</style>