@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-Create
@endsection
@section('page-title')
    Ajout d'un nouveau l'électricien
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <create-auth></create-auth>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection