@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Feeder-edit
@endsection
@section('page-title')
    Modifier d'une Formation de leader Social à {{$user->town}}
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <update-feeder :feeder="{{$feeder}}"></update-feeder>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection