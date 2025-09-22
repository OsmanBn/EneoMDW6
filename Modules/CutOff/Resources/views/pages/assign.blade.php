{{--On fait on fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    cutoff-assign
@endsection
@section('page-title')
    Assigner des ordres aux équipes <span style="color: #337ab7">
        (zone - {{Auth::user()->town}})</span>
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <assign-cut></assign-cut>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection