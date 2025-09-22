@extends('layouts.layout')
@section('layout-content')

    <!-- Begin page -->
    <div id="wrapper">

    @include('layouts.partials.topbar')


    @include('layouts.partials.menu')
    {{--@auth--}}
    <!-- ========== Left Sidebar Start ========== -->
    <!-- Left Sidebar End -->
    {{--@endauth--}}

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container">
                    @if(Session::has('success'))
                        <div class="alert alert-success alert-dismissible show" role="alert">
                            {{Session::get('success')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if(Session::has('error'))
                        <div class="alert alert-danger alert-dismissible show" role="alert">
                            {{Session::get('error')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if(Session::has('none'))
                        <div class="alert alert-warning alert-dismissible show" role="alert">
                            {{Session::get('none')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                        @include('renseignements::pages.script')
                    @yield('content')
                </div> <!-- container -->

            </div> <!-- content -->

            <footer class="footer text-right">
                2019 &copy; Eneo Cameroun
            </footer>

        </div>


        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->
@endsection

@section('css')
@endsection