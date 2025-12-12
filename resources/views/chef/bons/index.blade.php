@extends('chef.bons')

@section('title', 'Tous les bons')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h1>@yield('title')</h1>
        <a href="{{route('chef.bons.create')}}" class="btn btn-primary">Ajouter un type de bien</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading">Liste d'ajout des biens</div>
        <div class="panel-body">
            <table class=" table table-striped">
            <thead>
                <tr>
                    <th>Type du bien</th>
                    <th>Nombre</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            @foreach($type_biens as $type_bien)
                <tbody>
                    <td>{{$type_bien->nom}}</td>
                    <td>{{$type_bien->nombre}}</td>
                    <td>
                        <div class="d-flex gap-2  w-100 justify-content-end">
                            <a href="{{route('chef.bons.edit', $type_bien->id)}}" class="btn btn-primary">Editer</a>
                            <form action="{{route('chef.bons.destroy', $type_bien->id)}}" method="post">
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
    <div class="container mt-3">
        <form action="{{route('chef.bons.validate')}}" method="post">
            @csrf 
            <button class="btn btn-warning">Valider tout</button>
        </form>
    </div>
    <div class="container mt-5">
        {{$type_biens->links()}}
    </div>
@endsection