@extends('admin.admin')

@section('content')
<div class="container">
    <h1>Modifier l'Affectation</h1>

    <form action="{{ route('admin.affectations.update', $affectation->id) }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="user_id">Utilisateur</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{$affectation->user_id == $user->id ? 'selected': ''}}>{{ $user->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="bien_id">Bien</label>
            <select name="bien_id" class="form-control">
                @foreach($biens as $bien)
                    <option value="{{ $bien->id }}" {{ $affectation->bien_id == $bien->id ? 'selected' : '' }}>{{ $bien->marque }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="user_id">Direction</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id }}"  {{$affectation->user_id == $user->id ? 'selected': ''}}>{{ $user->direction }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="user_id">Sous-Direction</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->sous_direction }}" {{$affectation->user_id == $user->id ? 'selected':''}}>{{$user->sous_direction }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="user_id">Service</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->service }}"  {{$affectation->user_id == $user->id ? 'selected':''}}> {{ $user-> service }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>

        <div class="container mt-3">
            <a href="{{route('admin.affectations.index')}}" class="btn btn-secondary">Retour</a>
        </div>
    </form>
</div>
@endsection
