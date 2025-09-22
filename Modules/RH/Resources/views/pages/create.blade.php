@extends('layouts.layout-dashboard')
@section('title')
    Need
@endsection
@section('page-title')
    Ajout d'un besoin
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="select">
            <assigner></assigner>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection