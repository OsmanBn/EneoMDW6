<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12" style="margin-top:-50px;">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">
                        <div class="from-group">
                            <div class="col-md-6">
                                <label for="cause">Electricien <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Electricien"
                                        autocomplete
                                        required
                                        disabled
                                        v-model="id_electrician"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="'('+item.matricule+')-'+item.name" v-for="(item,index) in items.electricians" />
                                </vs-select>
                            </div>
                            <div class="col-md-6">
                                <label for="cause">Décision <span style="color: red">*</span></label>
                                <vs-select
                                        placeholder="Recherche ..."
                                        class="selectExample"
                                        label-placeholder="Statut"
                                        autocomplete
                                        required
                                        v-model="form.id_result"
                                        width="100%"
                                >
                                    <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in items.results" />
                                </vs-select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="born_at">Date de prise d'effet <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="start_at" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.start_at" :min="start_at" :max="form.end_at"required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('start_at')">
                                                    <strong>{{form.errors.has('start_at')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-6"  v-show="form.id_result===4">
                                <label for="born_at">Date de prise de fin <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="end_at" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.end_at" :min="form.start_at" :max="end_at" :required="form.id_result===4">
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('end_at')">
                                                    <strong>{{form.errors.has('end_at')}}</strong>
                                                </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group " v-show="form.id_result>2">
                            <div class="col-md-6">
                                <label for="born_at">Observation de discipline <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.decision"
                                       :required="form.id_result>2" name="name" placeholder="Décision de discipline">
                                <span class="help-block " v-if="form.errors.has('decision')">
                                                <strong>{{form.errors.get('decision')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-6">
                                <label for="born_at">Action de correction <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.correction"
                                       :required="form.id_result>2" name="name" placeholder="Action de correction">
                                <span class="help-block " v-if="form.errors.has('correction')">
                                                <strong>{{form.errors.get('correction')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group" v-show="form.id_result>2">
                            <div class="col-md-8">
                                <label for="born_at">Motif <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.motif"
                                       :required="form.id_result>2" name="name" placeholder="Motif de décision">
                                <span class="help-block " v-if="form.errors.has('motif')">
                                                <strong>{{form.errors.get('motif')}}</strong>
                                            </span>
                            </div>
                            <div class="col-md-4" style="margin-top:30px;">
                                <input type="checkbox" v-model="form.top"> &nbsp;
                                Informer le TOP 200
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-6">
                                <label for="sign_at">Date de prise de décision <span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="date" name="sign_at" class="form-control"
                                           placeholder="dd/mm/yyyy" v-model="form.sign_at" :min="start_at" :max="now"required>
                                    <span class="input-group-addon bg-primary b-0 text-white"><i
                                            class="ti-calendar"></i></span>
                                    <span class="help-block " v-if="form.errors.has('sign_at')">
                                                    <strong>{{form.errors.has('sign_at')}}</strong>
                                                </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="sign_by">Décidé par ? <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.sign_by" required
                                       name="sign_by" placeholder="Nom du signataire">
                                <span class="help-block " v-if="form.errors.has('sign_by')">
                                          <strong>{{form.errors.get('sign_by')}}</strong>
                                    </span>
                            </div>
                        </div>
                        <div class="form-group " v-show="form.id_result>1">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray">
                                Pièces jointes (documents, photos, etc ...)
                            </vs-divider>
                            <div class="col-md-12">
                                <label for="support">Support de décision </label>
                                <div class="row" v-for="(row,index) in form.media">
                                    <div class="col-md-5">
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
                            <div class="col-md-12" style="margin-top: -20px;">
                                <label for="comment">Commentaire / Description</label>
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
                            <button id="cancelStudent" class="btn btn-default waves-effect" style="display: inline" v-on:click="load()">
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
                form: new Form({'id_electrician':null,'id_result':null,'start_at':null,'end_at':null,'sign_at':null,'sign_by':null,'top':false,
                    'correction':null,'decision':null,'motif':null,'comment':null,'media':[{'name':null,'file':null,'extension':null}]}),
                items:null,
                tmp:null,
                user:null,
                start_at:null,
                end_at:null,
                now:null,
            }
        },
        beforeMount(){
            axios.get('/authorization/data')
                .then(resp =>{
                    this.items = resp.data.item;
                    this.user = this.items.user;
                    this.tmp = jQuery.extend(true, {}, resp.data.item);
                    this.start_at = this.getFormatDate(this.addDays(new Date(),-1,"Y"));
                    this.end_at = this.getFormatDate(this.addDays(new Date(),2,"Y"));
                    this.now = this.getFormatDate(new Date());
                    console.clear();
                }).catch(err =>{
                console.log(err);
            })
        },
        methods: {
            submit(form) {
                this.form.post('../savesanction')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert("Problème au niveau du serveur");
                            // window.location.reload(true);
                        }
                        console.log(err);
                    })

            },
            load(){
                window.location.reload(true);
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
            addDays(date, pas,type) {
                return new Date(
                    type==="Y"?date.getFullYear()+pas:date.getFullYear(),
                    type==="M"?date.getMonth()+pas:date.getMonth(),
                    type==="D"?date.getDate()+pas:date.getDate(),
                    type==="h"?date.getHours()+pas:date.getHours(),
                    type==="m"?date.getMinutes()+pas:date.getMinutes(),
                    type==="s"?date.getSeconds()+pas:date.getSeconds(),
                    type==="milli"?date.getMilliseconds()+pas:date.getMilliseconds()
                );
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
        },
        computed:{
            id_electrician: function(){
                var name = document.getElementById('sanction');
                this.form.id_electrician = name.innerText;
                return this.form.id_result*0+name.innerText;
            }
        }
    }
</script>

<style scoped>

</style>