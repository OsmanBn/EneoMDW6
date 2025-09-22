<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="col-md-2">
                                <label for="code">Code  <span style="color: red">*</span></label>
                                <input class="form-control" name="code" v-model="form.code"
                                       type="text" placeholder="Code de la formation">
                                <span class="help-block " v-if="form.errors.has('code')">
                                    <strong>{{form.errors.get('code')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <label for="code">Nom  <span style="color: red">*</span></label>
                                <input class="form-control" name="name" v-model="form.name"
                                       type="text"
                                       placeholder="Nom de la formation">
                                <span class="help-block " v-if="form.errors.has('code')">
                                    <strong>{{form.errors.get('code')}}</strong>
                                </span>
                            </div>
                            <div class="col-md-2">
                                <label for="agence">Type (Population) <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Type de formation"
                                        autocomplete
                                        required
                                        v-model="form.id_type"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.types" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="agence">Objectif <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Objectif de la formation"
                                        autocomplete
                                        required
                                        v-model="form.id_purpose"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.purposes" />
                                </vs-select>
                            </div>
                            <div class="col-md-2">
                                <label for="code">Validité (En mois) <span style="color: red">*</span></label>
                                <input class="form-control" name="validity" v-model="form.validity"
                                       type="number" placeholder="validité de la formation" step="1" min="0">
                                <span class="help-block " v-if="form.errors.has('code')">
                                    <strong>{{form.errors.get('validity')}}</strong>
                                </span>
                            </div>
                        </div>
                        <br>
                        <div class="form-group">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Pièces jointes (documents, photos, etc ...)
                            </vs-divider>
                            <div class="col-md-12">
                                <label for="support">Support</label>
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
                            <div class="col-md-12">
                                <label for="comment">Commentaire</label>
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
                form: new Form({'id':null, 'code':null, 'name':null, 'id_type':null, 'id_purpose':null, 'validity':null,'comment':null,
                    'media':[{'name':null,'file':null,'extension':null}],}),
                items:null,
                tmp:null,
            }
        },
        beforeMount(){
            axios.get('/authorization/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.items.habilitations = this.items.habilitations.filter((value) => value.level>200);
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    this.init();
                    console.clear();
                }).catch(err =>{
                console.log(err);
            });
        },
        methods: {
            submit(form) {
                console.log(this.form);
                this.form.post('/authorization/updatetraining')
                    .then(resp =>{
                        window.location.replace('/authorization/training');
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
            init(){
                this.form.id = this.training.id;
                this.form.id_type = this.training.id_type;
                this.form.id_purpose = this.training.id_purpose;
                this.form.code = this.training.code;
                this.form.name = this.training.name;
                this.form.validity = this.training.validity;
                this.form.comment = this.training.comment;

            },
        },
        props:['training'],
    }
</script>

<style scoped>

</style>