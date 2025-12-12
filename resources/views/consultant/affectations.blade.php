@extends('consultant.consultant')

@section('title', 'Toutes les affectations')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h1>@yield('title')</h1>
</div>

<div class="panel panel-primary">
    <div class="panel-heading"></div>
    <div class="panel-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Marque du bien</th>
                    <th>Type de bien</th>
                    <th>Direction</th>
                    <th>Sous direction</th>
                    <th>Service</th>
                    <th class="text-end">Actions</th>
                    <th>Etat du bien</th>
                    <th>Etat du bien après intervention</th>
                </tr>
            </thead>
            @foreach($affectations as $affectation)
            <tbody>
                <td>{{ $affectation->user->nom }}</td>
                <td>{{ $affectation->bien->marque }}</td>
                <td>{{ $affectation->bien->typebien->nom}}</td>
                <td>{{ $affectation->user->direction }}</td>
                <td>{{ $affectation->user->sous_direction }}</td>
                <td>{{ $affectation->user->service }}</td>
                <td class="text-end">
                    <a href="{{ route('consultant.form') }}" class="btn btn-danger">Signaler une panne</a>
                </td>
                <td>
                   @if($affectation->panne)
                        {{$affectation->panne ?($affectation->panne->etat == 0 ? 'En panne':'Plus de panne') : 'Aucune panne signalée'}}
                    @else
                        Pas de panne signalée 
                    @endif
                </td>
                <td>
                    @if($affectation->panne && $affectation->panne->intervention)
                        {{$affectation->panne->intervention->panne->etat == 0  ? 'Non résolue':'Résolue'}}
                    @else 
                        Pas encore d'intervention 
                    @endif
                </td>
            </tbody>
            @endforeach
        </table>
    </div>
</div>
@endsection
