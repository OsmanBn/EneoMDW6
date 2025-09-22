@extends('layouts.layout-dashboard')
@section('title')
    My
@endsection

@section('content')
    <div class="p-20">
        <div class="table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                   width="200%">
                <thead>
                <tr>
                    <th>Id</th>
                    <th>Region</th>
                    <th>Dex</th>
                    <th>Départ</th>
                    <th>Base</th>
                    <th>Date incident</th>
                    <th>Action</th>
                    <th>Heure incident</th>
                    <th>Lieu</th>
                    <th>Cause</th>
                    <th>Matricule agent</th>
                    <th>Nom agent</th>
                    <th>Reference</th>
                    <th>Localité</th>
                    <th>Moyen</th>
                    <th>Dégâts</th>
                    <th>Date remise</th>
                    <th>Heure remise</th>
                    <th>Date proba</th>
                    <th>Nombre tranfo.</th>
                    <th>Constructeur</th>
                    <th>Stakeholder</th>
                    <th>Abandon</th>
                    <th>Insecurité</th>
                    <th>Temps mis</th>
                    <th>Traverse Bois</th>
                    <th>Transformateur</th>
                    <th>Isolateur</th>
                    <th>Observation</th>
                    <th>Support</th>
                </tr>
                </thead>
                <tbody>

                @foreach($incidents as $incident )
                    <tr onclick="{{route('show-renseignement',['$incident'=>$incident->id])}}">
                        <td>{{$loop->index+1}}</td>
                        <td>{{$incident->region->name}}</td>
                        <td>{{$incident->dex->name}}</td>
                        <td>{{$incident->depart->name}}</td>
                        <td>{{$incident->base->name}}</td>
                        <td>{{date('d-m-Y',strtotime($incident->date_incident))}}</td>
                        <td class="action">
                            &nbsp;&nbsp;
                            @if($incident->resolu==false)
                                @can('update-incident')
                                    <a href="{{route('update',['$incident'=>$incident->id])}}" style="color: orange" class="on-default edit-row">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                @else
                                    <i class="fa fa-times-circle" style="color: red"></i>
                                @endcan
                            @else
                                <i class="fa fa-check-circle" style="color: green"></i>
                            @endif
                            &nbsp;&nbsp;
                            {{--@can('delete',$renseignement)--}}
                            {{--<a href="{{route('delete-renseignement',['renseignement'=>$renseignement->id])}}" class="on-default remove-row"><i class="fa fa-trash-o"></i></a>--}}
                            {{--@endcan--}}
                        </td>
                        <td>{{$incident->heure_incident}}</td>
                        <td>{{($incident->lieu)}}</td>
                        <td>{{($incident->cause->name)}}</td>
                        <td>{{$incident->user->matricule}}</td>
                        <td>{{$incident->user->name}}</td>
                        <td>{{($incident->ref)}}</td>
                        <td>{{($incident->localite)}}</td>
                        <td>{{($incident->moyen)}}</td>
                        <td>{{($incident->degat->name)}}</td>
                        @if($incident->date_remise == null)
                            <td></td>
                        @else
                            <td>{{date('d-m-Y',strtotime($incident->date_remise))}}</td>
                        @endif
                        <td>{{$incident->heure_remise}}</td>
                        @if($incident->date_probable == null)
                            <td></td>
                        @else
                            <td>{{date('d-m-Y',strtotime($incident->date_probable))}}</td>
                        @endif
                        <td>{{($incident->nombre)}}</td>
                        <td>{{($incident->statut->name)}}</td>
                        <td>{{($incident->stateholder->name)}}</td>
                        <td>{{($incident->abandon==0?'NON':'OUI')}}</td>
                        <td>{{($incident->securite==0?'NON':'OUI')}}</td>
                        <td>{{($incident->temps)}}</td>
                        <?php $poteau = "";
                        foreach ($incident->poteau as $pot){
                            $poteau = $poteau.$pot->Poteau->name.' (x '.$pot->nombre.') ; ';
                        }?>
                        <td>{{$poteau}}</td>
                        <?php $transfo = "";
                        foreach ($incident->transfo as $tran){
                            $transfo = $transfo.$tran->Transfo->name.' (x '.$tran->nombre.') ; ';
                        }?>
                        <td>{{$transfo}}</td>
                        <?php $isolateur = "";
                        foreach ($incident->isolateur as $iso){
                            $isolateur = $isolateur.$iso->Isolateur->name.' (x '.$iso->nombre.') ; ';
                        }?>
                        <td>{{$isolateur}}</td>
                        <td>{{($incident->comment)}}</td>
                        <td>                   
                            @foreach($incident->media as $media)                                
                                <label for="download">({{$media->name}}</label> &nbsp;
                                <a href="{{$media->url}}" download="{{$media->name.$media->type}}">
                                    <span class="fa fa-download"></span>
                                </a> );
                            @endforeach  
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('js')
    <script src="/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/plugins/datatables/dataTables.bootstrap.js"></script>
    <script src="/plugins/datatables/dataTables.responsive.min.js"></script>
    <script>
      $('#datatable-responsive').DataTable();
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="/plugins/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/plugins/datatables/responsive.bootstrap.min.css">
@endsection
@section('page-title')
    Mes incidents déclarés
@endsection