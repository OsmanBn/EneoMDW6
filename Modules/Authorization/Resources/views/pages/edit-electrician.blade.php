@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-edit
@endsection
@section('page-title')
    Modification de l'électricien : <b style="color:red;font-style: italic">{{$electrician->name}} {{$electrician->matricule}}</b>
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <edit-auth :electrician="{{$electrician}}"></edit-auth>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection