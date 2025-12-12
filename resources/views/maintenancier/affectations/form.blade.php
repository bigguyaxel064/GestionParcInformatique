@extends('maintenancier.maintenancier')

@section('title', $affectation->exists ? 'Modifier une affectation':'Créer une affectation')

@section('content')
    <div class="container">
        <form action="{{route($affectation->exists ? 'maintenancier.affectations.update':'maintenancier.affectations.store', $affectation)}}" method="post">
            @csrf 
            @method($affectation->exists ? 'put':'post')
            
            <div class="form-group">
                <label for="user_id">Nom d'utilisateur</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    @foreach($users as $user)
                        <option value="{{$user->id}}" {{$user->user_id = $user ? 'selected': ''}}>{{$user->nom}}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="bien_id">Marque du bien</label>
                <select name="bien_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    @foreach($biens as $bien)
                        <option value="{{$bien->id}}" {{$bien->bien_id = $bien ? 'selected': ''}}>{{$bien->marque}}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="user_id">Direction</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    @foreach($users as $user)
                        <option value="{{$user->id}}" {{$user->user_id =  $user ? 'selected': ''}}>{{$user->direction}}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="user_id">Sous-Direction</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    @foreach($users as $user)
                        <option value="{{$user->id}}" {{$user->user_id = $user ? 'selected': ''}} >{{$user->sous_direction}}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="user_id">Service</label>
                <select name="user_id" class="form-control">
                    <option value="">---Votre choix---</option>
                    @foreach($users as $user)
                        <option value="{{$user->id}}" {{$user->user_id = $user ? 'selected': ''}}>{{$user->service}}</option>
                    @endforeach
                </select>
            </div>

            <div class="container mt-5">
                <button class="btn btn-primary">
                    @if($affectation->exists)
                        Modifier 
                    @else
                        Créer 
                    @endif
                </button>
            </div>

        </form>

        <div class="container mt-3">
            <a href="{{route('maintenancier.affectations.index')}}" class="btn btn-warning">Retour</a>
        </div>
    </div>
@endsection