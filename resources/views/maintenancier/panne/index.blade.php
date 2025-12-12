@extends('maintenancier.maintenancier')

@section('title', 'Toutes les pannes')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h1>@yield('title')</h1>
            <a href="{{route('maintenancier.panne.create')}}" class="btn btn-primary">Signaler une panne</a>
        </div>

        <div class="panel panel-primary">
            <div class="panel-heading"></div>
            <div class="panel-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Date de signalement</th>
                        <th>Marque du bien</th>
                        <th>Modèle du bien</th>
                        <th>Type de bien</th>
                        <th>En panne ?</th>
                        <th>Après intervention</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pannes as $panne)
                    <tr>
                        <td>{{ $panne->description }}</td>
                        <td>{{ $panne->date_signalement }}</td>
                        <td>{{ $panne->bien->marque }}</td>
                        <td>{{ $panne->bien->modele }}</td>
                        <td>{{ $panne->typebien->nom }}</td>
                        <td>{{$panne->etat}}</td>
                        <td>{{ $panne->etat == 0 ? 'Non résolue' : 'Résolue' }}</td>
                        <td>
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('maintenancier.panne.edit', $panne) }}" class="btn btn-primary">Modifier</a>
                                <form action="{{ route('maintenancier.panne.destroy', $panne) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>
@endsection