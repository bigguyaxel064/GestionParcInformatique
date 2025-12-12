@extends('maintenancier.maintenancier')

@section('title', $user->exists ? 'Modifier un utilisateur':'Créer un utilisateur')

@section('content')
    <h1>@yield('title')</h1>
    <form  class="vstack gap-2" action="{{route($user->exists ? 'maintenancier.user.update':'maintenancier.user.store', $user)}}" method="post">
        @csrf
        @method($user->exists ? 'put':'post')

        <div class="row">
            @include('shared.input', ['class'=> 'col','label'=>'Nom', 'name'=>'nom','value'=>$user->nom])
        </div>

        <div class="row">
            @include('shared.input', ['class'=> 'col','label'=>'Prenom', 'name'=>'prenom','value'=>$user->prenom])
        </div>

        <div class="col row">
            @include('shared.input', ['class'=> 'col','label'=>'Matricule', 'name'=>'matricule','value'=>$user->matricule])
            @include('shared.input', ['class'=> 'col','label'=>'Email', 'name'=>'email','value'=>$user->email])
        </div>

        <div class=" col row">
            @include('shared.input', ['class'=> 'col','label'=>'Numéro de téléphone', 'name'=>'num_tel','value'=>$user->num_tel])
            @include('shared.input', ['class'=> 'col','label'=>'Numéro IP', 'name'=> 'num_ip','value'=>$user->num_ip])
            @include('shared.input', ['class'=> 'col','label'=>'Direction', 'name'=> 'direction','value'=>$user->direction])
            @include('shared.input', ['class'=> 'col','label'=>'Sous direction', 'name'=> 'sous_direction','value'=>$user->sous_direction])
            @include('shared.input', ['class'=> 'col','label'=>'Service', 'name'=> 'service','value'=>$user->service])
        </div>

        <div class="container mt-5">
            <button class="btn btn-primary">
                @if($user->exists)
                    Modifier
                @else
                    Créer
                @endif
            </button>
        </div>
        <div class="container mt-5">
            <a href="{{route('maintenancier.user.index')}}" class="btn btn-secondary">Retour</a>
        </div>
    </form>
@endsection