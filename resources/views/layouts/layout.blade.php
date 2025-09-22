<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description','description du contenu de la page')">
    <meta name="author" content="@yield('author','#by Le Genie')">
    <link rel="shortcut icon" href="/images/favicon.ico">
    <title>myDailyWork | @yield('title')</title>
    <!-- App css -->
    <link href="{{asset('/css/app.css')}}" rel="stylesheet" type="text/css"/>
    <link href="https://cdn.jsdelivr.net/npm/vuesax/dist/vuesax.css" rel="stylesheet">
@yield('css')
<!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
    <script src="/js/modernizr.min.js"></script>
</head>

<body class="@yield('bodyclass')">

@yield('layout-content')


<style>
    /*Couleur du menu*/
    #sidebar-menu > ul > li > a {
        background-color: transparent!important;
    }
    /*Couleur de la première ligne de tableau*/
    table > thead:first-child > tr:first-child > th{
        /*background-color: #0E96EA;*/
        color: #fff;
        border-collapse:collapse;
        font-size: 15px;
        background-color: #337ab7;
        /*#B0FCC3;*/
        /*#B0B4B1;*/
    }

    /*Deuxième couleur principale de tableau*/
    table{
        background-color: #B0FCC3;
        color: black !important;
        /*#0E96EA;*/
    }

    /*Couleur des lignes intermediaires à fond blanc*/
    .table-striped > tbody > tr:nth-of-type(odd),
    .table-hover > tbody > tr:hover,
    .table > thead > tr > td.active,
    .table > tbody > tr > td.active,
    .table > tfoot > tr > td.active,
    .table > thead > tr > th.active,
    .table > tbody > tr > th.active,
    .table > tfoot > tr > th.active,
    .table > thead > tr.active > td,
    .table > tbody > tr.active > td,
    .table > tfoot > tr.active > td,
    .table > thead > tr.active > th,
    .table > tbody > tr.active > th,
    .table > tfoot > tr.active > th {
        background-color: white !important;
        color: black;
    }

    /*Couleur de fond d'écran*/
    html,body {
        background-color: white;
        color: black;
        font-family: "sansation"!important;
    }
    /*Les couleurs du logo*/
    .logo {
        color: #337ab7 !important;
        font-weight: bold;
        font-size: 32px;
        font-family: 'Rancho', 'sansation'!important;
    }
    .logo i {
        display: none;
    }
    .logo span span {
        color: #10c469;
        font-weight: normal;
    }
    /*La couleur de l'entête du modal*/
    #StudentModal > .panel > .panel-heading{
        background-color: #10c469!important;
    }
</style>
<script>
  var resizefunc = [];
</script>
<script src="/js/app_vue.js"></script>
<script src="/js/app.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vuesax/dist/vuesax.umd.js"></script>
@yield('js')
</body>
</html>