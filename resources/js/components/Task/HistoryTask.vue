<template>
    <div style="text-color:white!important;">
        <div class="panel-body">
            <div class="row">
                <vs-row vs-justify="center">
                    <vs-col type="flex" :style="index !==3 ?'margin-right: 5%':''" vs-justify="left" vs-align="left" vs-w="2" :key="index" v-for="(item,index) in headers">
                        <vs-card class="cardx" style="text-align: center">
                            <div>
                                <h6 style="font-weight:bold">
                                    {{item.title}}
                                </h6>
                            </div>
                            <div :style="'font-size: 20px; font-style:italic; color:'+item.color+'!important; '">
                                <span v-if="item.value !== null">{{item.value}}</span>
                                <span v-else="item.value !== null">0</span>
                            </div>
                            <div >
                                <h6 :style="'font-style:italic; color:'+item.color+'!important; '">
                                    {{item.percent}}
                                </h6>
                            </div>
                        </vs-card>
                    </vs-col>
                </vs-row>
                <div class="app-search row" style="margin-left: 2%; ">
                    <div class="col-md-2">
                        <a href="table/history" class="btn btn-none waves-effect"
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
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <p style="text-align: justify">{{select.name}}</p>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <p style="text-align: justify">{{select.comment}}</p>
                                            </div>
                                        </div>
                                        <div class="form-group" v-show="!select.resolve">
                                            <div class="col-md-12">
                                                <div class="col-md-4" v-for="(item,index) in statuts">
                                                    <vs-radio color="white" v-model="form.statut" :vs-name="item.value" :vs-value="item.value">{{item.text}}</vs-radio>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group" v-show="!select.resolve">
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
                                                <span style="color: black; font-weight: bold; position:absolute; bottom: 0; right:7px"> Créée le : {{select.date}}</span>
                                                <span v-if="select.supervisor !== null" style="color: black; font-weight: bold; position:absolute; bottom: 0; left:7px">Supervisée par : {{select.supervisor.name}}</span>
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
                            Aucune tâche</div>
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
        name: "history-task",
        data() {
            return {
                form: new Form({'comment':null,'statut':null, 'id':null,'media':[{'name':null,'file':null,'extension':null}],}),
                statuts:[
                    {value:'yes', text: 'Résolue'},
                    {value:'no', text: 'Ne peux pas résoudre'},
                    {value:'cancel', text: 'Mise à jour'},
                ],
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
                        this.select = null;
                        this.form.comment = null;
                        this.form.statut = null;
                        this.popupActiv=false;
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
                        || item.reste.toLowerCase().includes(this) || item.date_line.toLowerCase().includes(this);
                },this.search.toLowerCase());
            },
            link(item){
                this.select = item;
                this.form.comment = this.select.raison;
                this.form.statut = null;
                this.popupActiv=true;
            },
            init(){
                axios.get('/todolist/gethistorytask')
                    .then(resp =>{
                        this.items = resp.data.item;
                        this.user = this.items.user;
                        this.tmp = jQuery.extend(true, {}, resp.data.item);
                        this.tmp.list = this.items.list;
                        if(this.items.list.length !==0)this.select = this.items.list[0];
                        else this.select = null;
                        this.headers = [
                            {
                                'title':'Total',
                                'value':this.items.head.nombre,
                                'percent': null,
                                'color':'blue'
                            },
                            {
                                'title':"Résolues",
                                'value':this.items.head.solve,
                                'percent':this.items.head.psolve,
                                'color':'#10C469'
                            },
                            {
                                'title':'Hors délai',
                                'value':this.items.head.hors,
                                'percent':this.items.head.phors,
                                'color':'red'
                            },
                            {
                                'title':'Impossible',
                                'value':this.items.head.cannot,
                                'percent':this.items.head.pcannot,
                                'color':'#888A8A'
                            },
                        ];
                        console.clear();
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