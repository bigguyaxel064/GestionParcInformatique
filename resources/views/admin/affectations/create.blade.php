@extends('admin.admin')

@section('content')
<div class="container">
    <h1>Créer une Affectation</h1>

    <form action="{{ route('admin.affectations.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="user_id">Utilisateur</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="bien_id">Bien</label>
            <select name="bien_id" class="form-control">
                @foreach($biens as $bien)
                    <option value="{{ $bien->id }}">{{ $bien->marque }}</option>
                @endforeach
            </select>
        </div>

        <div class="fomr-group">
            <label for="user_id">Direction</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id}}"> {{ $user->direction }} </option>
                @endforeach
            </select>
        </div>


        <div class="fomr-group">
            <label for="user_id">Sous direction</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id}}"> {{ $user->sous_direction }} </option>
                @endforeach
            </select>
        </div>


        <div class="fomr-group">
            <label for="user_id">Service</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id}}"> {{ $user->service }} </option>
                @endforeach
            </select>
        </div>

        <div class="container mt-5">
            <button class="btn btn-primary">Créer</button>
        </div>

        <div class="container mt-3">
            <a href="{{route('admin.affectations.index')}}" class="btn btn-secondary">Retour</a>
        </div>
    </form>
</div>
@endsection
