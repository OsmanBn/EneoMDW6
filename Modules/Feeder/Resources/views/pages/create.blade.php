@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Feeder-create
@endsection
@section('page-title')
    Ajout d'une Formation de leader Social à {{$user->town}}
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <create-feeder></create-feeder>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection