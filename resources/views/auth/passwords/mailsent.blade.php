@extends('layouts.layout-account')
@section('content')
    <div class="m-t-40 card-box">
        <div class="text-center">
            <h4 class="text-uppercase font-bold m-b-0">Email de Confirmation</h4>
        </div>
        <div class="panel-body text-center">
            <img src="/images/mail_confirm.png" alt="img" class="thumb-lg m-t-20 center-block">
            <p class="text-muted font-13 m-t-20" @if(Session::has('error'))style="color: red"@endif>
                @if(Session::has('success'))
                    {{Session::get('success')}}
                @endif
                @if(Session::has('error'))
                    {{Session::get('error')}}<br>
                        <a href="{{route('password.request')}}" type="button" class="btn btn-danger waves-effect w-md waves-light m-b-5">
                            Ressayer
                        </a>
                @endif

            </p>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 text-center">
            <p class="text-muted"><a href="/login" class="text-primary m-l-5"><b>Se connecter</b></a></p>
        </div>
    </div>
@endsection