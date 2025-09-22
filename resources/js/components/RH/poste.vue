<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="lieu">Lieu*</label>
                                <input type="text" class="form-control" required v-model="form.lieu" placeholder="Lieu">
                            </div>
                            <div class="col-md-3">
                                <label for="grade">Grade*</label>
                                <select name="grade" class="form-control" required v-model="form.id_grade">
                                    <option v-if="items.grades.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.grades" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="categorie">Categorie*</label>
                                <select name="categorie" class="form-control" required v-model="form.id_categorie">
                                    <option v-if="items.categories.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.categories" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-6" style="height:300px;">
                                <selection :selections="items.feuilles"></selection>
                            </div>
                            <div class="col-md-6">
                                <label for="grade">Fonction</label>
                                <input type="text" class="form-control" required v-model="form.fonction" placeholder="Fonction">
                                <div class="row" style="margin-top:20px;">
                                    <div class="col-md-6">
                                        Assigner une ressource : &nbsp;
                                        <input type="checkbox" v-model="form.assign" @click="assigner">
                                    </div>
                                    <div class="col-md-6">
                                        Définir comme besoin : &nbsp;
                                        <input type="checkbox" v-model="form.besoin" @click="besoiner">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" v-if="form.assign || form.besoin">
                            <div class="col-md-5" v-if="form.assign">
                                <label for="ressource">Ressource</label>
                                <select name="ressource" class="form-control" required v-model="form.id_ressource" @click="ressource">
                                    <option v-if="items.ressources.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.ressources" :value="item.id" :disabled="item.utilise==1?true:false">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-3" v-if="form.assign">
                                <label for="matricule">Matricule</label>
                                <input type="text" class="form-control" required disabled v-model="form.matricule" placeholder="Matricule">
                            </div>
                            <div class="col-md-2" v-if="form.assign">
                                <label for="grade">grade</label>
                                <input type="text" class="form-control" required disabled v-model="form.grade" placeholder="Grade">
                            </div>
                            <div class="col-md-2" v-if="form.assign">
                                <label for="ast">Ast</label>
                                <select name="ast" class="form-control" required v-model="form.id_ast">
                                    <option v-if="items.asts.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.asts" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-2" v-if="form.besoin">
                                <label for="critique">Niveau critique</label>
                                <select name="critique" class="form-control" required v-model="form.id_critique">
                                    <option v-if="items.critiques.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.critiques" :value="item.id">{{item.level}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <div class="col-xs-12">
                                <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light"
                                        type="submit" :disabled="form.errors.any()">
                                    <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                    Créer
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
    import VJstree from 'vue-jstree/src/tree.vue'

    export default {
        name: 'VTreeSelect',
        data() {
            return {
                items:null,
                tmp:null,
                feuille:null,
                form: new Form({'id_feuille':null,'id_grade':null,'id_categorie':null,'lieu':null,'fonction':null,'id_ast':null,
                    'id_ressource':null,'id_critique':null,'matricule':null,'grade':null,'besoin':false,'assign':false}),
            }
        },
        beforeMount(){
            axios.get('/rh/data')
                    .then(resp => {
                this.items = resp.data.item;
                this.data = this.list(this.items.feuilles);
                this.tmp = jQuery.extend(true, {}, resp.data.item);
            }).catch(err => {
                    console.log(err);
            });
//            this.loop();
        },
        methods: {
            list(feuilles){
                var profond = [];
                feuilles.forEach(feuille =>{
                    profond.push({
                    'text':feuille.name,
                    'id':feuille.id,
                    'children':this.list(feuille.children)
                });
            });
                return profond;
            },
            submit(form) {
                var feuille = document.getElementById('selection').value;
                if(feuille===null || feuille===""){
                    alert('Vous devez choisir un service');
                    this.form.fonction = null;
                    return;
                }else this.form.id_feuille = feuille;
                console.clear();
                this.form.post('/rh/create')
                        .then(resp =>{
                            window.location.replace('/rh/list');
                }).catch(err =>{
                        console.log(err);
                })

            },
            change(){
//                console.clear();
                var feuille = document.getElementById('selection').value;
                if(feuille===null || feuille === ""){
                    this.items.fonctions = this.tmp.fonctions;
                }else{
                    this.items.fonctions = [];
                    this.tmp.fonctions.forEach(fonction=>{
                       if(''+fonction.id_feuille === feuille){
                            this.items.fonctions.push(fonction);
                        }
                    });
                }
            },
//            verif(){
//                var inter = document.getElementById('selection');
//                if(inter === null) return;
//                inter = inter.value;
//                if(inter !== this.feuille){
//                    this.feuille = inter;
//                    this.change(this.feuille);
//                }
//            },
//            loop(){
//                this.verif();
//                setTimeout(this.loop,1000);
//            },
            assigner(){
                this.form.besoin = false;
                this.form.id_ressource = null;
                if(!this.form.assign){
                    this.form.matricule = null;
                    this.form.grade = null;
                    this.form.id_ast = null;
                }
            },
            besoiner(){
                this.form.assign = false;
                this.form.id_critique = null;
                this.form.matricule = null;
                this.form.grade = null;
                this.form.id_ast = null;
            },
            ressource(){
                if(this.form.id_ressource !== null && this.form.id_ressource !== ""){
                    this.tmp.ressources.forEach(ressource =>{
                        if(ressource.id === this.form.id_ressource){
                            this.form.matricule = ressource.matricule;
                            this.form.grade = ressource.grade.name;
                        }
                    });
                }else{
                    this.form.matricule = null;
                    this.form.grade = null;
                }
            }
        },
    }
</script>

<style scoped>

</style>