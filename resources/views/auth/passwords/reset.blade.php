@extends('layouts.layout-account')
@section('content')
    <div class="m-t-40 card-box">
        <div class="text-center">
            <h4 class="text-uppercase font-bold m-b-0">Initialisation du mot de passe</h4>
        </div>
        <div class="panel-body">
            <form class="form-horizontal m-t-20" method="post" action="{{route('password.reset')}}">
                {{ csrf_field() }}
                <input type="hidden" value="{{$token}}" name="token">
                <input type="hidden" value="{{$email}}" name="email">
                <div class="form-group">
                    <div class="col-xs-12">
                        <input class="form-control" name="password" type="password" required="" placeholder="Mot de passe">
                    </div>
                    @if ($errors->has('password'))
                        <span class="help-block">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                    @endif

                </div>

                <div class="form-group">
                    <div class="col-xs-12">
                        <input class="form-control" name="password_confirmation" type="password" required="" placeholder="Confirmer le mot de passe">
                    </div>
                    @if ($errors->has('password_confirmation'))
                        <span class="help-block">
                            <strong>{{ $errors->first('password_confirmation') }}</strong>
                        </span>
                    @endif

                </div>

                <div class="form-group text-center m-t-40">
                    <div class="col-xs-12">
                        <button class="btn btn-custom btn-bordred btn-block waves-effect waves-light" type="submit">
                            Valider
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>
    <!-- end card-box -->
@endsection
