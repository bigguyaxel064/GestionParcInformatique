@extends('maintenancier.maintenancier')

@section('title', 'Tous les utilisateurs')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h1>@yield('title')</h1>
        <a href="{{route('maintenancier.user.create')}}" class="btn btn-primary">Ajouter un utilisateur</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading"></div>
        <div class="panel-body">
                <table class=" table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Matricule</th>
                        <th>Numéro téléphone</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                @foreach($users as $user)
                    <tbody>
                        <td>{{$user->nom}}</td>
                        <td>{{$user->prenom}}</td>
                        <td>{{$user->matricule}}</td>
                        <td>{{$user->num_tel}}</td>
                        <td>
                            <div class="d-flex gap-2  w-100 justify-content-end">
                                <a href="{{route('maintenancier.user.edit', $user)}}" class="btn btn-primary">Editer</a>
                                <form action="{{route('maintenancier.user.destroy', $user)}}" method="post">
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
    {{$users->links()}}
@endsection