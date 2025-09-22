@extends('layouts.layout-dashboard')
@section('title')
    ask-update
@endsection
@section('page-title')
    Mise à jour d'une demande de client
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <demande-update-gc :gc="{{$gc}}"></demande-update-gc>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection