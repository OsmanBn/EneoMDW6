<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">

                        <div class="form-group ">
                            <div class="col-md-6">
                                <label for="reseau">Réseau  <span style="color: red">*</span></label>
                                <select name="reseau" class="form-control" required v-model="form.id_type_reseau">
                                    <option v-if="items.reseaux.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.reseaux" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="price">Prix (KFCFA) <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.price"
                                       required name="price" step="1" placeholder="Prix en KFCFA">
                                <span class="help-block " v-if="form.errors.has('price')">
                                        <strong>{{form.errors.get('price')}}</strong>
                                    </span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <label for="name">Nom <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom">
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
                            <button @click="load" class="btn btn-default waves-effect" style="display: inline">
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
                form: new Form({'name':null,'price':null,'id_type_reseau':null}),
                items:null,
            }
        },
        beforeMount(){
            axios.get('/incident/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    console.clear();
                    console.log(this.items.reseaux);
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                this.form.post('saveisolateur')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            window.location.reload(true);
                        }
                        console.log(err);
                    })

            },
            load(){
                window.location.reload(true);
            }
        }
    }
</script>

<style scoped>

</style>