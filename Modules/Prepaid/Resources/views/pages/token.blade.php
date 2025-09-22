{{--On fait on fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    prepaid-token
@endsection
@section('page-title')
    HISTORIQUE DES ACHATS DE TOKENS
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <prepaid-history ></prepaid-history>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection