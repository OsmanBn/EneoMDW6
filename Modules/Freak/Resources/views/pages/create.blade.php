@extends('layouts.layout-dashboard')
@section('title')
    Freak-create
@endsection
@section('page-title')
    Ajout d'un contrôle PNT
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <freak></freak>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection