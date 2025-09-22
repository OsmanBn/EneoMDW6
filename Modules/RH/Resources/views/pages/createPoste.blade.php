@extends('layouts.layout-dashboard')
@section('title')
    Need
@endsection
@section('page-title')
    Ajout d'un poste
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="select">
            <poste></poste>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection