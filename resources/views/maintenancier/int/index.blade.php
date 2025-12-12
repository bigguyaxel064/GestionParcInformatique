@extends('maintenancier.maintenancier')

@section('title', 'Toutes les interventions')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h1>@yield('title')</h1>
        <a href="{{route('maintenancier.intervention.create')}}" class="btn btn-primary">Noter une intervention</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading">Liste des interventions</div>
        <div class="panel-body">
            <table class=" table table-striped">
            <thead>
                <tr>
                    <th>Type de bien</th>
                    <th>Marque du bien</th>
                    <th>Etat</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            @foreach($interventions as $intervention)
                <tbody>
                    <td>{{$intervention->typebien->nom}}</td>
                    <td>{{$intervention->bien->marque}}</td>
                    <td>{{$intervention->panne->etat}}</td>
                    <td>
                        <div class="d-flex gap-2  w-100 justify-content-end">
                            <a href="{{route('maintenancier.intervention.edit', $intervention)}}" class="btn btn-primary">Editer</a>
                            <form action="{{route('maintenancier.intervention.destroy', $intervention)}}" method="post">
                                @csrf
                                @method("delete")
                                <button class="btn btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tbody>
            @endforeach
        </table>
        </div>
    </div>
    {{$interventions->links()}}
@endsection