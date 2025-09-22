@extends('layouts.layout-dashboard')
@section('title')
    Need-assign
@endsection
@section('page-title')
    Créer ou assigner un besoin
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="select">
            <assigner  :besoin="{{$besoin}}"></assigner>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection