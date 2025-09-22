<template>
    <div class="col-sm-2">
        <div class="m-b-30" style="float: right;">
            <button class="btn btn-primary waves-effect waves-light"
                    style="color:orange;" @click="popupActiv=true">
                <i class="fa fa-plus"></i>
                Créer un groupe
            </button>
        </div>
        <div class="centerx">
            <vs-popup
                    style="font-size: 15px; color: black!important;"
                    background-color="rgba(0,0,0,.9)"
                    background-color-popup="white"
                    title="CREATION D'UN NOUVEAU GROUPE"
                    :active.sync="popupActiv"
            >
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                                <div class="form-group">
                                    <div class="col-md-6">
                                        <label for="name">Nom <span style="color: red">*</span></label>
                                        <input class="form-control" name="name" v-model="form.name"
                                               type="text" placeholder="Nom du groupe" required>
                                        <span class="help-block " v-if="form.errors.has('name')">
                                            <strong>{{form.errors.get('name')}}</strong> </span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="name">Utilisateurs <span style="color: red">*</span></label>
                                        <vs-select
                                                placeholder="Recherche ..."
                                                autocomplete
                                                v-on:change="selection"
                                                vs-chips
                                                :max-selected="users.length+2"
                                                required
                                                multiple
                                                v-model="form.id_users"
                                                width="100%"
                                        >
                                            <vs-select-item :key="0" :value="0" text="Tout le monde"/>
                                            <hr style="margin-bottom: -3px; margin-top: -2px">
                                            <vs-select-item :key="index+1" :text="item.name" :value="item.id" v-for="(item,index) in users" />
                                        </vs-select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <span style="color:grey; font-style:italic; font-size:80%" v-for="(item,index) in selected">
                                            <i v-if="index === 0">[</i>
                                            <i v-if="index !== 0">, </i>
                                            {{item.name}}
                                            <i v-if="index === selected.length-1">]</i>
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
                form: new Form({'id_users':[],'name':null,'comment':null}),
                popupActiv:false,
                selected:[],
                already:false,
                select:false,
            }
        },
        methods: {
            submit(){
                if(this.form.id_users.includes(0)) this.form.id_users.splice(this.form.id_users.indexOf(0), 1);
                if(this.form.id_users.length <= 1) return alert('Un groupe contient au moins 2 personnes');
                this.form.post('savegroup')
                    .then(resp =>{
                        window.location.reload(true);
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                    })
            },
            selection(){
                if(this.users.length === undefined){
                    let table = Object.entries(this.users);
                    let users = [];
                    table.forEach( item =>{
                       users.push(item[1]);
                    });
                    this.users = users;
                }
                if(this.form.id_users.includes(0)){
                    if(!this.already){
                        this.already = true;
                        this.users.forEach(user =>{
                            this.form.id_users.push(user.id);
                        });
                    }
                    if(this.form.id_users.length === 1){
                        this.form.id_users = [];
                        this.already = false;
                    }
                }else{
                    if(this.already){
                        this.already = false;
                        this.form.id_users = [];
                    }
                    if(this.form.id_users.length === this.users.length){
                        this.form.id_users.push(0);
                        this.already = true;
                    }
                }
                this.selected = this.users.filter(function(user){
                    return this.includes(user.id);
                },this.form.id_users);
            }
        },
        props: ['users']
    }
</script>

<style scoped>

