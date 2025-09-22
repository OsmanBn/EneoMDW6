@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Profile
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="bg-picture card-box">
                <div class="profile-info-name">
                    <img src="{{asset('/images/user.png')}}" class="img-thumbnail" alt="profile-image">
                    <div class="profile-info-detail">
                        <h3 class="m-t-0 m-b-0"><b>Nom: </b>{{$user->name}}</h3>
                        <br>
                        <p><b>Matricule: </b>{{$user->matricule}}</p>
                        <p><b>Email: </b>{{$user->email}}</p>
                        <?php
                            $hab = "";
                            foreach ($user->role as $role){
//                                $module = $role->role->module->name;
                                $hab = $hab.$role->role->name.'; ';
                            }
                        ?>
                        <p><b>Niveau d'habilitation: </b><span style="color: darkblue;">{{$hab}}</span></p>
                        <p><b>Zone exercée: </b>{{$user->town}}</p>
                        <p><b>Type de compte: </b>{{$user->create==0?'Compte inactif':'Compte actif'}}</p>
                        <p><b>Date de création de compte: </b>{{$user->created_at->format('d/m/Y')}}</p>
                        <p><b>Date de dernière mise à jour de compte: </b>{{$user->updated_at->format('d/m/Y')}}</p>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
            <!--/ meta -->

            @role('admin')
            <div class="card-box">

                <h4 class="header-title m-t-0 m-b-30">Modifier le mot de passe</h4>
                <div id="app">
                    <profile></profile>
                </div>

            </div>
            @endrole
        </div>
    </div>
@endsection
@section('page-title')
    Profil
@endsection