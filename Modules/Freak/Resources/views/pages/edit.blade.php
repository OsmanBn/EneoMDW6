{{--On fait on fait le suivi de la facturation de ceux qui ont été jugés anormales--}}
@extends('layouts.layout-dashboard')
@section('title')
    Freak-edit
@endsection
@section('page-title')
    Suivi de la facturation d'un contrôle PNT
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <update-freak :freak="{{$freak}}" update="{{1}}"></update-freak>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection