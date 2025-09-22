@extends('layouts.layout-dashboard')
@section('title')
    Update
@endsection
@section('page-title')
    Mise à jour  d'un incident
@endsection
@section('content')
    <div class="row" style="margin-top: -70px;">
        <div id="update">
            <update :incident="{{$incident}}" :periode="3*30"></update>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection