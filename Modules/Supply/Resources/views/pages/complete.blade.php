@extends('layouts.layout-dashboard')
<?php $user = Auth::user() ?>
@section('title')
    Supply-complete
@endsection

@section('content')
    <div class="row" style="margin-top: -20px;">
        <div id="update" style="width: 80%; margin-left: 10%">
            <complete-supply :supply="{{$supply}}"></complete-supply>
        </div>
        @include('renseignements::pages.script')
    </div>
@endsection
@section('js')
    <script src="/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/plugins/datatables/dataTables.bootstrap.js"></script>
    <script src="/plugins/datatables/dataTables.responsive.min.js"></script>
    <script src="/js/bootstrap.min.js"></script>
    <script src="/js/jquery-3.3.1.min.js"></script>
    <script>
        $('#datatable-responsive').DataTable();
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
    {{--<link rel="stylesheet" href="/css/bootstrap.min.css" media="screen">--}}
    <link rel="stylesheet" href="/css/all.css">
    <link rel="stylesheet" href="/css/task.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.1.0/css/all.css" integrity="sha384-lKuwvrZot6UHsBSfcMvOkWwlCMgc0TaWr+30HWe3a4ltaBwTZhyTEggF5tJv8tbt" crossorigin="anonymous">
@endsection
@section('page-title')
    Mise à jour d'un appel d'offre
@endsection