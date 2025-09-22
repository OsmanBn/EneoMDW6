@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-history
@endsection
@section('page-title')
    Historisation de l'électricien : <b style="color:red;font-style: italic">{{$electrician->matricule}} - {{$electrician->name}}</b>
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <history-auth :electrician="{{$electrician}}" :histories="{{$histories}}"></history-auth>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection