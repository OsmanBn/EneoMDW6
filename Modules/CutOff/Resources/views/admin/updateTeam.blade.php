@extends('layouts.layout-dashboard')
@section('title')
    cut-team
@endsection
@section('page-title')
    Modification d'une équipe
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update" style="width: 80%; margin-top: 5%; margin-left: 10%">
            <updateteam :team="{{$team}}"></updateteam>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection