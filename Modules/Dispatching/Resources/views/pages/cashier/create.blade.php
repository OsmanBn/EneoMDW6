@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Distpach-create
@endsection
@section('page-title')
    Ajout d'une assignation de caisses à {{$user->town}}
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <create-cashier-dispatch></create-cashier-dispatch>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection