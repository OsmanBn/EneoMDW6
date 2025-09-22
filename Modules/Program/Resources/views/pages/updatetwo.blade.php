{{--On fait on fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    two-update
@endsection
@section('page-title')
    Mise à jour du programme 2
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update" style="width: 60%; margin-top: 3%; margin-left: 20%">
            <update-two :program="{{$program}}"></update-two>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection