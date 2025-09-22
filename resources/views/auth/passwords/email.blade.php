@extends('layouts.layout-account')

@section('content')
    <div class="m-t-40">
        <div class="text-center">
            <h4 class="text-uppercase font-bold m-b-0">Recuperation de mot de passe</h4>
        </div>
        <div class="panel-body">
            <form class="form-horizontal m-t-20" method="post" action="/password/email">
                {{ csrf_field() }}
                <div class="form-group">
                    <div class="col-xs-12">
                        <input class="form-control" name="email" type="email" required="" placeholder="Adresse mail">
                    </div>
                </div>

                <div class="form-group text-center m-t-10">
                    <div class="col-xs-12">
                        <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light" type="submit">
                            Envoyer
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 text-center">
            <p class="text-muted">
                <a href="/login" class="text-primary m-l-5">
                    <b>Se connecter</b>
                </a>
            </p>
        </div>
    </div>
@endsection
