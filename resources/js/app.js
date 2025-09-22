/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue');

// register jw pagination component globally
import JwPagination from 'jw-vue-pagination';
import VuexplosiveModal from "vuexplosive-modal";
import 'material-icons/iconfont/material-icons.css';
import Vue from 'vue'
import Vuesax from 'vuesax'
import 'vuesax/dist/vuesax.css'
import { vsButton, vsSelect, vsPopup } from 'vuesax'
import 'vuesax/dist/vuesax.css'

Vue.use(vsButton);
Vue.use(vsSelect);
Vue.use(vsPopup);
Vue.use(Vuesax);

Vue.component('jw-pagination', JwPagination);
// Vue.component('modal', VuexplosiveModal);
/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

//Les vues pour l'application
Vue.component('login', require('./components/Login.vue'));
Vue.component('profile', require('./components/Profile.vue'));
Vue.component('update', require('./components/Incident/update.vue'));
Vue.component('user', require('./components/userCreate.vue'));
Vue.component('delete', require('./components/userDelete.vue'));
Vue.component('excel', require('./components/excel.vue'));
//Les vues pour les incidents
Vue.component('degat', require('./components/Admin/Incident/degat.vue'));
Vue.component('constructeur', require('./components/Admin/Incident/constructeur.vue'));
Vue.component('cause', require('./components/Admin/Incident/cause.vue'));
Vue.component('cable', require('./components/Admin/Incident/cable.vue'));
Vue.component('isolateur', require('./components/Admin/Incident/isolateur.vue'));
Vue.component('poteau', require('./components/Admin/Incident/poteau.vue'));
Vue.component('stateholder', require('./components/Admin/Incident/stateholder.vue'));
Vue.component('transfo', require('./components/Admin/Incident/transfo.vue'));
Vue.component('region', require('./components/Admin/Incident/region.vue'));
Vue.component('dex', require('./components/Admin/Incident/dex.vue'));
Vue.component('depart', require('./components/Admin/Incident/depart.vue'));
Vue.component('bases', require('./components/Admin/Incident/base.vue'));
//Les vues pour les besoins
Vue.component('poste', require('./components/RH/poste.vue'));
Vue.component('assigner', require('./components/RH/assign.vue'));
Vue.component('ressource', require('./components/RH/ressource.vue'));
Vue.component('ast', require('./components/Admin/RH/ast.vue'));
Vue.component('categorie', require('./components/Admin/RH/categorie.vue'));
Vue.component('grade', require('./components/Admin/RH/grade.vue'));
Vue.component('organisation', require('./components/Admin/RH/organisation.vue'));
Vue.component('selection', require('./components/selection.vue'));
Vue.component('incident', require('./components/Incident/create.vue'));
//Les vues pour les fraudes
Vue.component('freak', require('./components/Freak/create.vue'));
Vue.component('update-freak', require('./components/Freak/update.vue'));
Vue.component('compteur', require('./components/Admin/Freak/compteur.vue'));
Vue.component('fil', require('./components/Admin/Freak/fil.vue'));
Vue.component('type', require('./components/Admin/Freak/type.vue'));
Vue.component('anomalie', require('./components/Admin/Freak/anomalie.vue'));
Vue.component('action', require('./components/Admin/Freak/action.vue'));
Vue.component('activity', require('./components/Admin/Freak/activity.vue'));
Vue.component('equipe', require('./components/Admin/Freak/equipe.vue'));
//Les vues pour le programme 1-6
Vue.component('one',require('./components/Program/one.vue'));
Vue.component('update-one',require('./components/Program/updateone.vue'));
Vue.component('two',require('./components/Program/two.vue'));
Vue.component('update-two',require('./components/Program/updatetwo.vue'));
Vue.component('four',require('./components/Program/four.vue'));
Vue.component('compteur',require('./components/Program/compteur.vue'));
Vue.component('prepaid',require('./components/Program/prepaid.vue'));
Vue.component('illegaux',require('./components/Program/illegaux.vue'));
Vue.component('justificatif',require('./components/Program/justificatif.vue'));
Vue.component('edit-justificatif',require('./components/Program/editjustificatif.vue'));
Vue.component('objectif',require('./components/Program/objectif.vue'));
Vue.component('update-objectif',require('./components/Program/updateobjectif.vue'));
//Les vues pour les grands comptes
Vue.component('assign-gc',require('./components/GC/assign.vue'));
Vue.component('relaunch-gc',require('./components/GC/relaunch.vue'));
Vue.component('demande-gc',require('./components/GC/demande.vue'));
Vue.component('demande-update-gc',require('./components/GC/updateDemande.vue'));
Vue.component('type',require('./components/Admin/GC/type.vue'));
Vue.component('file-gc',require('./components/GC/file.vue'));
//Les vues pour les coupures remises
Vue.component('company',require('./components/Admin/CutOff/company.vue'));
Vue.component('team',require('./components/Admin/CutOff/team.vue'));
Vue.component('updateteam',require('./components/Admin/CutOff/updateTeam.vue'));
Vue.component('assign-cut',require('./components/CutOff/assign.vue'));
//Les vues pour les tâches
// Vue.component('task',require('./components/Task/task.vue'));
// Vue.component('edit-task',require('./components/Task/edit.vue'));
Vue.component('task',require('./components/Task/taskreview.vue'));
Vue.component('edit-task',require('./components/Task/editreview.vue'));
Vue.component('list-task',require('./components/Task/Listtask.vue'));
Vue.component('history-task',require('./components/Task/HistoryTask.vue'));
Vue.component('supervisor-task',require('./components/Task/supervisor.vue'));
Vue.component('team-task',require('./components/Task/team.vue'));
Vue.component('group-task',require('./components/Task/group.vue'));
Vue.component('secteur-task',require('./components/Task/secteur.vue'));
Vue.component('alert-task',require('./components/Task/alert.vue'));
Vue.component('current-task',require('./components/Task/current.vue'));
Vue.component('resolve-task',require('./components/Task/resolve.vue'));
Vue.component('domaine', require('./components/Admin/Task/domaine.vue'));
Vue.component('frequence', require('./components/Admin/Task/frequence.vue'));
Vue.component('icon', require('./components/Admin/Task/icon.vue'));
Vue.component('contractant', require('./components/Admin/Task/contractant.vue'));
//Les vues des assignations des tâches sur les activités
Vue.component('assign-billing-task',require('./components/Task/assign/billing.vue'));
Vue.component('assign-new-task',require('./components/Task/assign/new.vue'));
//Les vues des approvisionnement
Vue.component('supply',require('./components/Supply/create.vue'));
Vue.component('modify-supply',require('./components/Supply/modify.vue'));
Vue.component('complete-supply',require('./components/Supply/complete.vue'));
Vue.component('assign-supply',require('./components/Supply/assign.vue'));
Vue.component('relaunch-supply',require('./components/Supply/relaunch.vue'));
Vue.component('direction', require('./components/Admin/Supply/direction.vue'));
Vue.component('buyer', require('./components/Admin/Supply/buyer.vue'));
Vue.component('statut', require('./components/Admin/Supply/statut.vue'));
//Les vues de la customer
Vue.component('info',require('./components/Customer/info.vue'));
//Les vues du dispatching
Vue.component('function-dispatch',require('./components/Admin/Dispatching/function.vue'));
Vue.component('team-dispatch',require('./components/Admin/Dispatching/team.vue'));
Vue.component('cashier-dispatch',require('./components/Admin/Dispatching/cashier.vue'));
Vue.component('relaunch-dispatch',require('./components/Admin/Dispatching/relaunch.vue'));
Vue.component('create-cashier-dispatch',require('./components/Dispatching/createCashier.vue'));
Vue.component('create-team-dispatch',require('./components/Dispatching/createTeam.vue'));
//Les vues du prepaid
Vue.component('prepaid-history',require('./components/Prepaid/history.vue'));
//Les vues du Feeder
Vue.component('create-feeder',require('./components/Feeder/create.vue'));
Vue.component('update-feeder',require('./components/Feeder/update.vue'));
//Les vues de Authorization
Vue.component('contractor-auth',require('./components/Admin/Authorization/contractor.vue'));
Vue.component('function-auth',require('./components/Admin/Authorization/function.vue'));
Vue.component('type-auth',require('./components/Admin/Authorization/type.vue'));
Vue.component('exploitation-auth',require('./components/Admin/Authorization/exploitation.vue'));
Vue.component('purpose-auth',require('./components/Admin/Authorization/purpose.vue'));
Vue.component('hab-auth',require('./components/Admin/Authorization/habilitation.vue'));
Vue.component('top-auth',require('./components/Admin/Authorization/top.vue'));
Vue.component('organe-auth',require('./components/Admin/Authorization/organe.vue'));
Vue.component('training-auth',require('./components/Authorization/training.vue'));
Vue.component('edit-training-auth',require('./components/Authorization/editTraining.vue'));
Vue.component('create-auth',require('./components/Authorization/create.vue'));
Vue.component('edit-auth',require('./components/Authorization/edit.vue'));
Vue.component('session-auth',require('./components/Authorization/session.vue'));
Vue.component('edit-session-auth',require('./components/Authorization/editSession.vue'));
Vue.component('associate-auth',require('./components/Authorization/associate.vue'));
Vue.component('habilitation-auth',require('./components/Authorization/habilitation.vue'));
Vue.component('health-auth',require('./components/Authorization/health.vue'));
Vue.component('sanction-auth',require('./components/Authorization/sanction.vue'));
Vue.component('history-auth',require('./components/Authorization/history.vue'));







new Vue({
  el: '#app'
});

new Vue({
    el : '#select'
});

new Vue({
    el : '#update'
});

new Vue({
    el : '#second'
});
