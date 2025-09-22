{{--On fait les assignations--}}
@extends('layouts.layout-dashboard')
@section('title')
    Task-assign
@endsection
@section('page-title')
    Assigner des branchements à votre équipe <span style="color: #337ab7">
        (zone - {{Auth::user()->town}})</span>
@endsection
@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update">
            <assign-new-task :periode="30"></assign-new-task>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection