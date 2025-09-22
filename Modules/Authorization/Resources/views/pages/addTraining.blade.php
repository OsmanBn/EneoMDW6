@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-addTraining
@endsection
@section('page-title')
    Ajout d'une formation
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <training-auth></training-auth>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection