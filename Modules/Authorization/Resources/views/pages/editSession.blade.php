@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-editSession
@endsection
@section('page-title')
    Modification de la session de formation : <b style="color:red;font-style: italic">{{$session->code}}</b>
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <edit-session-auth :session="{{$session}}"></edit-session-auth>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection