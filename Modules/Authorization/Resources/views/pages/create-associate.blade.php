@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Auth-associate
@endsection
@section('page-title')
    Association @if($associate===null) des thèmes de formations avec les électriciens
    @else  du thème de formation <b style="color:red;font-style: italic"> {{$associate->code}} </b> avec les électriciens @endif
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            @if($associate===null) <associate-auth></associate-auth>
            @else <associate-auth :associate="{{$associate}}"></associate-auth>
            @endif
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection