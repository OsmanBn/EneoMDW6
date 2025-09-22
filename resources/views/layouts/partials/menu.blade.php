<div class="left side-menu" style="background-color: #F5F3F3">
    <div style="overflow:auto; height: 100%; width: 100%; border-radius: 10px;">
    <?php $user = Auth::user();?>
    <!-- User -->
            <div class="user-box" style="margin-top: -30px;">
                <h5><a href="/">{{$user->name}}</a></h5>
                <ul class="list-inline">
                    <li>
                        <a href="/profile">
                            <i class="zmdi zmdi-settings"></i>
                        </a>
                    </li>

                    <li>
                        <a href="/logout" class="text-custom">
                            <i class="zmdi zmdi-power"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- End User -->
        <!--- Sidemenu -->
        <div id="sidebar-menu" style="margin-top: -30px;">
            <ul>
                <li class="text-muted menu-title">Menu</li>
                @can('task')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Tâches</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            @can('create-task')
                            <li>
                                <a href="{{route('create-task')}}" class="waves-effect">
                                    <span style="color: blue">Créer une tâche</span></a>
                            </li>
                            @endcan
                            @can('list-task')
                            <li>
                                <a href="{{route('list-task')}}" class="waves-effect">
                                    <span>Liste des tâches</span></a>
                            </li>
                            @endcan
                            <li>
                                <a href="{{route('skeleton-task')}}" class="waves-effect">
                                    <span>Template des tâches</span></a>
                            </li>
                            @role('billing-task')
                                <li class="has_sub">
                                    <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star" style="color:red;"></i> <span>APB</span>
                                        <span class="menu-arrow"></span></a>
                                    <ul class="list-unstyled">
                                        <li>
                                            <a href="{{route('list-billing-task')}}" class="waves-effect">
                                                <span>Non assignées</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('current-billing-task')}}" class="waves-effect">
                                                <span>Assignées</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('resolve-billing-task')}}" class="waves-effect">
                                                <span>Résolues</span></a>
                                        </li>
                                    </ul>
                                </li>
                            @endrole
                            @role('new-task')
                                <li class="has_sub">
                                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star" style="color:red;"></i> <span>Branchements</span>
                                            <span class="menu-arrow"></span></a>
                                        <ul class="list-unstyled">
                                            <li>
                                                <a href="{{route('list-new-task')}}" class="waves-effect">
                                                    <span>Non assignées</span></a>
                                            </li>
                                            <li>
                                                <a href="{{route('current-new-task')}}" class="waves-effect">
                                                    <span>Assignées</span></a>
                                            </li>
                                            <li>
                                                <a href="{{route('resolve-new-task')}}" class="waves-effect">
                                                    <span>Résolues</span></a>
                                            </li>
                                            <li>
                                                <a href="{{route('incoherence-new-task')}}" class="waves-effect">
                                                    <span>Incoherence</span></a>
                                            </li>
                                            @hasanyrole('region-task|dex-task|agence-task')
                                            <li>
                                                <a href="{{route('contractant-task')}}" class="waves-effect">
                                                    <i class="zmdi zmdi-accounts"></i><span>Contractants</span>
                                                </a>
                                            </li>
                                            @endhasanyrole
                                        </ul>
                                    </li>
                            @endrole
                            @can('spread-task')
                            <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Paramètres</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                    <li>
                                        <a href="{{route('group-task')}}" class="waves-effect">
                                            <span>Groupe</span></a>
                                    </li>
                                    <li>
                                                <a href="{{route('frequence-task')}}" class="waves-effect">
                                                    <span>Fréquence</span></a>
                                            </li>
                                    <li>
                                                <a href="{{route('alert-task')}}" class="waves-effect">
                                                    <span>Alerte</span></a>
                                            </li>
                                </ul>
                            </li>
                            @endcan
                            @role('admin-task')
                            <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Administration</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                    @can('create-team-task')
                                        <li>
                                            <a href="{{route('secteur-task')}}" class="waves-effect">
                                                <span>Secteur</span></a>
                                        </li>
                                    @endcan
                                    @can('all-task')
                                    <li>
                                        <a href="{{route('domaine-task')}}" class="waves-effect">
                                            <span>Module</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('icon-task')}}" class="waves-effect">
                                            <span>Icon</span></a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endrole
                            @can('history-task')
                                <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Historique</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                    <li>
                                        <a href="{{route('history-list-task')}}" class="waves-effect">
                                            <span>Mes tâches</span></a>
                                    </li>
                                    @can('personal-task')
                                    <li>
                                        <a href="{{route('supervisor-task')}}" class="waves-effect">
                                            <span>Tâches supervisées</span></a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
{{--                @can('prepaid')--}}
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span> Prepaid</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{route('token-prepaid')}}" class="waves-effect">
                                    <span>Token</span></a>
                            </li>
                        </ul>
                    </li>
{{--                @endcan--}}
                @can('incident')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>DMIR</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            @can('update-incident')
                                <li>
                                    <a href="{{route('create')}}" class="waves-effect">
                                        <span style="color: blue">Ajouter un incident</span>
                                    </a>
                                </li>
                            @endcan
                            <li>
                                <a href="{{route('list')}}" class="waves-effect">
                                    <span>Incidents en cours</span></a>
                            </li>
                            <li>
                                <a href="{{route('resolu')}}" class="waves-effect">
                                    <span> Incidents resolus</span>
                                </a>
                            </li>
                            @can('update-incident')
                            <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Paramètres</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                    <li>
                                        <a href="{{route('depart')}}" class="waves-effect">
                                            <span>Départ</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('base')}}" class="waves-effect">
                                            <span>Base</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('degat')}}" class="waves-effect">
                                            <span>Dégât</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('constructeur')}}" class="waves-effect">
                                            <span>Constructeur</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('stateholder')}}" class="waves-effect">
                                            <span>Stakeholder</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('cause')}}" class="waves-effect">
                                            <span>Cause</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('poteau')}}" class="waves-effect">
                                            <span>Poteau</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('transfo')}}" class="waves-effect">
                                            <span>Transformateur</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('isolateur')}}" class="waves-effect">
                                            <span>Isolateur</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('cable')}}" class="waves-effect">
                                            <span>Câble et accessoires</span></a>
                                    </li>
                                </ul>
                            </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                @can('rh')
                    {{--<li class="has_sub">--}}
                        {{--<a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Ressources humaines</span>--}}
                            {{--<span class="menu-arrow"></span></a>--}}
                        {{--<ul class="list-unstyled">--}}
                            {{--<li>--}}
                                {{--<a href="{{route('poste')}}" class="waves-effect">--}}
                                    {{--<span>Organisation</span>--}}
                                {{--</a>--}}
                            {{--</li>--}}
                            {{--<li>--}}
                                {{--<a href="{{route('list-besoin')}}" class="waves-effect">--}}
                                    {{--<span>Besoins en cours</span></a>--}}
                            {{--</li>--}}
                            {{--<li>--}}
                                {{--<a href="{{route('resolve-besoin')}}" class="waves-effect">--}}
                                    {{--<span>Besoins resolus</span>--}}
                                {{--</a>--}}
                            {{--</li>--}}
                            {{--<li>--}}
                                {{--<a href="{{route('rejecter-besoin')}}" class="waves-effect">--}}
                                    {{--<span>Besoins rejetés</span>--}}
                                {{--</a>--}}
                            {{--</li>--}}
                            {{--@can('create-ressource')--}}
                                {{--<li>--}}
                                    {{--<a href="{{route('list-ressource')}}" class="waves-effect">--}}
                                        {{--<span>Ressources</span>--}}
                                    {{--</a>--}}
                                {{--</li>--}}
                            {{--@endcan--}}
                            {{--@can('create-poste')--}}
                                {{--<li>--}}
                                    {{--<a href="{{route('create-poste')}}" class="waves-effect">--}}
                                        {{--<span>Créer poste</span>--}}
                                    {{--</a>--}}
                                {{--</li>--}}
                            {{--@endcan--}}
                        {{--</ul>--}}
                    {{--</li>--}}
                @endcan
                @can('freak')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Contrôle PNT</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            @can('create-freak')
                                <li>
                                    <a href="{{route('create-freak')}}" class="waves-effect">
                                        <span>Ajouter un contrôle PNT</span>
                                    </a>
                                </li>
                            @endcan
                            <li>
                                <a href="{{route('list-freak')}}" class="waves-effect">
                                    <span>Tous les contrôles PNT</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('billing-freak')}}" class="waves-effect">
                                    <span>Contrôles PNT non facturés</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('normal-freak')}}" class="waves-effect">
                                    <span>PL à normaliser</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('fifty-normal-freak')}}" class="waves-effect">
                                    <span>50% Non normalisés</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('ok-freak')}}" class="waves-effect">
                                    <span style="color: green">PL normalisés</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('unpay-freak')}}" class="waves-effect">
                                    <span>Contrôles PNT non payés</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('pay-freak')}}" class="waves-effect">
                                    <span>Contrôles PNT payés</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('file-freak')}}" class="waves-effect">
                                    <span>Contrôles avec PJ</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('incomplet-freak')}}" class="waves-effect">
                                    <span>Contrôles incomplets</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('recent-freak')}}" class="waves-effect">
                                    <span>Contrôles les plus reçents</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('focus-freak')}}" class="waves-effect">
                                    <span>Foyers PNT</span>
                                </a>
                            </li>
                            @role('admin-freak')
                                <li>
                                    <a href="{{route('equipe')}}" class="waves-effect">
                                        <i class="zmdi zmdi-accounts"></i><span>Equipes</span>
                                    </a>
                                </li>
                            @endrole
                        </ul>
                    </li>
                @endcan
                @can('program')
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Normalize </span>
                        <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled">
{{--                        <li>--}}
{{--                            <a href="{{route('list-one')}}" class="waves-effect">--}}
{{--                                <span>Programme 1</span></a>--}}
{{--                        </li>--}}
{{--                        <li>--}}
{{--                            <a href="{{route('list-two')}}" class="waves-effect">--}}
{{--                                <span>Programme 2</span>--}}
{{--                            </a>--}}
{{--                        </li>--}}
                        <li>
                            <a href="{{route('list-four')}}" class="waves-effect">
                                <span>Normalisation</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('list-prepaid')}}" class="waves-effect">
                                <span>Prépayés</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('list-illegaux')}}" class="waves-effect">
                                <span>Programme Illegaux</span>
                            </a>
                        </li>
{{--                        <li>--}}
{{--                            <a href="{{route('list-justif-program')}}" class="waves-effect" style="color: red;">--}}
{{--                                <span>Justificatifs</span>--}}
{{--                            </a>--}}
{{--                        </li>--}}
{{--                        <li>--}}
{{--                            <a href="{{route('list-compteur')}}" class="waves-effect">--}}
{{--                                <span>Compteurs</span>--}}
{{--                            </a>--}}
{{--                        </li>--}}
{{--                        <li>--}}
{{--                            <a href="{{route('objectif')}}" class="waves-effect">--}}
{{--                                <span>Objectifs</span>--}}
{{--                            </a>--}}
{{--                        </li>--}}
                    </ul>
                </li>
                @endcan
                @can('gc')
                <?php $nb = \Modules\GC\Entities\GC::Where('id_assign',Auth::id())->Where('resolve','<>','RESOLU')->count();?>
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i>
                        <span>Grands comptes</span>
                        @if($nb != 0)
                        <span class="badge" style="color: white; background-color: #FC8066!important;font-weight: bold;">{{$nb}}</span>
                        @endif
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="list-unstyled">
                        @role('kam-gc')
                            <li>
                                <a href="{{route('request-gc')}}" class="waves-effect">
                                    <span>Requêtes</span>
                                </a>
                            </li>
                        @endrole
                        @can('assign-gc')
                            <li>
                                <a href="{{route('list-gc')}}" class="waves-effect">
                                    <span>Non assignées
                                    </span>
                                </a>
                            </li>
                        @endcan
                        @can('team-gc')
                            @hasanyrole('manager-gc|admin-gc')
                                <li class="has_sub">
                                    <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i>
                                        <span>Assignées
                                            @if($nb != 0)
                                                <i class="fa fa-circle" style="color: #FB473F; font-size: 10px;"></i>
                                            @endif
                                        </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul class="list-unstyled">
                                        <li>
                                            <a href="{{route('my-gc')}}" class="waves-effect">
                                                <span>Mes réclamations</span>
                                                @if($nb != 0)
                                                    <span class="badge" style="color: white; background-color: #FC8066!important;font-weight: bold;">{{$nb}}</span>
                                                @endif
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('assign-gc')}}" class="waves-effect">
                                                <span>My Team claim</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="has_sub">
                                    <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Résolues</span>
                                        <span class="menu-arrow"></span></a>
                                    <ul class="list-unstyled">
                                        <li>
                                            <a href="{{route('my-resolve-gc')}}" class="waves-effect">
                                                <span>Mes réclamations</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('assign-resolve-gc')}}" class="waves-effect">
                                                <span>My Team claim</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li>
                                    <a href="{{route('assign-gc')}}" class="waves-effect">
                                        <span>Réclamations en cours</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('assign-resolve-gc')}}" class="waves-effect">
                                        <span>Réclamations résolues</span>
                                    </a>
                                </li>
                            @endhasanyrole
                        @else
                                <li>
                                    <a href="{{route('my-gc')}}" class="waves-effect">
                                        <span>Réclamations en cours</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{route('my-resolve-gc')}}" class="waves-effect">
                                        <span>Réclamations résolues</span>
                                    </a>
                                </li>
                        @endcan
                    @role('kam-gc')
                        <li>
                            <a href="{{route('type')}}" class="waves-effect">
                                 <i class="zmdi zmdi-accounts"></i><span>Types</span>
                            </a>
                        </li>
                    @endrole
                    </ul>
                </li>
                @endcan
                @can('cuts')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Coupure/Rémise</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{route('list-cut')}}" class="waves-effect">
                                    <span>Non assignées</span></a>
                            </li>
                            <li>
                                <a href="{{route('processlist-cut')}}" class="waves-effect">
                                    <span>En cours</span></a>
                            </li>
                            <li>
                                <a href="{{route('cutlist-cut')}}" class="waves-effect">
                                    <span>Les coupures</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('discountlist-cut')}}" class="waves-effect">
                                    <span>Les rémises</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('resolve-cut')}}" class="waves-effect">
                                    <span>Résolues</span></a>
                            </li>
                            @hasanyrole('nation-cut|region-cut|admin')
                            <li>
                                <a href="{{route('company-cut')}}" class="waves-effect">
                                    <i class="zmdi zmdi-star"></i><span>Entreprises</span></a>
                            </li>
                            @endhasanyrole
                            <li>
                                <a href="{{route('team-cut')}}" class="waves-effect">
                                    <i class="zmdi zmdi-accounts"></i> <span>Equipes</span></a>
                            </li>
                        </ul>
                    </li>
                @endcan
                @can('supply')
                    <?php $nb = \Modules\Supply\Entities\Supply::Where('created_by',Auth::id())->Where('resolve',false)->Where('reply',true)->count();?>
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Approvisionnement</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            @can('create-supply')
                                <li>
                                    <a href="{{route('create-supply')}}" class="waves-effect">
                                        <span style="color: blue">Ajouter un appel d'offre </span>
                                    </a>
                                </li>
                            @endcan
                            @hasanyrole('leader-supply|controller-supply')
                                <li>
                                    <a href="{{route('leader-supply')}}" class="waves-effect">
                                        <span style="color: blue">Mes appels d'offre</span>
                                    </a>
                                </li>
                            @endhasanyrole
                            <li>
                                <a href="{{route('list-supply')}}" class="waves-effect">
                                    <span>Tous les appels d'offre</span>
                                </a>
                            </li>
                            @can('reply-supply')
                            <li>
                                <a href="{{route('incomplete-supply')}}" class="waves-effect">
                                    <span>Appels d'offre incomplets
                                        @if($nb != 0)
                                            <span class="badge" style="color: white; background-color: #FC8066!important;font-weight: bold;">{{$nb}}</span>
                                        @endif
                                    </span>
                                </a>
                            </li>
                            @endcan
                            @can('complete-supply')
                            <li>
                                <a href="{{route('reject-supply')}}" class="waves-effect">
                                    <span>Appels d'offre rejetés</span>
                                </a>
                            </li>
                            @endcan
                            <li>
                                <a href="{{route('resolve-supply')}}" class="waves-effect">
                                    <span>Appels d'offre résolus</span>
                                </a>
                            </li>
                            @hasanyrole('initiator-supply|buyer-supply|leader-supply|dispach-supply|controller-supply|admin')
                                <li class="has_sub">
                                    <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Paramètres</span>
                                        <span class="menu-arrow"></span></a>
                                    <ul class="list-unstyled">
                                        @hasanyrole('initiator-supply|controller-supply')
                                        <li>
                                            <a href="{{route('direction-supply')}}" class="waves-effect">
                                                <span>Direction</span>
                                            </a>
                                        </li>
                                        @endhasanyrole
                                        @hasanyrole('leader-supply|dispach-supply|controller-supply')
                                        <li>
                                            <a href="{{route('buyer-supply')}}" class="waves-effect">
                                                <span>Acheteur</span>
                                            </a>
                                        </li>
                                        @endhasanyrole
                                        @can('close-supply')
                                        <li>
                                            <a href="{{route('statut-supply')}}" class="waves-effect">
                                                <span>Statut</span>
                                            </a>
                                        </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endhasanyrole
                        </ul>
                    </li>
                @endcan
                @can('monitoring')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Monitoring</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{route('billing-monitoring')}}" class="waves-effect">
                                    <span>Active Pending Billing</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('inactive-monitoring')}}" class="waves-effect">
                                    <span>Inactivation in Process</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('without-monitoring')}}" class="waves-effect">
                                    <span>Without Meter</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('connection-monitoring')}}" class="waves-effect">
                                    <span>Pending Connection</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('subscription-monitoring')}}" class="waves-effect">
                                    <span>Pending Subscription</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('difference-monitoring')}}" class="waves-effect">
                                    <span>Difference Meter</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('sc-monitoring')}}" class="waves-effect">
                                    <span>SC1 & SC2</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('defective-monitoring')}}" class="waves-effect">
                                    <span>Defectives Meters</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('fraud-monitoring')}}" class="waves-effect">
                                    <span>Direct Fraud</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('claim-monitoring')}}" class="waves-effect">
                                    <span>Reclamations CMS</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('new-monitoring')}}" class="waves-effect">
                                    <span>Branchements</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('zero-monitoring')}}" class="waves-effect">
                                    <span>Zéros Facturés 12 mois</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('non-monitoring')}}" class="waves-effect">
                                    <span>Non Facturés 12 mois</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('estimate-monitoring')}}" class="waves-effect">
                                    <span>Estimés 12 mois</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan
                @can('customer')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Customers</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{route('info-customer')}}" class="waves-effect">
                                    <span>Customers Info.</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('list-customer')}}" class="waves-effect">
                                    <span>Customers List</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan
                @can('dispatch')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Dispatching</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{route('cashier-dispatch')}}" class="waves-effect">
                                    <span>Assignation Caissière</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('team-dispatch')}}" class="waves-effect">
                                    <span>Assign Team</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: red" href="{{route('caisse-dispatch')}}" class="waves-effect">
                                    <span>Caisses CMS</span>
                                </a>
                            </li>
                            @hasanyrole('admin-dispatch|chief-dispatch|schedule-dispatch')
                            <li>
                                <a style="color: red" href="{{route('strong-dispatch')}}" class="waves-effect">
                                    <span>Strong-Box</span>
                                </a>
                            </li>
                            <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Paramètres</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                    @can('team-dispatch')
                                        <li>
                                            <a href="{{route('admin-staffagency-dispatch')}}" class="waves-effect">
                                                <span>Cassières</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-team-dispatch')}}" class="waves-effect">
                                                <span>Equipes</span>
                                            </a>
                                        </li>
                                    @endcan
                                    @can('planing-dispatch')
                                        <li>
                                            <a href="{{route('admin-function-dispatch')}}" class="waves-effect">
                                                <span>Fonction</span>
                                            </a>
                                        </li>
                                    @endcan
                                    @can('relaunch-dispatch')
                                        <li>
                                            <a href="{{route('admin-relaunch-dispatch')}}" class="waves-effect">
                                                <span>E-mail</span>
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                            @endhasanyrole
                        </ul>
                            <ul class="list-unstyled">
                            </ul>
                    </li>
                @endcan
                @can('feeder')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Feeder Leaders</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            @can('create-feeder')
                            <li>
                                <a href="{{route('create-feeder')}}" class="waves-effect">
                                    <span>Ajouter une Formation</span>
                                </a>
                            </li>
                            @endcan
                            <li>
                                <a href="{{route('list-feeder')}}" class="waves-effect">
                                    <span>Formation Liste</span>
                                </a>
                            </li>

                            @can('my-feeder')
                            <li>
                                <a href="{{route('my-feeder')}}" class="waves-effect">
                                    <span>Mes Formations</span>
                                </a>
                            </li>
                            @endcan
                            @can('admin-feeder')
                            <li>
                                <a href="{{route('admin-list-feeder')}}" class="waves-effect">
                                    <span>Feeder Liste</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                @can('authorization')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Habilitation</span>
                            <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            @can('create-authorization')
                                <li>
                                    <a href="{{route('add-electrician-auth')}}" class="waves-effect">
                                        <span>Ajouter un Electricien</span>
                                    </a>
                                </li>
                            @endcan
                            @role('admin-authorization|write-authorization')
                                @can('associate-authorization')
                                    <li>
                                        <a href="{{route('associate-auth')}}" class="waves-effect">
                                            <i class="fa fa-link"></i>
                                            <span>Associer les Electriciens</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{route('list-session-auth')}}" class="waves-effect">
                                            <i class="fa fa-graduation-cap"></i>
                                            <span>Thèmes</span>
                                        </a>
                                    </li>
                                @endcan
                            @endrole
                            <li>
                                <a href="{{route('list-electrician-auth',['type'=>'all'])}}" class="waves-effect">
                                    <span>Tous les Electriciens</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('list-electrician-auth',['type'=>'yes'])}}" class="waves-effect">
                                    <span>Electriciens Habilités</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('list-electrician-auth',['type'=>'no'])}}" class="waves-effect">
                                    <span>Electriciens Non Habilités</span>
                                </a>
                            </li>
                            @hasanyrole('admin-authorization|config-authorization')
                            <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Administration</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                        @can('add-authorization')
                                        <li>
                                            <a href="{{route('training-auth')}}" class="waves-effect">
                                                <span>Formations</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-contractor-auth')}}" class="waves-effect">
                                                <span>Entreprises</span>
                                            </a>
                                        </li>
                                    @endcan
                                        <li>
                                            <a href="{{route('admin-hab-auth')}}" class="waves-effect">
                                                <span>Habilitation</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-function-auth')}}" class="waves-effect">
                                                <span>Fonction</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-exploitation-auth')}}" class="waves-effect">
                                                <span>Exploitation</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-type-auth')}}" class="waves-effect">
                                                <span>Type Formation</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-purpose-auth')}}" class="waves-effect">
                                                <span>Objectif Formation</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-center-auth')}}" class="waves-effect">
                                                <span>Centre Formation</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{route('admin-top-auth')}}" class="waves-effect">
                                                <span>TOP 200</span>
                                            </a>
                                        </li>
                                </ul>
                            </li>
                            @endhasanyrole
                        </ul>
                    </li>
                @endcan
                @role('admin')
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Paramètres</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="list-unstyled">
                            @can('create-user')
                                <li>
                                    <a href="/users" class="waves-effect"><i class="zmdi zmdi-accounts"></i> <span>Utilisateurs </span>
                                    </a>
                                </li>
                            @endcan
                            <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Task</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                    <li>
                                        <a href="{{route('team-task')}}" class="waves-effect">
                                            <span>Team Task</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('domaine-task')}}" class="waves-effect">
                                            <span>Module</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('frequence-task')}}" class="waves-effect">
                                            <span>Fréquence</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('icon-task')}}" class="waves-effect">
                                            <span>Icon</span></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="has_sub">
                                <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>DMIR</span>
                                    <span class="menu-arrow"></span></a>
                                <ul class="list-unstyled">
                                    <li>
                                        <a href="{{route('depart')}}" class="waves-effect">
                                            <span>Départ</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('base')}}" class="waves-effect">
                                            <span>Base</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('degat')}}" class="waves-effect">
                                            <span>Dégât</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('constructeur')}}" class="waves-effect">
                                            <span>Constructeur</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('stateholder')}}" class="waves-effect">
                                            <span>Stakeholder</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('cause')}}" class="waves-effect">
                                            <span>Cause</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('poteau')}}" class="waves-effect">
                                            <span>Poteau</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('transfo')}}" class="waves-effect">
                                            <span>Transformateur</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('isolateur')}}" class="waves-effect">
                                            <span>Isolateur</span></a>
                                    </li>
                                    <li>
                                        <a href="{{route('cable')}}" class="waves-effect">
                                            <span>Câble et accessoires</span></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="has_sub">
                                {{--<a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>RH</span>--}}
                                    {{--<span class="menu-arrow"></span></a>--}}
                                {{--<ul class="list-unstyled">--}}
                                    {{--<li>--}}
                                        {{--<a href="{{route('organisation')}}" class="waves-effect">--}}
                                            {{--<span>Organisation</span></a>--}}
                                    {{--</li>--}}
                                    {{--<li>--}}
                                        {{--<a href="{{route('grade')}}" class="waves-effect">--}}
                                            {{--<span>Grade</span></a>--}}
                                    {{--</li>--}}
                                    {{--<li>--}}
                                        {{--<a href="{{route('categorie')}}" class="waves-effect">--}}
                                            {{--<span>Catégorie</span></a>--}}
                                    {{--</li>--}}
                                    {{--<li>--}}
                                        {{--<a href="{{route('ast')}}" class="waves-effect">--}}
                                            {{--<span>AST</span></a>--}}
                                    {{--</li>--}}
                                {{--</ul>--}}
                            </li>
                            <li class="has_sub">
                                    <a href="javascript:void(0);" class="waves-effect"><i class="zmdi zmdi-folder-star"></i> <span>Contrôle PNT</span>
                                        <span class="menu-arrow"></span></a>
                                    <ul class="list-unstyled">
                                        <li>
                                            <a href="{{route('type-freak')}}" class="waves-effect">
                                                <span>Type fraude</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('anomalie-freak')}}" class="waves-effect">
                                                <span>Type d'irrégularité</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('equipe')}}" class="waves-effect">
                                                <span>Equipes</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('compteur')}}" class="waves-effect">
                                                <span>Compteur</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('action')}}" class="waves-effect">
                                                <span>Action</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('activity')}}" class="waves-effect">
                                                <span>Activité</span></a>
                                        </li>
                                        <li>
                                            <a href="{{route('fil')}}" class="waves-effect">
                                                <span>Fil</span></a>
                                        </li>
                                    </ul>
                                </li>
                        </ul>
                    </li>
                @endrole
                @if($user)
                    <li>
                        <a href="/profile" class="waves-effect"><i class="zmdi zmdi-settings"></i> <span>Mon profil</span>
                        </a>
                    </li>
                @endif

            </ul>
            <div class="clearfix"></div>
        </div>
        <!-- Sidebar -->
        <div class="clearfix"></div>
    </div>
</div>