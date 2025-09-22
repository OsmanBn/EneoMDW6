<script>
    function remove(link,name){
        if(confirm('Voulez-vous supprimer '+name+' ?')){
            window.location.href=link;
        }
    }
</script>

<style>
.modal-content{
    background-color:#222;
    color:#ddd;
}

.modal-dialog {
    width: 400px;
    overflow: auto;
    background-color:#333;
}
/* custom animation */
.modal.fade {
    left: -50%;
    -webkit-transition: opacity 0.3s linear, left 0.3s ease-out;
    -moz-transition: opacity 0.3s linear, left 0.3s ease-out;
    -o-transition: opacity 0.3s linear, left 0.3s ease-out;
    transition: opacity 0.3s linear, left 0.3s ease-out;
}

.modal.fade.in {
    left: 100px;
}


.tooltip-text {
    visibility: hidden;
    position: absolute;
    z-index: 1;
    width: 100px;
    opacity: 85%;
    color: white;
    font-size: 12px;
    background-color: grey;
    border-radius: 5px;
    padding: 5px 10px 5px 10px;
}

.hover-text:hover .tooltip-text {
    visibility: visible;
}

#bottom {
    top: 25px;
    left: -50%;

}

.hover-text {
    position: relative;
    display: inline-block;
    margin: 1px;
    text-align: center;
}

</style>
