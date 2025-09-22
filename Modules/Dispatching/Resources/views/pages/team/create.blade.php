@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Distpach-create
@endsection
@section('page-title')
    Ajout d'une assignation des équipes à {{$user->town}}
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <create-team-dispatch></create-team-dispatch>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection