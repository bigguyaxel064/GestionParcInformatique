@extends('admin.admin')

@section('title', 'Toutes les affectations')

@section('content')
<div class="d-flex justify-content-between align-items-center">
        <h1>@yield('title')</h1>
        <a href="{{route('admin.affectations.create')}}" class="btn btn-primary">Créer une affectation</a>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading">@yield('title')</div>
        <div class="panel-body">
                <table class=" table table-striped">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Marque du bien</th>
                        <th>Direction</th>
                        <th>Sous direction</th>
                        <th>Service</th>
                        <th>Date de création</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                @foreach($affectations as $affectation)
                    <tbody>
                        <td>{{$affectation->user->nom}}</td>
                        <td>{{$affectation->bien->marque}}</td>
                        <td>{{$affectation->user->direction}}</td>
                        <td>{{$affectation->user->sous_direction}}</td>
                        <td>{{$affectation->user->service}}</td>
                        <td>{{$affectation->created_at}}</td>
                        <td>
                            <div class="d-flex gap-2 w-100 justify-content-end">
                                <a href="{{route('admin.affectations.edit', $affectation)}}" class="btn btn-primary">Editer</a>
                                <form action="{{route('admin.affectations.destroy', $affectation)}}" method="POST">
                                    @csrf 
                                    @method('delete')
                                    <button class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tbody>
                @endforeach
            </table>
        </div>
    </div>
@endsection
