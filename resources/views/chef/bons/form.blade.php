@extends('chef.bons')

@section('title', $type_bien->exists ? 'Modifier le type de bien':'Ajouter un type de bien')

@section('content')
    <h1>@yield('title')</h1>
    <div class="container">
        <form action="{{route($type_bien->exists ? 'chef.bons.update' : 'chef.bons.store', $type_bien)}}" method="post">
            @csrf 
            @method($type_bien->exists ? 'put' : 'post')

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" value="{{$type_bien->nom}}" placeholder="Type du bien" class="form-control">
            </div>

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="number" name="nombre" value="{{$type_bien->nombre}}" placeholder="Nombre du type de bien à enregistrer" class="form-control">
            </div>

            <div class="container mt-5">
                <button class="btn btn-primary">
                    @if($type_bien->exists)
                        Modifier
                    @else
                        Ajouter
                    @endif
                </button>
            </div>
        </form>
        <div class="container mt-2">
            <a href="{{route('chef.bons.index')}}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@endsection
