{{--On fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    complaint-team
@endsection
@section('page-title')
    Assigner des requêtes à votre équipe <span style="color: #337ab7">
        (zone - {{Auth::user()->town}})</span>
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <assign-gc :periode="30"></assign-gc>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection