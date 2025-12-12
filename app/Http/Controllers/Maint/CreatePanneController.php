<?php

namespace App\Http\Controllers\Maint;

use App\Http\Controllers\Controller;
use App\Http\Requests\PanneRequest;
use App\Models\CreateBiens;
use App\Models\Panne;
use App\Models\TypeBien;
use Illuminate\Http\Request;

class CreatePanneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('maintenancier.panne.index', [
            'pannes'=> Panne::orderBy('created_at', 'desc')->paginate(15)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $panne = new Panne();
        $type_biens = TypeBien::all();
        return view('maintenancier.panne.form', [
            'panne'=> $panne,
            'biens'=> CreateBiens::all(),
            'type_biens'=> $type_biens
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PanneRequest $request)
    {
        $panne = Panne::create($request->validated());
        return to_route('maintenancier.panne.index')->with('success', 'Panne signalé.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Panne $panne)
    {
        $type_biens = TypeBien::all();
        return view('maintenancier.panne.form', [
            'panne'=> $panne,
            'biens'=> CreateBiens::all(),
            'type_biens'=> $type_biens
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PanneRequest $request, Panne $panne)
    {
        $panne->update($request->validated());
        return to_route('maintenancier.panne.index')->with('success', 'Signalement de panne mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Panne $panne)
    {
        $panne->delete();
        return to_route('maintenancier.panne.index')->with('success', 'Panne réglée.');
    }
}
