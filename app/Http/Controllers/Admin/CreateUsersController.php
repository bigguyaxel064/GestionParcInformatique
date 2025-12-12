<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUsersRequest;
use App\Models\CreateBiens;
use App\Models\CreateUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CreateUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.users.index', [
            'users'=> CreateUsers::orderBy('created_at', 'desc')->paginate(10)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = new CreateUsers();
        return view('admin.users.form', [
            'user'=> $user
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateUsersRequest $request)
    {
        $user = CreateUsers::create($request->validated());
        return to_route('admin.user.index')->with('success', 'Vous avez bien ajouté un utilisateur.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CreateUsers $user)
    {
        return view('admin.users.form', [
            'user'=> $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreateUsersRequest $request, CreateUsers $user)
    {
        $user->update($request->validated());
        return to_route('admin.user.index')->with('success', 'Vous avez bien modifier les informations de l\'utilisateur.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CreateUsers $user)
    {
        $user->delete();
        return to_route('admin.user.index')->with('success', 'L\'utilisateur a bien été supprimer.');
        
    }
}
