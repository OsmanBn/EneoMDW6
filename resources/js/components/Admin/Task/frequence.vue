<template>
    <div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-12">
                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)">

                        <div class="form-group ">
                            <div class="col-xs-6">
                                <label for="km_bt">Nom <span style="color: red">*</span></label>
                                <input class="form-control" type="text" v-model="form.name"
                                       required name="name" placeholder="Nom">
                                <span class="help-block " v-if="form.errors.has('name')">
                                                <strong>{{form.errors.get('name')}}</strong>
                                            </span>
                            </div>
                            <div class="col-xs-3">
                                <label for="number_day">Jour <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.day"
                                       required name="number_day" placeholder="Jours" :min="0">
                                <span class="help-block " v-if="form.errors.has('day')">
                                                <strong>{{form.errors.get('day')}}</strong>
                                            </span>
                            </div>
                            <div class="col-xs-3">
                                <label for="number_day">Heure <span style="color: red">*</span></label>
                                <input class="form-control" type="number" v-model="form.hour" :min="0" :max="23"
                                       required name="number_day" placeholder="Heures">
                                <span class="help-block " v-if="form.errors.has('hour')">
                                                <strong>{{form.errors.get('hour')}}</strong>
                                            </span>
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
                form: new Form({ 'name':null,'number_day':null,'hour':null,'day':null}),
            }
        },
        methods: {
            submit(form) {
                if(this.form.day === 0 && this.form.hour === 0) return alert('Vous devez mettre un temps');
                let hour;
                if(this.form.hour < 10) hour = '0'+this.form.hour;
                else hour = this.form.hour;
                this.form.number_day = this.form.day+'.'+hour;
                this.form.post('savefrequence')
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
        }
    }
</script>

<style scoped>

</style>