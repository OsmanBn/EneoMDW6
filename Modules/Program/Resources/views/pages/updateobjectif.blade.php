{{--On fait on fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    objectif-update
@endsection
@section('page-title')
    Mise à jour de l'objectif
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update" style="width: 65%; margin-top: 1%; margin-left: 20%">
            <update-objectif :program="{{$program}}"></update-objectif>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection