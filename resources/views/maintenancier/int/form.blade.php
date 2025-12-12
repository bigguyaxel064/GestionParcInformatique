@extends('maintenancier.maintenancier')

@section('title', $intervention->exists ? 'Modifier une intervention' : 'Noter une intervention')

@section('content')
    <div class="container mt-5">
        <h1 class="mb-4">@yield('title')</h1>

        <form action="{{ route($intervention->exists ? 'maintenancier.intervention.update' : 'maintenancier.intervention.store', $intervention) }}" method="POST">
            @csrf
            @method($intervention->exists ? 'put':'post')
            
            <div class="form-group mb-3">
                <label for="type_id" class="form-label">Type de bien</label>
                <select name="type_id" id="type_id" class="form-control @error('type_id') is-invalid @enderror">
                    <option value="">-- Votre choix --</option>
                    @foreach($type_biens as $type_bien)
                        <option value="{{ $type_bien->id }}" {{$intervention->type_id == $type_bien->id ? 'selected' : '' }}>
                            {{ $type_bien->nom }}
                        </option>
                    @endforeach
                </select>
                @error('type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="bien_id" class="form-label">La marque du bien</label>
                <select name="bien_id" id="bien_id" class="form-control @error('bien_id') is-invalid @enderror">
                    <option value="">-- Votre choix --</option>
                    @foreach($biens as $bien)
                        <option value="{{ $bien->id }}" {{  $intervention->bien_id == $bien->id ? 'selected' : '' }}>
                            {{ $bien->marque }}
                        </option>
                    @endforeach
                </select>
                @error('bien_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="panne_id" class="form-label">Panne associée</label>
                <select name="panne_id"  class="form-control">
                    <option value="">-- Aucune panne --</option>
                    @foreach($pannes as $panne)
                        <option value="{{ $panne->id }}">
                            {{ $panne->description }} (État actuel : {{ $panne->etat == 0 ? 'En panne' : 'En cours' }})
                        </option>
                    @endforeach
                </select>
                @error('panne_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="form-group mb-3">
                <label for="etat" class="form-label">Modifier l'état de la panne</label>
                <select name="etat" id="etat" class="form-control @error('etat') is-invalid @enderror">
                    <option value="">-- Etat --</option>
                    <option value="0" {{ old('etat') == 0 ? 'selected' : '' }}>Defectueux</option>
                    <option value="1" {{ old('etat') == 1 ? 'selected' : '' }}>Réglée</option>
                </select>
                @error('etat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    {{ $intervention->exists ? 'Modifier' : 'Noter' }}
                </button>
            </div>
        </form>
    </div>
@endsection
