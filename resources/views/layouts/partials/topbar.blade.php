<!-- Top Bar Start -->
<div class="topbar">

    <!-- LOGO -->
    <div class="topbar-left" style="background-color: #F5F3F3">
        <a href="/" class="logo"><span>MyDaily<span>Work</span></span>
            <i class="zmdi zmdi-star"></i></a>
{{--            <i class="zmdi zmdi-8tracks"></i></a>--}}
    </div>

    <!-- Button mobile view to collapse sidebar menu -->
    <div class="navbar navbar-default" role="navigation" style="background-color: white;">
        <div class="container">

            <!-- Page title -->
            <ul class="nav navbar-nav navbar-left">
                <li>
                    <button class="button-menu-mobile open-left">
                        <i class="zmdi zmdi-menu"></i>
                    </button>
                </li>
                <li>
                    <h4 class="page-title">@yield('page-title')</h4>
                </li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li class="hidden-xs">
                    @yield('search')
                </li>
            </ul>
        </div><!-- end container -->
    </div><!-- end navbar -->
</div>
<!-- Top Bar End -->