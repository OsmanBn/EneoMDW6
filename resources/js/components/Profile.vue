<template>
    <div>
        <div v-if="message"  class="alert alert-success text-center alert-dismissible show" role="alert">
            {{message}}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="alert alert-success text-center" v-show="form.submitting" id="result1">
            Modification en cours.. <i class="fa fa-refresh fa-spin"></i></div>
        <form class="form-horizontal" @submit.prevent="submit(form)" @keydown="clearErrors($event.target.name)">
            <div class="form-group">
                <label for="hori-pass1" class="col-sm-4 control-label">Mot de passe actuel <span style="color:red">*</span></label>
                <div class="col-sm-7">
                <input v-model="form.oldpassword" id="hori-pass1" type="password"
                       name="oldpassword" required="" class="form-control">
                    <span class="help-block" v-if="form.errors.has('oldpassword')">
                    <strong>{{form.errors.get('oldpassword')}}</strong>
                 </span>
                </div>
            </div>
            <div class="form-group">
                <label for="hori-pass2" class="col-sm-4 control-label">Nouveau mot de passe <span style="color:red">*</span></label>
                <div class="col-sm-7">
                    <input id="hori-pass2" type="password" v-model="form.password" name="password" required="" class="form-control">
                    <span class="help-block" v-if="form.errors.has('password')">
                    <strong>{{form.errors.get('password')}}</strong>
                </span>
                </div>
            </div>
            <div class="form-group">
                <label for="hori-pass3" class="col-sm-4 control-label">
                    Confirmer nouveau mot de passe <span style="color:red">*</span>
                </label>
                <div class="col-sm-7">
                    <input type="password" v-model="form.password_confirmation" name="password_confirmation" required="" class="form-control" id="hori-pass3">
                    <span class="help-block" v-if="form.errors.has('password_confirmation')">
                    <strong>{{form.errors.get('password_confirmation')}}</strong>
                </span>
                </div>
            </div>


            <div class="form-group">
                <div class="col-sm-offset-4 col-sm-8">
                    <button :disabled="form.errors.any()" type="submit" class="btn btn-primary waves-effect waves-light">
                        Enregistrer
                        <i v-if="form.submitting" class="fa fa-refresh fa-spin"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
  import Form from 'acacha-forms'

  export default {
    name: 'profile',
    data() {
      return {
        form: new Form({ 'oldpassword': '', 'password': '', 'password_confirmation': '' }),
        message:null,
          e1: false
      }
    },
    methods: {
      submit(form) {
        form.post('/profile')
          .then(response => {
            let self =this;
              this.message="Le mot de passe à bien été modifié";
              setTimeout(function(){
                  self.form=   new Form({ 'oldpassword': '', 'password': '', 'password_confirmation': '' })
              },2000)
          })
          .catch(error => {
            console.log("error" + ':' + error)
          })
      },
      clearErrors(name) {
        this.form.errors.clear(name)
      }
    }
  }
</script>