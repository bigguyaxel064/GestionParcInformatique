<?php

namespace App\Http\Controllers\Maint;

use App\Http\Controllers\Controller;
use App\Models\Affectation;
use App\Models\CreateBiens;
use App\Models\CreateUsers;
use Illuminate\Http\Request;

class AffectationsMaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $affectations = Affectation::with(['user', 'bien'])->get();
        return view('maintenancier.affectations.index', compact('affectations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        $biens = CreateBiens::all();
        $users = CreateUsers::all();
        $affectation = new Affectation();
        return view('maintenancier.affectations.form', compact('users', 'biens', 'affectation'));
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request) {
        $request->validate([
            'user_id'=> 'required|exists:create_users,id',
            'bien_id'=> 'required|exists:create_biens,id'
        ]);

        $affectation = Affectation::create($request->all());
        return to_route('maintenancier.affectations.index')->with('success', 'Affecter avec succès.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id) {
        $affectation = Affectation::findOrFail($id);
        $biens = CreateBiens::all();
        $users = CreateUsers::all();
        return view('maintenancier.affectations.form', compact(['affectation', 'users', 'biens']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $request->validate([
            'user_id'=> 'required|exists:create_users,id',
            'bien_id'=> 'required|exists:create_biens,id'
        ]);

        $affectation = Affectation::findOrFail($id);
        $affectation->update($request->all());
        
        return to_route('maintenancier.affectations.index')->with('success', 'Affectation modifiée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $affectation = Affectation::findOrFail($id);
        $affectation->delete();
        return to_route('maintenancier.affectations.index')->with('sucess', 'Affectation supprimée.');
    }
}
