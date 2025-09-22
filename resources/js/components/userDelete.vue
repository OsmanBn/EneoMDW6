<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <label for="file">Charger la liste des matricules <span style="color: red">*</span></label>
                                <input name="file" id="file" type="file" v-on:input="file"
                                       required class="form-control" :ref="form.file">
                            </div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <button class="btn btn-custom btn-bordred" style="display: inline"
                                    id="confirmStudentMemberButton" type="submit" :disabled="form.errors.any()">
                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                Supprimer
                            </button>
                            &nbsp; &nbsp;&nbsp;&nbsp;
                            <a href="#" id="cancelModal" class="btn btn-default waves-effect" style="display: inline">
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
        name: "login",
        data() {
            return {
                form: new Form({ 'file':null,'extension':null}),
                items:null,
                user:null,
                tmp:null,
                regionDisable:false,
                dexDisable:false,
            }
        },
        methods: {
            submit(form) {
                this.form.post('delete')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 403) {
                            alert('Authorisation requise');
                        }
                        if (err.response.status === 413) {
                            alert('Fichier supérieur à 7 Mo');
                        }
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                        // window.location.reload(true);
                    });
            },
            file(){
                $('#file').change(e =>{
                    var fileReader = new FileReader();
                    var split = e.target.files[0].name.split('.');
                    this.form.extension = split[split.length-1];
                    fileReader.readAsDataURL(e.target.files[0]);
                    fileReader.onload = (e)=>{
                        this.form.file = e.target.result;
                    }
                });
            },
            load(){
                window.location.reload(true);
            }
        }
    }
</script>

<style scoped>

</style>