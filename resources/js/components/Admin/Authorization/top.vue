<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">

                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom">
                                <span class="help-block " v-if="form.errors.has('name')">
                                                <strong>{{form.errors.get('name')}}</strong>
                                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-11">
                                <input class="form-control" type="text" v-model="form.email"
                                       v-on:keyup="check" required name="email" placeholder="Email">
                                <span class="help-block " v-if="form.errors.has('email')">
                                          <strong>{{form.errors.get('email')}}</strong>
                                    </span>
                            </div>
                            <div class="col-xs-1" v-if="match === null"></div>
                            <div class="col-xs-1" style="margin-top: 20px" v-else-if="match"><i style="color:green;" class="fa fa-check"></i></div>
                            <div class="col-xs-1" style="margin-top: 20px" v-else><i style="color:red;" class="fa fa-times-circle"></i></div>
                        </div>
                        <div class="form-group text-center m-t-40">
                            <button class="btn btn-custom btn-bordred" style="display: inline"
                                    id="confirmStudentMemberButton" type="submit" :disabled="form.errors.any() || this.match===false">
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
                form: new Form({'name':null,'email':null}),
                match:false,
            }
        },
        methods: {
            submit(form) {
                this.form.post('savetop')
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
            validateEmail(email){
                var emailReg = new RegExp(/^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))/i);
                return emailReg.test(email);
            },
            check(item, index){
                if(this.form.email===null || this.form.email==='') this.match = null;
                else this.match = this.validateEmail(this.form.email);
            },
        }
    }
</script>

<style scoped>

</style>