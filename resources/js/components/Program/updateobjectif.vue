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
                                <label for="dex">DEX <span style="color: red">*</span></label>
                                <select name="dex" class="form-control" :disabled="dexDisable" required
                                        v-on:change="dex()" v-model="form.id_dex">
                                    <option v-if="items.dexes.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.dexes" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="date">Date <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="date" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.date"
                                           required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('date')">
                                                    <strong>{{form.errors.has('date')}}</strong>
                                                </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label for="p1_projet">P1 Projet <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p1_projet"
                                       required name="p1_projet" placeholder="P1 Projet">
                                <span class="help-block " v-if="form.errors.has('name')">
                                                <strong>{{form.errors.get('p1_projet')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-3">
                                <label for="p1_illegaux">P1 Illegaux <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p1_illegaux"
                                       required name="p1_illegaux" placeholder="P1 Illegaux">
                                <span class="help-block " v-if="form.errors.has('p1_illegaux')">
                                                <strong>{{form.errors.get('p1_illegaux')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-3">
                                <label for="p2_projet">P2 Transfo. <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p2_transfo"
                                       required name="p2_transfo" placeholder="P2 Transfo">
                                <span class="help-block " v-if="form.errors.has('p2_transfo')">
                                                <strong>{{form.errors.get('p2_transfo')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-3">
                                <label for="p2_illegaux">P2 Illegaux <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p2_illegaux"
                                       required name="p2_illegaux" placeholder="P2 Illegaux">
                                <span class="help-block " v-if="form.errors.has('p2_illegaux')">
                                                <strong>{{form.errors.get('p2_illegaux')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-4">
                                <label for="p4_normal">P4 Normalisation <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p4_normal"
                                       required name="p4_normal" placeholder="P4 Normalisation">
                                <span class="help-block " v-if="form.errors.has('p4_normal')">
                                    <strong>{{form.errors.get('p4_normal')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="p4_cpt_com">P4 Cpt Com. <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p4_cpt_com"
                                       required name="p4_cpt_com" placeholder="P4 Cpt Com.">
                                <span class="help-block " v-if="form.errors.has('p4_cpt_com')">
                                    <strong>{{form.errors.get('p4_cpt_com')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="p4_pas_bt_mt">P4 Pass. BT-MT <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p4_pas_bt_mt"
                                       required name="p4_pas_bt_mt" placeholder="P4 Pass. BT-MT">
                                <span class="help-block " v-if="form.errors.has('p4_pas_bt_mt')">
                                    <strong>{{form.errors.get('p4_pas_bt_mt')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="p5_normal">P5 Normalisation <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p5_normal"
                                       required name="p5_normal" placeholder="P5 Normalisation">
                                <span class="help-block " v-if="form.errors.has('p5_normal')">
                                    <strong>{{form.errors.get('p5_normal')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-6">
                                <label for="p4_pas_bt_mt">P5 EP <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.p5_ep"
                                       required name="p5_ep" placeholder="P5 EP">
                                <span class="help-block " v-if="form.errors.has('p5_ep')">
                                    <strong>{{form.errors.get('p5_ep')}}</strong>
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
                            <button class="btn btn-custom btn-bordred" style="display: inline"
                                    id="confirmStudentMemberButton" type="submit" :disabled="form.errors.any()">
                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                Enregistrer
                            </button>
                            &nbsp; &nbsp;&nbsp;&nbsp;
                            <a id="cancelStudent" @click="load" class="btn btn-default waves-effect" style="display: inline">
                                Annuler
                            </a>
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
                form: new Form({'id':null, 'id_region':null,'id_dex':null,'date':null,'p1_projet':null,'p1_illegaux':null,'p4_pas_bt_mt':null,
                    'p5_normal':null,'p2_transfo':null,'p2_illegaux':null,'comment':null,'p4_normal':null,'p4_cpt_com':null,'p5_ep':null}),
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
            });
            this.init();
        },
        methods: {
            submit(form) {
                console.log(form);
                this.form.post('/program/updateobjectif')
                    .then(resp =>{
                        window.location.replace('/program/objectif');
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert('Serveur inaccessible');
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
                this.form.date = this.getFormatDate(new Date(this.program.date));
                this.form.p1_projet = this.program.p1_projet;
                this.form.p1_illegaux = this.program.p1_illegaux;
                this.form.p2_transfo = this.program.p2_transfo;
                this.form.p2_illegaux = this.program.p2_illegaux;
                this.form.p4_normal = this.program.p4_normal;
                this.form.p4_cpt_com = this.program.p4_cpt_com;
                this.form.p4_pas_bt_mt = this.program.p4_pas_bt_mt;
                this.form.p5_normal = this.program.p5_normal;
                this.form.p5_ep = this.program.p5_ep;
                this.form.comment = this.program.comment;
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
            load(){
                window.location.reload(true);
            }
        },
        props: ['program']
    }
</script>

<style scoped>

</style>