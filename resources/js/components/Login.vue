<template>
    <div>
        <div color="transparent">
            <div class="text-center">
                <h4 class="text-uppercase font-bold m-b-0">Connexion</h4>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">
                        <form class="form-horizontal m-t-20" @submit.prevent="submit(form)"
                                      @keydown="clearErrors($event.target.name)">
                                    <div class="alert alert-success text-center" v-show="form.succeeded" id="result1">
                                        Connexion.. <i class="fa fa-refresh fa-spin"></i></div>
                                    <div class="form-group">
                                        <div class="col-xs-12">
                                            <input class="form-control" maxlength="20" name="matricule"
                                                   v-model="form.matricule" type="text"
                                                   required="" placeholder="Matricule">
                                            <input type="hidden" name="role" value="etudiant">
                                            <span class="help-block" v-if="form.errors.has('matricule')">
                                            <strong>{{form.errors.get('matricule')}}</strong>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-xs-12">

<!--                                            <vs-input icon-no-border  type="password" class="form.control" icon="search" required-->
<!--                                                      icon-after="true"  placeholder="Mot de passe" v-model="form.password"-->
<!--                                            width="100%"/>-->
                                            <input class="form-control" name="password" v-model="form.password"
                                                   type="password" required
                                                   placeholder="Mot de passe">
<!--                                            <vs-button radius color="success" type="flat" icon="photo_camera"></vs-button>-->
                                        </div>
                                        <span class="help-block " v-if="form.errors.has('password')">
                                            <strong>{{form.errors.get('password')}}</strong>
                                        </span>
                                    </div>
                                    <div class="form-group text-center m-t-40">
                                        <div class="col-xs-12">
                                            <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light"
                                                    type="submit" :disabled="form.errors.any()">
                                                <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                                                Se connecter
                                            </button>
                                        </div>
                                    </div>
                                </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 text-center">
<!--                <p class="text-muted"><span style="color: #000">Mot de passe oublié?</span>-->
                <p class="text-muted"><span class="text-primary m-l-5" style="color: #337ab7!important ">
                    Saisir votre matricule agent et mot de passe Outlook</span>
<!--                    <a href="/password/request" class="text-primary m-l-5" style="color: #10c469 !important;"><b>Retrouvez votre mot de passe</b></a>-->
                </p>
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
        form: new Form({ 'matricule': '', 'password': ''})
      }
    },
    methods: {
      submit(form) {
          this.form.post('/login')
            .then(response => {
                  setTimeout(function () {
                window.location.reload(true)
              }, 2500);
            })
          .catch(error => {
            console.log("error" + ':' + error)
          })

      },
      clearErrors(name) {
        if (name === 'password') {
            this.form.errors.clear('password')

        }
        this.form.errors.clear('matricule')
      }
    }
  }
</script>

<style scoped>

</style>