@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-addTraining
@endsection
@section('page-title')
    Modification de la formation : <b style="color:red;font-style: italic">{{$training->code}}</b>
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <edit-training-auth :training="{{$training}}"></edit-training-auth>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection