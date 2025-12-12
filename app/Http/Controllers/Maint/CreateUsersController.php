<?php

namespace App\Http\Controllers\Maint;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUsersRequest;
use App\Models\CreateUsers;
use App\Models\User;
use Illuminate\Http\Request;

class CreateUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('maintenancier.users.index', [
            'users'=>CreateUsers::orderBy('created_at', 'desc')->paginate(25)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = new CreateUsers();
        return view('maintenancier.users.form', [
            'user'=> $user
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateUsersRequest $request)
    {
        $user = CreateUsers::create($request->validated());
        return to_route('maintenancier.user.index')->with('success', 'Vous avez bien enregistré un utilisateur.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CreateUsers $user)
    {
        return view('maintenancier.users.form', [
            'user'=> $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreateUsers $request, CreateUsers $user)
    {
        $user->update($request->validated());
        return to_route('maintenancier.user.index')->with('success', 'Vous avez bien modiier les informations d\'un utilisateur');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CreateUsers $user)
    {
        $user->delete();
        return to_route('maintenancier.user.index')->with('success', 'Vous avez bien supprimer un utilisateur');
    }
}
