@extends('layouts.layout-dashboard')
@section('title')
    Freak-update
@endsection
@section('page-title')
    Mise à jour d'un contrôle PNT
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <update-freak :freak="{{$freak}}" update="{{0}}"></update-freak>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection