<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">

                        <div class="form-group ">
                            <div class="col-md-7" style="height:300px;">
                                <selection :selections="items.feuilles" title="Service parent*"></selection>
                            </div>
                            <div class="col-md-5">
                                <label for="region">Region</label>
                                <input type="text" class="form-control" required v-model="form.region" placeholder="Region" disabled>
                                <label for="name">Nom</label>
                                <input type="text" name="name" class="form-control" required v-model="form.name" placeholder="Nom service" >
                                <span class="help-block " v-if="form.errors.has('name')">
                                    <strong>{{form.errors.get('name')}}</strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <button class="btn btn-custom btn-bordred" style="display: inline"
                                    id="confirmStudentMemberButton" type="submit" :disabled="form.errors.any()">
                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                Ajouter
                            </button>
                            &nbsp; &nbsp;&nbsp;&nbsp;
                            <button id="cancelStudent" class="btn btn-default waves-effect" style="display: inline">
                                Annuler
                            </button>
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
                form: new Form({ 'name':null,'id_parent':null,'region':null,'id_region':null}),
                items:null,
                feuille:null,
            }
        },
        beforeMount(){
            axios.get('/rh/data')
                .then(resp => {
                    this.items = resp.data.item;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                }).catch(err => {
                        console.log(err);
                });
            this.loop();
        },
        methods: {
            submit(form) {
                var feuille = document.getElementById('selection').value;
                if(feuille===null || feuille==="")alert('Vous devez choisir le service parent');
                else this.form.id_parent = feuille;
                this.form.post('saveorganisation')
                    .then(resp =>{
                        window.location.reload(true);
            })
            .catch(err =>{
                    if (err.response.status === 500) {
                        alert('Enregistrement impossible, une erreur s\'est produite');
                    window.location.reload(true);
                }
                console.log(err);
            })

            },
            change(){
                console.clear();
                var item = document.getElementById('selection').value;
                if(item===null || item === ""){
                    this.form.region = null;
                }else{
                    this.tmp.alls.forEach(feuille=>{
                        if(''+feuille.id === item){
                        this.form.id_region = feuille.region.id;
                        this.form.region = feuille.region.name;
                        this.form.id_parent = item;
                    }
                });
                }
            },
            verif(){
                var inter = document.getElementById('selection');
                if(inter === null) return;
                inter = inter.value;
                if(inter !== this.feuille){
                    this.feuille = inter;
                    this.change(this.feuille);
                }
            },
            loop(){
                this.verif();
                setTimeout(this.loop,1000);
            },
        },
    }
</script>

<style scoped>

</style>