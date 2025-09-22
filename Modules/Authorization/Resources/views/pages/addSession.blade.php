@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-addSession
@endsection
@section('page-title')
    Ajout d'un nouveau thème de formation
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <session-auth></session-auth>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection