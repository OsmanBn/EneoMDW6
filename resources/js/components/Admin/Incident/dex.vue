<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">

                        <div class="form-group ">
                            <div class="col-md-4">
                                <label for="region">Region</label>
                                <select name="region" class="form-control" required v-model="form.id_region">
                                    <option v-if="items.regions.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.regions" :value="item.id">{{item.name}}</option>
                                </select>
                            </div>
                            <div class="col-xs-8">
                                <label for="name">Dex</label>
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
                form: new Form({'id_region':null,'name':null}),
                items:null
            }
        },
        beforeMount(){
            axios.get('/incident/data')
                .then(resp =>{
                    this.items = resp.data.item;

                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                this.form.post('savedex')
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
        }
    }
</script>

<style scoped>

</style>