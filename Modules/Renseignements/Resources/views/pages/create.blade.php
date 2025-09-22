@extends('layouts.layout-dashboard')
@section('title')
    Incident
@endsection
@section('page-title')
    Ajout d'un incident
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <incident></incident>
        </div>
            @include('renseignements::pages.script')
    </div>
@endsection