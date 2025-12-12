<?php

namespace App\Http\Controllers\Maint;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateBiensRequest;
use App\Models\CreateBiens;
use App\Models\Panne;
use App\Models\TypeBien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CreateBiensControllerM extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('maintenancier.biens.index', [
            'biens'=> CreateBiens::orderBy('created_at', 'desc')->paginate(25),
            'type_biens'=> TypeBien::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bien = new CreateBiens();
        $type_biens = TypeBien::all();
        return view('maintenancier.biens.form', [
            'bien'=> $bien,
            'type_biens'=> $type_biens
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateBiensRequest $request)
    {
        $bien = CreateBiens::create($request->validated());
        return to_route('maintenancier.biens.index')->with('success', 'Le bien a bien été ajouté.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CreateBiens $bien)
    {
        $type_biens = TypeBien::all();
        return view('maintenancier.biens.form', [
            'bien'=> $bien,
            'type_biens'=> $type_biens
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreateBiensRequest $request, CreateBiens $bien)
    {
        $bien->update($request->validated());
        return to_route('maintenancier.biens.index')->with('success', 'Le bien a bien été modifié.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CreateBiens $bien)
    {
        $bien->delete();
        return to_route('maintenancier.biens.index')->with('success', 'Le bien a bien été supprimé.');
    }
}
