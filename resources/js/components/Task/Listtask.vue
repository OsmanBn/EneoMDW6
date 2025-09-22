<template>
    <div style="text-color:white!important;">
        <div class="panel-body">
            <div class="row">
                <vs-row vs-justify="center">
                    <vs-col type="flex" :style="index !==2 ?'margin-right: 15%':''" vs-justify="left" vs-align="left" vs-w="2" :key="index" v-for="(item,index) in headers">
                        <vs-card class="cardx" style="text-align: center">
                            <div>
                                <h6 style="font-weight:bold">
                                    {{item.title}}
                                </h6>
                            </div>
                            <div :style="'font-size: 20px; font-style:italic; color:'+item.color+'!important; '">
                                <span v-if="item.value !== null">{{item.value}}</span>
                                <span v-else>0</span>
                            </div>
                        </vs-card>
                    </vs-col>
                </vs-row>
                <div class="app-search row" style="margin-left: 2%; ">
                    <div class="col-md-2">
                        <a href="table/list" class="btn btn-none waves-effect"
                           style="display: inline; float: left; width: 100%; margin-top: -10px; margin-bottom: -10px;">
                            <i class="fa fa-th"></i>
                            Conversion en tableau
                        </a>
                    </div>
                    <input style="float: right; width: 40%; margin-top: -10px; margin-bottom: -10px" type="text" placeholder="Recherche ..."
                           class="form-control" v-model="search" v-on:input="filter">
                </div>
                <div class="centerx"  v-if="items.list.length > 0">
                    <vs-popup
                            style="opacity: 0.95; font-size: 15px; color: white!important;"
                            background-color="rgba(0,0,0,.9)"
                            :background-color-popup="select.color"
                            :title="select.processus.name"
                            :active.sync="popupActiv"
                    >
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <form class="form-horizontal m-t-20" @submit.prevent="submit(form)" enctype="multipart/form-data">
                                        <div class="form-group" style="margin-top: -30px;">
                                            <div class="col-md-12">
                                                <p style="text-align: justify">{{select.name}}</p>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <p style="text-align: justify" v-if="select.type==='create'">{{select.comment}}</p>
                                                <p v-else>
                                                    <span v-if="select.task.code==='EC014'">
                                                        <span style="text-align: justify">
                                                            Bien vouloir facturer le client au contrat <b style="color: yellow;">{{select.task.contrat}}</b>
                                                            qui se nomme  <b style="color: yellow;">{{select.task.cust_name}}</b> et qui s'est abonné depuis le
                                                            <b style="color: yellow;">{{select.task.date_abonnement}}</b>,
                                                            ainsi ayant une ancienneté de <b style="color: yellow;">{{select.task.moment}}</b> jours.

                                                        </span>
                                                    </span>
                                                    <span v-if="select.task.code==='EC050'">
                                                        <span style="text-align: justify">
                                                            Bien vouloir poursuivre le branchement de la Work request <b style="color: yellow;">{{select.task.work_request}}</b>
                                                            du client  <b style="color: yellow;">{{select.task.cust_name}}</b> avec pour contact téléphonique  <b>{{select.task.comment}}</b>.
                                                        </span>
                                                        <span style="text-align: justify" v-if="select.task.name === 'PAID'">
                                                            <span v-if="select.task.contractant.lenght !== 0">
                                                                <br>Branchement à assigner à l'entreprise <b style="color:yellow;">{{select.task.contractant[0].name}}</b>.
                                                            </span>
                                                        </span>
                                                        <span style="text-align: justify" v-if="select.task.name === 'ASSIGNMENT TO CONTRACTOR'">
                                                            <br>Branchement est assigner à l'entreprise <b style="color:yellow;">{{select.task.compteur}}</b>.
                                                        </span>
                                                        <span style="text-align: justify" v-if="select.task.name === 'INSTALMENT AGREEMENT'">
                                                            <br>Branchement avec pour équipement <b style="color:yellow;">{{select.task.type_complaint}}</b>.
                                                        </span>
                                                    </span>
                                                    <br><br>
                                                    <span style="text-align: justify">
                                                        Action à mener: <b style="color: yellow;">{{select.task.action}}</b>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-4" v-for="(item,index) in select.task.media">
                                                <label for="download" style="color:white">({{item.name}}</label> &nbsp;
                                                <a :href="item.url" :download="item.name+item.type">
                                                    <span class="fa fa-download" style="color: white"></span>
                                                </a> );
                                            </div>
                                            <div class="col-md-4" v-for="(item,index) in select.media">
                                                <label for="download" style="color:white">({{item.name}}</label> &nbsp;
                                                <a :href="item.url" :download="item.name+item.type">
                                                    <span class="fa fa-download" style="color: white"></span>
                                                </a> );
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <div class="col-md-4" v-for="(item,index) in statuts">
                                                    <span v-if="select.type=== 'create'">
                                                        <vs-radio color="white" v-model="form.statut" :vs-name="item.value" :vs-value="item.value">{{item.text}}</vs-radio>
                                                    </span>
                                                    <span v-else>
                                                        <vs-radio v-show="item.value === 'cancel'" color="white" v-model="form.statut"
                                                                  :vs-name="item.value" :vs-value="item.value">{{item.text}}</vs-radio>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="select.type === 'create'" style="margin-top: -3%; margin-bottom: -1%">
                                            <hr style="margin-bottom: 1%">
                                            <div class="form-group" v-show="!extra && !form.transfert">
                                                <div class="col-md-7">
                                                    <vs-checkbox
                                                            v-model="extra"
                                                    >
                                                        Refuser/mettre en sourdine la tâche
                                                    </vs-checkbox>
                                                </div>
                                                <div class="col-md-5">
                                                    <vs-checkbox
                                                            v-model="form.transfert"
                                                    >
                                                        Transférer la tâche
                                                    </vs-checkbox>
                                                </div>
                                            </div>
                                            <div class="form-group" v-show="extra">
                                                <div class="col-md-4">
                                                    <vs-checkbox
                                                            v-model="form.task"
                                                    >
                                                        Toute la série
                                                    </vs-checkbox>
                                                </div>
                                                <div class="col-md-4" v-for="(item,index) in rejects">
                                                    <vs-radio color="white" v-model="form.reject" :vs-name="item.value" :vs-value="item.value">{{item.text}}</vs-radio>
                                                </div>
                                                <!--                                            <div class="col-md-8">-->
                                                <!--                                            </div>-->
                                            </div>
                                            <div class="form-group" v-show="form.transfert">
                                                <div class="col-md-4">
                                                    <label for="group" v-show="!person">Agent <span style="color: white">*</span></label>
                                                    <label for="group" v-show="person">Groupe <span style="color: white">*</span></label>
                                                    <label for="person"  style="float:right;">
                                                        <vs-checkbox
                                                                style="color: white; font-style: italic; font-size: small"
                                                                icon="person"
                                                                v-on:change="form.id_group = []"
                                                                v-model="person"
                                                        >
                                                            <span style="color: black">Groupes</span>
                                                        </vs-checkbox>
                                                    </label>
                                                </div>
                                                <div class="col-md-8" style="color: black;">
                                                    <vs-select
                                                            placeholder="Recherche ..."
                                                            class="selectExample"
                                                            label-placeholder="Groupe"
                                                            autocomplete
                                                            vs-chips
                                                            multiple
                                                            v-show="person"
                                                            v-model="form.id_group"
                                                            width="100%"
                                                    >
                                                        <vs-select-item :key="index" :value="item.id" :text="item.name+' ('+item.users.length+' membres)'" v-for="(item,index) in items.groups" />
                                                    </vs-select>
                                                    <vs-select
                                                            placeholder="Personnes ..."
                                                            class="selectExample"
                                                            label-placeholder="Personnes"
                                                            autocomplete
                                                            vs-chips
                                                            multiple
                                                            v-show="!person"
                                                            v-model="form.id_group"
                                                            width="100%"
                                                    >
                                                        <vs-select-item :key="index" :value="item.id" :text="item.name+' ('+item.users[0].town+')'" v-for="(item,index) in items.persons" />
                                                    </vs-select>
                                                </div>
                                            </div>
                                            <hr style="margin-top: -1%">
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <label for="support">Support document</label>
                                                <div class="row" v-for="(row,index) in form.media">
                                                    <div class="col-md-5">
                                                        <input :name="'name-'+index" type="text" :placeholder="'Nom du document N°'+(index+1)"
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
                                                <span v-if="select.type ==='create'" style="color: black; font-weight: bold; position:absolute; bottom: 0; right:7px"> Fait le : {{select.date}}</span>
                                                <span v-else style="color: black; font-weight: bold; position:absolute; bottom: 0; right:7px"> Fait le : {{select.created_at}}</span>
                                                <span v-if="select.type ==='create'">
                                                    <span v-if="select.task.create.id !== user.id" style="color: black; font-weight: bold; position:absolute; bottom: 0; left:7px">
                                                         Créée par : {{select.task.create.name}}
                                                    </span>
                                                </span>
                                                <span v-else>
                                                    <span v-if="select.task.create.id !== user.id" style="color: black; font-weight: bold; position:absolute; bottom: 0; left:7px">
                                                         Assignée par : {{select.task.create.name}}
                                                    </span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <textarea name="comment" class="form-control" v-model="form.comment" required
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
                                                    <i v-if="form.submitting" class="fa fa-spin fa-spinner"></i>&nbsp;&nbsp;
                                                    Terminer
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </vs-popup>
                </div>
                <div class="container" v-if="items.list.length > 0">
                    <div class="card text-center m-3">
                        <div class="card-body">
                            <div class="row" style="font-family: 'Calibri'; margin-left:6%;margin-top:20px;">
                                <div class="col-md-3 col-sm-6" v-for="item in pageOfItems" :key="item.id" style="margin-left:-17px">
                                    <div style="margin-top: 3px"></div>
                                    <div class="context" type="filled">
                                        <img :src="item.processus.fond" alt="" class="img-fluid mx-auto d-block">
                                        <!--                                        <img src="/store/Task/mydailywork.png" alt="" class="img-fluid mx-auto d-block">-->
                                        <div class="overlay"  @click="link(item)" :style="'background :'+item.color">
                                            <div class="text text-white text-center">
                                                <div>
                                                    <i style="font-size: 40px" :class="item.processus.icon.name"></i>
                                                    <read-more  style="font-size: 125%; font-weight: bold" more-str="" less-str="" :text="item.name" :max-chars="30"></read-more>
                                                    <span style="font-size: 12px;">{{item.processus.name}}</span>
                                                    <span style="color: black; font-weight: bold; position:absolute; bottom: 0; right:7px"> J {{item.reste}}</span>
                                                    <span style="color: black; font-weight: bold; position:absolute; bottom: 0; left:7px">Limit : {{item.date_line}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer pb-0 pt-3" style="margin-top: 50px">
                            <jw-pagination :items="items.list" @changePage="onChangePage" :labels="customLabels"></jw-pagination>
                        </div>
                    </div>
                </div>
                <div class="container" v-else="items.list.length > 0">
                    <div class="row">
                        <div class="col-md-12" style="font-size:300%; color:grey; text-align:center; margin-top:12%;">
                            Aucune tâche en cours</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


<script>
    import ReadMore from 'vue-read-more';
    import Form from "acacha-forms";

    Vue.use(ReadMore);
    const customLabels = {
        first: 'Début',
        last: 'Fin',
        previous: 'Préc',
        next: 'Suiv'
    };

    export default {
        name: "list-task",
        data() {
            return {
                form: new Form({'comment':null,'statut':null, 'id':null,'media':[{'name':null,'file':null,'extension':null}],
                    'reject':null,'task':false,'id_group':null, 'transfert':false}),
                statuts:[
                    {value:'yes', text: 'Résolue'},
                    {value:'no', text: 'Ne peux résoudre'},
                    {value:'cancel', text: 'Mise à jour'},
                ],
                rejects:[
                    {value:'muet', text: 'Mettre en sourdine'},
                    {value:'refus', text: 'Réfuser la tâche'},
                ],
                extra:false,
                headers:[],
                pageOfItems: [],
                customLabels,
                showModal: false,
                items : null,
                search : null,
                tmp : null,
                user : null,
                popupActiv:false,
                select : null,
                finish:false,
                person:false,
            }
        },
        beforeMount(){
            this.init();
        },
        methods: {
            submit(){
                this.form.id = this.select.id;
                this.form.post('/todolist/update')
                    .then(resp =>{
                        this.extra = false;
                        this.select = null;
                        this.form.comment = null;
                        this.form.reject = null;
                        this.form.statut = null;
                        this.form.task = null;
                        this.popupActiv = !this.popupActiv;
                        this.init();
                    })
                    .catch(err =>{
                        if (err.response.status === 500) {
                            alert('Problème au niveau du serveur');
                        }
                    })
            },
            toggleModal() {
                this.showModal = !this.showModal;
            },
            onChangePage(pageOfItems) {
                // update page of items
                this.pageOfItems = pageOfItems;
            },
            filter(){
                console.clear();
                this.items.list = this.tmp.list.filter(function (item) {
                    return item.name.toLowerCase().includes(this) || item.processus.name.toLowerCase().includes(this)
                        || item.reste.toLowerCase().includes(this)|| item.comment.toLowerCase().includes(this)
                        || item.date_line.toLowerCase().includes(this);
                },this.search.toLowerCase());
            },
            link(item){
                this.extra = false;
                this.select = item;
                this.form.comment = this.select.raison;
                this.form.statut = null;
                this.form.reject = null;
                this.popupActiv=true;
            },
            init(){
                axios.get('/todolist/gettask')
                    .then(resp =>{
                        this.items = resp.data.item;
                        this.user = this.items.user;
                        this.tmp = jQuery.extend(true, {}, resp.data.item);
                        this.tmp.list = this.items.list;
                        if(this.items.list.length !==0)this.select = this.items.list[0];
                        else this.select = null;
                        this.headers = [
                            {
                                'title':'En cours',
                                'value':this.items.head.nombre,
                                'color':'blue'
                            },
                            {
                                'title':"Aujourd'hui",
                                'value':this.items.head.oday,
                                'color':'orange'
                            },
                            {
                                'title':'Hors délai',
                                'value':this.items.head.hors,
                                'color':'red'
                            },
                        ];
                        console.clear();
                        console.log(this.items);
                    }).catch(err =>{
                    console.log(err);
                });
            },
            file(index){
                $('#file-'+index).change(e =>{
                    var fileReader = new FileReader();
                    var split = e.target.files[0].name.split('.');
                    this.form.media[index].extension = split[split.length-1];
                    fileReader.readAsDataURL(e.target.files[0]);
                    fileReader.onload = (e)=>{
                        this.form.media[index].file = e.target.result;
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
    }
</script>

<style scoped>
    .vs-popup--header{
        color: red!important;
    }
</style>