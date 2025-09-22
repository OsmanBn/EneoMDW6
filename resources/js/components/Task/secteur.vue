<template>
    <div class="col-sm-2">
        <div class="m-b-30" style="float: right;">
            <button class="btn btn-primary waves-effect waves-light"
                    style="color:orange;" @click="popupActiv=true">
                <i class="fa fa-plus"></i>
                Créer un domaine
            </button>
        </div>
        <div class="centerx">
            <vs-popup
                    style="font-size: 15px; color: black!important;"
                    background-color="rgba(0,0,0,.9)"
                    background-color-popup="white"
                    title="CREATION D'UN NOUVEAU DOMAINE"
                    :active.sync="popupActiv"
            >
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                                <div class="form-group">
                                    <div class="col-md-8">
                                        <label for="name">Nom <span style="color: red">*</span></label>
                                        <input class="form-control" name="name" v-model="form.name"
                                               type="text" placeholder="Nom du secteur">
                                        <span class="help-block " v-if="form.errors.has('name')">
                                            <strong>{{form.errors.get('name')}}</strong> </span>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="domaine">Secteur <span style="color: red">*</span></label>
                                        <vs-select
                                                placeholder="Recherche ..."
                                                class="selectExample"
                                                label-placeholder="domaine"
                                                autocomplete
                                                required
                                                v-model="form.id_domaine"
                                                width="100%"
                                        >
                                            <vs-select-item :key="index" :value="item.id" :text="item.name" v-for="(item,index) in domaines">
                                                {{item.name}}
                                            </vs-select-item>
                                        </vs-select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-8">
                                        <label for="icon">Icon <span style="color: red">*</span></label>
                                        <vs-select
                                                class="selectExample"
                                                label-placeholder="icon"
                                                autocomplete
                                                required
                                                v-model="form.id_icon"
                                                width="100%"
                                        >
                                            <vs-select-item :key="index" :value="item.name" :text="item.name" v-for="(item,index) in icons"/>
                                        </vs-select>
                                    </div>
                                    <div class="col-xs-1"></div>
                                    <div class="col-xs-3">
                                        <span>
                                            <i style="font-size: 40px; margin-top:12%;" :class="form.id_icon"></i>
                                        </span>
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
                form: new Form({'id_icon':null,'name':null,'id_domaine':null,'comment':null}),
                popupActiv:false,
            }
        },
        methods: {
            submit(){
                console.log(this.form);
                this.form.post('/todolist/secteur')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                    })
            },
        },
        props: ['icons','domaines']
    }
</script>

<style scoped>

