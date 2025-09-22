<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      style="font-family: 'sansation', Helvetica, Arial, sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
<head>
    <meta name="viewport" content="width=device-width"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Notification de requête en instance</title>


    <style type="text/css">
        img {
            max-width: 100%;
        }

        body {
            -webkit-font-smoothing: antialiased;
            -webkit-text-size-adjust: none;
            width: 100% !important;
            height: 100%;
            line-height: 1.6em;
        }

        body {
            background-color: #f6f6f6;
        }

        @media only screen and (max-width: 640px) {
            body {
                padding: 0 !important;
            }

            h1 {
                font-weight: 800 !important;
                margin: 20px 0 5px !important;
            }

            h2 {
                font-weight: 800 !important;
                margin: 20px 0 5px !important;
            }

            h3 {
                font-weight: 800 !important;
                margin: 20px 0 5px !important;
            }

            h4 {
                font-weight: 800 !important;
                margin: 20px 0 5px !important;
            }

            h1 {
                font-size: 22px !important;
            }

            h2 {
                font-size: 18px !important;
            }

            h3 {
                font-size: 16px !important;
            }

            .container {
                padding: 0 !important;
                width: 100% !important;
            }

            .content {
                padding: 0 !important;
            }

            .content-wrap {
                padding: 10px !important;
            }

            .invoice {
                width: 100% !important;
            }
        }
    </style>
</head>

<body style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: none; width: 100% !important; height: 100%; line-height: 1.6em; background-color: #f6f6f6; margin: 0;"
      bgcolor="#f6f6f6">

<table class="body-wrap"
       style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; width: 100%; background-color: #f6f6f6; margin: 0;"
       bgcolor="#f6f6f6">
    <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
        <td style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0;"
            valign="top"></td>
        <td class="container" width="600"
            style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;"
            valign="top">
            <div class="content"
                 style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; max-width: 600px; display: block; margin: 0 auto; padding: 20px;">
                <table class="main" width="100%" cellpadding="0" cellspacing="0" itemprop="action" itemscope
                       itemtype="http://schema.org/ConfirmAction"
                       style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; border-radius: 3px; margin: 0; border: none;"
                >
                    <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                        <td class="content-wrap"
                            style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0;padding: 30px;border: 3px solid #71B6F9;border-radius: 7px; background-color: #fff;"
                            valign="top">
                            <meta itemprop="name" content="Confirm Email"
                                  style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;"/>
                            <table width="100%" cellpadding="0" cellspacing="0"
                                   style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px; text-align:justify-all"
                                        valign="top">
                                        Bonjour <b>{{$informations['name']}}</b>, utilisateur <b>Mydailywork: Tâche</b>.
                                        Vous avez <b>{{$informations['nombre']}}</b>
                                        @if($informations['nombre'] != 1) tâches @else tâche @endif en cours
                                        @if($informations['oday'] != 0) dont <b>{{$informations['oday']}}</b>
                                        @if($informations['oday'] == 1) a @else ont @endif une date limite de traitement aujourd'hui
                                        @endif
                                        @if($informations['oday'] != 0 && $informations['hors'] != 0) et @endif
                                        @if($informations['oday'] == 0 && $informations['hors'] != 0) dont @endif
                                        @if($informations['hors'] != 0) <b>{{$informations['hors']}}</b>
                                        @if($informations['hors'] == 1) est @else sont @endif hors
                                        @if($informations['hors'] != 1) délais @else délai @endif
                                        @endif.
                                    </td>
                                </tr>
                                @if($informations['oday'] != 0)
                                    <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                        <td class="content-block"
                                            style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px; text-align:justify-all"
                                            valign="top">
                                            Aujourd'hui
                                        </td>
                                    </tr>
                                <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px; text-align:justify-all"
                                        valign="top">
                                        <b>
                                            <ul>
                                                <?php $i = 0?>
                                                @foreach($informations['odays'] as $request)
                                                    <?php $i++?>
                                                    @if($i<=3)
                                                        <li>{{$request->task->name}} <span style="font-style: italic; font-weight:normal">du domaine</span> {{$request->task->processus->name}}</li>
                                                    @else
                                                        @if($i == 4)
                                                            @if($informations['oday']-3 == 1)
                                                                <li>{{$informations['oday']-3}} <span style="font-style: italic; font-weight:normal">autre tâche ...</span> </li>
                                                            @else
                                                                <li>{{$informations['oday']-3}} <span style="font-style: italic; font-weight:normal">autres tâches ...</span> </li>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </b>
                                    </td>
                                </tr>
                                @endif
                                @if($informations['hors'] != 0)
                                    <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                        <td class="content-block"
                                            style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px; text-align:justify-all"
                                            valign="top">
                                            Hors délai
                                        </td>
                                    </tr>
                                <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px; text-align:justify-all"
                                        valign="top">
                                        <b>
                                            <ul>
                                                <?php $i = 0?>
                                                @foreach($informations['passes'] as $request)
                                                    <?php $i++?>
                                                    @if($i<=3)
                                                        <li>{{$request->task->name}} <span style="font-style: italic; font-weight:normal">du domaine</span> {{$request->task->processus->name}}</li>
                                                    @else
                                                        @if($i == 4)
                                                            @if($informations['hors']-3 == 1)
                                                                <li>{{$informations['hors']-3}} <span style="font-style: italic; font-weight:normal">autre tâche ...</span> </li>
                                                            @else
                                                                <li>{{$informations['hors']-3}} <span style="font-style: italic; font-weight:normal">autres tâches ...</span> </li>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </b>
                                    </td>
                                </tr>
                                @endif
                                @if($informations['oday'] == 0 && $informations['hors'] == 0)
                                    <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                        <td class="content-block"
                                            style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px; text-align:justify-all"
                                            valign="top">
                                            Mes tâches
                                        </td>
                                    </tr>
                                <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px; text-align:justify-all"
                                        valign="top">
                                        <b>
                                            <ul>
                                                <?php $i = 0?>
                                                @foreach($informations['all'] as $request)
                                                    <?php $i++?>
                                                    @if($i<=3)
                                                        <li>{{$request->task->name}} <span style="font-style: italic; font-weight:normal">du domaine</span> {{$request->task->processus->name}}</li>
                                                    @else
                                                        @if($i == 4)
                                                            @if($informations['nombre']-3 == 1)
                                                                <li>{{$informations['nombre']-3}} <span style="font-style: italic; font-weight:normal">autre tâche ...</span> </li>
                                                            @else
                                                                <li>{{$informations['nombre']-3}} <span style="font-style: italic; font-weight:normal">autres tâches ...</span> </li>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </b>
                                    </td>
                                </tr>
                                @endif
                                <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px;"
                                        valign="top">
                                        Veuillez cliquer sur le lien ci-dessous pour vous rendre dans la plateforme.
                                    </td>
                                </tr>
                                <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px;"
                                        valign="top">
                                    </td>
                                </tr>
                                <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block" itemprop="handler" itemscope
                                        itemtype="http://schema.org/HttpActionHandler"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px;"
                                        valign="top">
                                        <a href="{{$informations['url']}}" class="btn-primary" itemprop="url"
                                           style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; color: #FFF; text-decoration: none; line-height: 2em; font-weight: bold; text-align: center; cursor: pointer; display: inline-block; border-radius: 5px; text-transform: capitalize; background-color: #10c469; margin: 0; border-color: #10c469; border-style: solid; border-width: 8px 16px;">
                                            Se rendre sur la plateforme</a>
                                    </td>
                                </tr>
                                <tr style="text-align: center; font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                    <td class="content-block"
                                        style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px;"
                                        valign="top">
                                        &mdash; <b>Eneo Cameroun</b> - Mydailywork
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <div class="footer"
                     style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; width: 100%; clear: both; color: #999; margin: 0; padding: 20px;">
                    <table width="100%"
                           style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                        <tr style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                            <td class="aligncenter content-block"
                                style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 12px; vertical-align: top; color: #999; text-align: center; margin: 0; padding: 0 0 20px;"
                                align="center" valign="top"><a href="https://www.eneocameroon.cm"
                                                               style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 12px; color: #999; text-decoration: underline; margin: 0;">Eneo Cameroun</a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </td>
        <td style="font-family: 'sansation',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0;"
            valign="top"></td>
    </tr>
</table>
</body>
</html>
