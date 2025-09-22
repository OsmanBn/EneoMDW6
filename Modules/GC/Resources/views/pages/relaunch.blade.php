{{--On fait on fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    complaint-relaunch
@endsection
@section('page-title')
    Relance de requêtes des clients de {{Auth::user()->name}}
@endsection
@section('content')
    <div class="row" style="margin-top: -30px;">
        <div id="update">
            <relaunch-gc></relaunch-gc>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection