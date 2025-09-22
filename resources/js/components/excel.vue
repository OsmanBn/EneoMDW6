<template>
    <div class="col-sm-1">
        <div class="m-b-30" style="float: right;">
            <button class="btn btn-success waves-effect waves-light"
                 style="color:orange;" @click="submit">
                Export Excel
                <i class="fa fa-spin fa-spinner" v-if="download"></i>
                <i class="fa fa-download" v-else="download"></i>
            </button>
        </div>
    </div>
</template>

<script>

    export default {
        name: "login",
        data() {
            return {
                download:false,
                time:null,
            }
        },
        methods: {
            submit(){
                this.download = true;
                if(this.time === null) this.time = new Date().getTime();
                axios({
                    url: this.link,
                    method: 'GET',
                    data:{'type':this.params},
                    responseType: 'blob'
                }).then(resp =>{
                    const url = window.URL.createObjectURL(new Blob([resp.data]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.setAttribute('download',this.name+'.xlsx');
                    document.body.appendChild(link);
                    link.click();
                    this.download = false;
                    let distance = new Date().getTime()-this.time;
                    let days = Math.floor(distance/(1000*60*60*24));
                    let hours = Math.floor((distance % (1000*60*60*24))/(1000*60*60));
                    let minutes = Math.floor((distance % (1000*60*60*24))/(1000*60));
                    let seconds = Math.floor((distance % (1000*60*60*24))/(1000));
                    console.log('Temps mis :'+days+" d "+hours+" h "+minutes+" m "+seconds+" s.");
                    this.time = null;
                }).catch(err =>{
                    console.clear();
                    if(err.response.status == 500){
                        return this.submit();
                    }else{
                        this.download = false;
                        alert("Désolé, téléchargement impossible");
                    }
                })
            },
        },
        props:['link','name','params'],
    }
</script>

<style scoped>

</style>