<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="region">Region <span style="color: red">*</span></label>
                                <select name="region" class="form-control" disabled required
                                        v-on:change="region()" v-model="form.id_region" >
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="dex">DEX <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" disabled required
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-7">
                                <label for="name">Nom du poste construit <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom">
                                <span class="help-block " v-if="form.errors.has('name')">
                                                <strong>{{form.errors.get('name')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-5">
                                <label for="transfo">Nombre de transformateurs <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.transfo"
                                       required name="transfo" placeholder="Transformateur">
                                <span class="help-block " v-if="form.errors.has('transfo')">
                                                <strong>{{form.errors.get('transfo')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-md-3">
                                <label for="action">Action <span style="color: red">*</span></label>
                                <select name="action" class="form-control" v-model="form.id_action" required>
                                    <option v-if="items.actions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.actions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="date">Date livraison chantier <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.date_livraison"
                                           required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date_livraison')">
                                                    <strong>{{form.errors.has('date_livraison')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="statut">Statut <span style="color: red">*</span></label>
                                <select name="statut" class="form-control" v-model="form.id_statut" required
                                        :style="'background-color: #'+color">
                                    <option v-if="items.statuts.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.statuts" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-md-6">
                                <label for="km_bt">Kilomètre de câble BT nécessaire <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.km_bt" step="0.01"
                                       required name="km_bt" placeholder="Longueur BT">
                                <span class="help-block " v-if="form.errors.has('km_bt')">
                                                <strong>{{form.errors.get('km_bt')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-6">
                                <label for="km_mt">Kilomètre de câble MT nécessaire <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.km_mt" step="0.01"
                                       required name="km_mt" placeholder="Longueur MT">
                                <span class="help-block " v-if="form.errors.has('km_mt')">
                                                <strong>{{form.errors.get('km_mt')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label for="comment">Commentaire</label>
                                <textarea name="comment" class="form-control" id="comment" v-model="form.comment"
                                          placeholder="Veuiller laisser un commentaire" rows="3"></textarea>
                                <span class="help-block " v-if="form.errors.has('comment')">
                                                <strong>{{form.errors.get('comment')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-md-12">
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
                form: new Form({'id_region':null, 'id_dex':null,'id':null,'name':null,'transfo':null,'km_mt':null,
                    'km_bt':null,'date_livraison':null,'comment':null,'id_statut':null,'id_action':null}),
                color:'B0FCC3',
                items:null,
                user:null,
                tmp:null,
                regionDisable:false,
                dexDisable:false,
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
                                this.form.id_region = region;
                                this.items.dexes = this.form.id_region.dex;
                                this.form.id_region = this.form.id_region.id;
                                return;
                            }
                        });
                        this.regionDisable = true;
                    }
                    if(this.find(this.user.role,'dex-program')) {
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
                    console.clear();
                }).catch(err =>{
                console.log(err);
            })
            this.init();
        },
        methods: {
            submit(form) {
                this.form.post('/program/updatetwo')
                    .then(resp =>{
                        window.location.replace('/program/two');
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            window.location.reload(true);
                        }
                        console.log(err);
                    })
            },
            region(){
                this.form.id_dex = null;
                let tmp = this.element(this.form.id_region,this.tmp.regions);
                this.items.dexes = tmp.dex;
            },
            dex(){
                let tmp = this.element(this.form.id_dex,this.tmp.dexes);
                this.form.id_depart = null;
                this.form.id_base = null;
                this.form.id_region = tmp.region.id;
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
            init(){
                this.form.id = this.program.id;
                this.form.id_region = this.program.id_region;
                this.form.id_dex = this.program.id_dex;
                this.form.name = this.program.name;
                this.form.transfo = this.program.transfo;
                this.form.date_livraison = this.getFormatDate(new Date(this.program.date_livraison));
                this.form.km_mt = this.program.km_mt;
                this.form.km_bt = this.program.km_bt;
                this.form.comment = this.program.comment;
                this.form.id_statut = this.program.id_statut;
                this.form.id_action = this.program.id_action;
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
        },
        props: ['program']
    }
</script>

<style scoped>

</style>