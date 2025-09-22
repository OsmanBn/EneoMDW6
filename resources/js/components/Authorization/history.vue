<template>
    <div style="text-color:white!important;">
        <div class="panel-body">
            <vs-tabs content-class="mt-3" justify>
                <vs-tab label="Habilitations">
                    <vs-card>
                        <br>
                        <div class="row" v-for="(habilitation,index) in electrician.get_all">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                            <h5><b>Habilitation :</b> {{habilitation.habilitation.name}}</h5>
                            <h5><b>Numéro d'Habilitation :</b> {{habilitation.ref}}</h5>
                            <h5><b>Date de validité :</b> [ {{format(habilitation.start_at)}} - {{format(habilitation.end_at)}}]</h5>
                            <h5><b>Date de signature :</b> {{format(habilitation.sign_at)}}</h5>
                            <h5><b>Signé par :</b> {{habilitation.sign_by}}</h5>
                            <h5><b>Signé à :</b> {{habilitation.place}}</h5>
                            <h5><b>Documents :</b>
                                <span v-for="(media, index) in habilitation.media">
                                    <label for="download">({{media.name}}</label> &nbsp;
                                    <span v-if="extensions.includes(media.type.toLowerCase())">
                                         <a :href="media.url" target="_blank">
                                             <span class="fa fa-eye"></span>
                                         </a> &nbsp;
                                    </span>
                                    <a :href="media.url" :download="media.name+media.type">
                                        <span class="fa fa-download"></span>
                                    </a>)
                                </span>
                            </h5>
                            <h5><b>Commentaire :</b> {{habilitation.comment}}</h5>
                            <h5><b>Mise à jour par :</b> {{habilitation.modify.name}}</h5>
                            <h5><b>Mise à jour le :</b> <span style="color: red;">{{habilitation.updated_at}}</span></h5>
                            <br>
                        </div>
                        <div v-show="electrician.get_all.length === 0">
                            <p></p>
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"><h5>EMPTY FIELD</h5></vs-divider>
                            <p></p>
                        </div>
                        <vs-divider v-show="electrician.get_all.length !== 0" position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                    </vs-card>
                </vs-tab>
                <vs-tab label="Décisions">
                    <vs-card>
                        <br>
                        <div class="row" v-for="(sanction,index) in electrician.sanctions">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                            <h5><b>Décision :</b> {{sanction.result.name}}</h5>
                            <h5><b>Date de prise d'effet :</b> {{format(sanction.start_at)}}</h5>
                            <h5><b>Date d'expiration :</b style="color:red;"> {{format(sanction.end_at)}}</h5>
                            <h5><b>Date de prise de signature :</b> {{format(sanction.sign_at)}}</h5>
                            <h5><b>Signé par :</b> {{sanction.sign_by}}</h5>
                            <h5><b>Action corrective :</b> {{sanction.corrective}}</h5>
                            <h5><b>Observation de discipline:</b> {{sanction.decision}}</h5>
                            <h5><b>Motif de décision :</b> {{sanction.motif}}</h5>
                            <h5><b>Commentaire :</b> {{sanction.comment}}</h5>
                            <h5><b>Documents :</b>
                                <span v-for="(media, index) in sanction.media">
                                    <label for="download">({{media.name}}</label> &nbsp;
                                    <span v-if="extensions.includes(media.type.toLowerCase())">
                                         <a :href="media.url" target="_blank">
                                             <span class="fa fa-eye"></span>
                                         </a> &nbsp;
                                    </span>
                                    <a :href="media.url" :download="media.name+media.type">
                                        <span class="fa fa-download"></span>
                                    </a>)
                                </span>
                            </h5>
                            <h5><b>Mise à jour par :</b> {{sanction.modify.name}}</h5>
                            <h5><b>Mise à jour le :</b> <span style="color: red;">{{sanction.updated_at}}</span></h5>
                            <br>
                        </div>
                        <div v-show="electrician.sanctions.length === 0">
                            <p></p>
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"><h5>EMPTY FIELD</h5></vs-divider>
                            <p></p>
                        </div>
                        <vs-divider v-show="electrician.sanctions.length !== 0" position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                    </vs-card>
                </vs-tab>
                <vs-tab label="Formations" >
                    <vs-card>
                        <br>
                        <div class="row" v-for="(session,index) in electrician.session">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                            <h5><b>Nom :</b> {{session.session.name}}</h5>
                            <h5><b>Code de formation :</b> {{session.session.code}}</h5>
                            <h5><b>Date de validité :</b> [ {{format(session.session.start_at)}} - {{format(session.session.end_at)}}]</h5>
                            <h5><b>Date :</b> {{session.session.date}}</h5>
                            <h5><b>Note :</b>{{session.mark}} / {{session.session.mark}}</h5>
                            <h5><b>Habilitation maximum :</b> {{session.session.habilitation.name}}</h5>
                            <h5><b>Durée de validité (En mois):</b> {{session.session.training.validity}}</h5>
                            <h5><b>Durée de la formation (En jours):</b> {{session.session.duration}}</h5>
                            <h5><b>Population formée :</b> {{session.session.training.type.name}}</h5>
                            <h5><b>Formateur :</b> {{session.session.trainer}}</h5>
                            <h5><b>Lieu de formation :</b> {{session.session.place}}</h5>
                            <h5><b>Centre de formation :</b> {{session.session.center.name}}</h5>
                            <h5><b>Documents :</b>
                                <span v-for="(media, index) in session.session.media">
                                    <label for="download">({{media.name}}</label> &nbsp;
                                    <span v-if="extensions.includes(media.type.toLowerCase())">
                                         <a :href="media.url" target="_blank">
                                             <span class="fa fa-eye"></span>
                                         </a> &nbsp;
                                    </span>
                                    <a :href="media.url" :download="media.name+media.type">
                                        <span class="fa fa-download"></span>
                                    </a>)
                                </span>
                            </h5>
                            <h5><b>Mise à jour par :</b> {{session.modify.name}}</h5>
                            <h5><b>Mise à jour le :</b> <span style="color: red;">{{session.updated_at}}</span></h5>
                            <br>
                        </div>
                        <div v-show="electrician.sanctions.length === 0">
                            <p></p>
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"><h5>EMPTY FIELD</h5></vs-divider>
                            <p></p>
                        </div>
                        <vs-divider v-show="electrician.sanctions.length !== 0" position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                    </vs-card>
                </vs-tab>
                <vs-tab label="Bilan de santé">
                    <vs-card>
                        <br>
                        <div class="row" v-for="(health,index) in electrician.healths">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                            <h5><b>Bilan :</b> {{health.health.name}}</h5>
                            <h5><b>Numéro de Bilan :</b> {{health.ref}}</h5>
                            <h5><b>Date de validité :</b> [ {{format(health.start_at)}} - {{format(health.end_at)}}]</h5>
                            <h5><b>Date de signature :</b> {{format(health.sign_at)}}</h5>
                            <h5><b>Signé par :</b> {{health.sign_by}}</h5>
                            <h5><b>Signé à :</b> {{health.place}}</h5>
                            <h5><b>Documents :</b>
                                <span v-for="(media, index) in health.media">
                                    <label for="download">({{media.name}}</label> &nbsp;
                                    <span v-if="extensions.includes(media.type.toLowerCase())">
                                         <a :href="media.url" target="_blank">
                                             <span class="fa fa-eye"></span>
                                         </a> &nbsp;
                                    </span>
                                    <a :href="media.url" :download="media.name+media.type">
                                        <span class="fa fa-download"></span>
                                    </a>)
                                </span>
                            </h5>
                            <h5><b>Commentaire :</b> {{health.comment}}</h5>
                            <h5><b>Mise à jour par :</b> {{health.modify.name}}</h5>
                            <h5><b>Mise à jour le :</b> <span style="color: red;">{{health.updated_at}}</span></h5>
                            <br>
                        </div>
                        <div v-show="electrician.healths.length === 0">
                            <p></p>
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"><h5>EMPTY FIELD</h5></vs-divider>
                            <p></p>
                        </div>
                        <vs-divider v-show="electrician.healths.length !== 0" position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                    </vs-card>
                </vs-tab>
                <vs-tab label="Audit">
                    <vs-card>
                        <br>
                        <div class="row" v-for="(history,index) in histories">
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                            <h5><b>Nom :</b> {{history.name}}</h5>
                            <h5><b>Fonction :</b> {{history.function.name}}</h5>
                            <h5><b>Région :</b> {{history.region.name}}</h5>
                            <h5><b>Exploitation :</b> {{history.exploitation.name}}</h5>
                            <h5><b>Entreprise :</b> {{history.contractor.name}}</h5>
                            <h5><b>Support document :</b> {{history.media.name}}</h5>
                            <h5><b>Mise à jour par :</b> {{history.modify.name}}</h5>
                            <h5><b>Mise à jour le :</b> <span style="color: red;">{{history.created_at}}</span></h5>
                            <br>
                        </div>
                        <div v-show="histories.length === 0">
                            <p></p>
                            <vs-divider position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"><h5>EMPTY FIELD</h5></vs-divider>
                            <p></p>
                        </div>
                        <vs-divider v-show="histories.length !== 0" position="center" style="margin-top: -10px; margin-bottom: -3px;" border-style="dashed" color="gray"></vs-divider>
                    </vs-card>
                </vs-tab>
            </vs-tabs>
        </div>
    </div>
</template>

<script>
    import Form from 'acacha-forms'

    export default {
        name: "login",
        data() {
            return {
                form: new Form({'id_electrician':null,'id_result':null,'start_at':null,'end_at':null,'sign_at':null,'sign_by':null,
                    'correction':null,'decision':null,'motif':null,'comment':null,'media':[{'name':null,'file':null,'extension':null}]}),
                items:null,
                tmp:null,
                user:null,
                start_at:null,
                end_at:null,
                now:null,
                extensions:['.jpg','jpeg','.png'],
                tabIndex: 0,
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
                    console.log(this.electrician);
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
                            window.location.reload(true);
                        }
                        console.log(err);
                    })

            },
            load(){
                window.location.reload(true);
            },
            linkClass(idx) {
                if (this.tabIndex === idx) {
                    return ['bg-primary', 'text-light']
                } else {
                    return ['bg-light', 'text-info']
                }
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
            format(str){
                let date = new Date(str);
                let finish;
                if(date.getDate()<10) finish = '0'+date.getDate()+'-';
                else finish = date.getDate()+'-';
                if(date.getMonth()+1<10) finish += '0'+(date.getMonth()+1)+'-';
                else finish += (date.getMonth()+1)+'-';
                finish += date.getFullYear();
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
            lower(str){
                return str.toLowerCase()
            }
        },
        props:  ['electrician','histories'],
    }
</script>

<style scoped>

</style>