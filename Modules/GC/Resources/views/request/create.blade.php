@extends('layouts.layout-dashboard')
@section('title')
    ask-create
@endsection
@section('page-title')
    Créer une nouvelle demande de client
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <demande-gc></demande-gc>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection