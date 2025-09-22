@extends('layouts.layout')
@section('layout-content')
    <div class="account-pages" style="background-image: url('../logo_eneo.png'); background-size: 50%; background-repeat: no-repeat; background-color: white"></div>
    <div class="clearfix"></div>
    <div class="wrapper-page" style="float: right;">
        <div class="text-center p-20">
            <a href="/" class="logo"><span>MyDaily<span>Work</span></span></a>
        </div>
        <div style="float: right; margin-right: 40px;" >
            @yield('content')
        </div>
    </div>
@endsection

@section('title')
    Connexion
@endsection
