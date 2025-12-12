@extends('maintenancier.maintenancier')

@section('title', $panne->exists ? 'Mettre à jour une panne':'Signaler une panne')

@section('content')
    <div class="container">
        <h1>@yield('title')</h1>
        <form action="{{route($panne->exits ? 'maintenancier.panne.update':'maintenancier.panne.store', $panne)}}" method="post">
            @csrf 
            <div class="form-group">
                <label for="description">Le bien</label>
                <select name="bien_id" class="form-control">
                    @foreach($biens as $bien)
                        <option value="{{$bien->id}}">{{$bien->marque}}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" name="description" class="form-control" value="{{$panne->description}}">
            </div>

            <div class="form-group">
                <label for="date_signalement">Date de signalement</label>
                <input type="date" name="date_signalement" class="form-control" value="{{$panne->date_signalement}}">
            </div>

            <div class="form-group">
                <label for="type_id">Type de bien</label>
                <select name="type_id" class="form-control">
                    <option value="">Votre choix</option>
                    @foreach($type_biens as $type_bien)
                        <option value="{{$type_bien->id}}" {{$type_bien->type_id = $type_bien ? 'selected': ''}}>{{$type_bien->nom}}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="etat">etat</label>
                <select name="etat" class="form-control">
                    <option value="">Votre choix</option>
                    <option value="0" {{'etat' == 0 ? 'selected': ''}}>0</option>
                    <option value="1" {{'etat' == 1 ? 'selected': ''}}>1</option>
                </select>
            </div>

            <div class="container mt-5">
                <button class="btn btn-primary">
                    @if($panne->exists)
                        Mettre à jour
                    @else 
                        Signaler 
                    @endif 
                </button>
            </div>
        </form>

        <div class="container mt-3">
            <a href="{{route('maintenancier.panne.index')}}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
@endsection