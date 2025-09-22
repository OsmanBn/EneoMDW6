<template>
    <div class="col-sm-2">
        <div class="m-b-30" style="float: right;">
            <button class="btn btn-primary waves-effect waves-light"
                    style="color:orange;" @click="popupActiv=true">
                <i class="fa fa-plus"></i>
                Créer une alerte
            </button>
        </div>
        <div class="centerx">
            <vs-popup
                    style="font-size: 15px; color: black!important;"
                    background-color="rgba(0,0,0,.9)"
                    background-color-popup="white"
                    title="CREATION D'UNE NOUVELLE ALERTE"
                    :active.sync="popupActiv"
            >
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label for="name">Nom <span style="color: red">*</span></label>
                                        <input class="form-control" name="name" v-model="form.name" required
                                               type="text" placeholder="Nom de l'alerte">
                                        <span class="help-block " v-if="form.errors.has('name')">
                                            <strong>{{form.errors.get('name')}}</strong> </span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6">
                                        <label for="number">Nombre de jours <span style="color: red">*</span></label>
                                        <input class="form-control" name="number" v-model="form.number" required
                                               type="number" placeholder="Nombre de jours avant ou après">
                                        <span class="help-block " v-if="form.errors.has('number')">
                                            <strong>{{form.errors.get('number')}}</strong> </span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="icon">Par rapport <span style="color: red">*</span></label>
                                        <vs-select
                                                class="selectExample"
                                                label-placeholder="icon"
                                                autocomplete
                                                required
                                                v-model="form.rapport"
                                                width="100%"
                                        >
                                            <vs-select-item :key="index" :value="item.value" :text="item.text" v-for="(item,index) in rapports"/>
                                        </vs-select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-4">
                                        <label for="number">Heure d'alerte <span style="color: red">*</span></label>
                                        <input class="form-control" name="time" v-model="form.hour"
                                               type="time" placeholder="heure" required>
                                        <span class="help-block " v-if="form.errors.has('hour')">
                                            <strong>{{form.errors.get('hour')}}</strong> </span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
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
                                                type="submit" :disabled="form.errors.any()" v-show="form.statut !==null">
                                            <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                            Créer
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </vs-popup>
        </div>
    </div>
</template>


<script>

    import Form from "acacha-forms";

    export default {
        name: "login",
        data() {
            return {
                form: new Form({'name':null,'number':null,'rapport':null,'hour':'08:00','comment':null}),
                popupActiv:false,
                rapports: [
                    {
                        'text':'Avant deadline',
                        'value':-1
                    },
                    {
                        'text':'Après génération',
                        'value':1
                    }
                ],
            }
        },
        methods: {
            submit(){
                this.form.post('savealert')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                    })
            }
        },
        props: ['icons','domaines']
    }
</script>

<style scoped>

