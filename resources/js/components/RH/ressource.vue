<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">

                        <div class="form-group ">
                            <div class="col-xs-12">
                                <label for="name">Nom</label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom">
                                <span class="help-block " v-if="form.errors.has('name')">
                                                <strong>{{form.errors.get('name')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-6">
                                <label for="matricule">Matricule</label>
                                <input class="form-control" type="text" v-model="form.matricule"
                                       required name="matricule" placeholder="Matricule">
                                <span class="help-block " v-if="form.errors.has('matricule')">
                                                <strong>{{form.errors.get('matricule')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-6">
                                <label for="grade">Grade</label>
                                <select name="grade" class="form-control" required v-model="form.id_grade">
                                    <option v-if="items.grades.length==0" value="" disabled>Aucune valeur</option>
                                    <option v-for="item in items.grades" :value="item.id">{{item.name}}</option>
                                </select>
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
                form: new Form({ 'name':null,'id_grade':null,'matricule':null}),
                items: null,
            }
        },
        beforeMount(){
            axios.get('/rh/data')
                .then(resp =>{
                  this.items = resp.data.item;
                console.clear();
            }).catch(err =>{
                    console.log(err);
            });
        },
        methods: {
            submit(form) {
                this.form.post('/rh/create-ressource')
                   .then(resp =>{
                    window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert('On n\'arrive pas à accéder à la base de données');
                            window.location.reload(true);
                        }
                        console.log(err);
                    });

            },
        }
    }
</script>

<style scoped>

</style>