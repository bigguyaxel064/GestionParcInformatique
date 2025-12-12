<?php

namespace App\Http\Controllers\Maint;

use App\Http\Controllers\Controller;
use App\Models\Affectation;
use App\Models\CreateBiens;
use App\Models\CreateUsers;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;

class AffectationMcontroller extends Controller
{
    public function create() {
        $biens = CreateBiens::all();
        $users = CreateUsers::all();
        $affectation = new Affectation();
        return view('maintenancier.affectations.form', compact('users', 'biens', 'affectation'));
    }

    public function store(Request $request) {
        $request->validate([
            'user_id'=> 'required|exists:create_users,id',
            'bien_id'=> 'required|exists:create_biens,id'
        ]);

        $affectation = Affectation::create($request->all());
        return to_route('maintenancier.affectations.index')->with('success', 'Affecter avec succès.');
    }

    public function index() {
        $affectations = Affectation::with(['user', 'bien'])->get();
        return view('maintenancier.affectations.index', compact('affectations'));
    }

    public function edit($id) {
        $affectation = Affectation::findOrFail($id);
        $biens = CreateBiens::all();
        $users = CreateUsers::all();
        return view('maintenancier.affectations.form', compact(['affectation', 'users', 'biens']));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'user_id'=> 'required|exists:create_users,id',
            'bien_id'=> 'required|exists:create_biens,id'
        ]);

        $affectation = Affectation::findOrFail($id);
        $affectation->update($request->all());
        return to_route('maintenancier.affectations.index')->with('success', 'Modifier avec succès.');
    }

    public function destroy($id) {
        $affectation = Affectation::findOrFail($id);
        $affectation->delete();
        return to_route('maintenancier.affectations.index')->with('success', 'Bien supprimer');
    }
}