{{--On fait on fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    justif-update
@endsection
@section('page-title')
    Mise à jour du justificatif
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update" style="width: 60%; margin-top: 1%; margin-left: 20%">
            <edit-justificatif :program="{{$program}}"></edit-justificatif>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection