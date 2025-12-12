@extends('maintenancier.maintenancier')

@section('title', 'Tous les biens')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h1>@yield('title')</h1>
        <a href="{{route('maintenancier.biens.create')}}" class="btn btn-primary">Ajouter un bien </a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading"></div>
        <div class="panel-body">
            <table class=" table table-striped">
            <thead>
                <tr>
                    <th>Type du bien</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Numéro série</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            @foreach($biens as $bien)
                <tbody>
                    <td>{{$bien->typebien->nom}}</td>
                    <td>{{$bien->marque}}</td>
                    <td>{{$bien->modele}}</td>
                    <td>{{$bien->num_serie}}</td>
                    <td>
                        <div class="d-flex gap-2  w-100 justify-content-end">
                            <a href="{{route('maintenancier.biens.edit', $bien)}}" class="btn btn-primary">Editer</a>
                            <form action="{{route('maintenancier.biens.destroy', $bien)}}" method="post">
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
    {{$biens->links()}}
@endsection