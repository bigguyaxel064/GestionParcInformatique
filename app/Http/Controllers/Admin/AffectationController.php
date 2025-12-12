<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AffectationsRequest;
use App\Models\Affectation;
use App\Models\CreateBiens;
use App\Models\CreateUsers;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    public function create() {
        $users = CreateUsers::all();
        $biens = CreateBiens::all();
        return view('admin.affectations.create', compact('users', 'biens'));
    }


    public function store(Request $request) {
        $request->validate([
            'user_id'=> 'required|exists:create_users,id',
            'bien_id'=> 'required|exists:create_biens,id'
        ]);

        Affectation::create($request->all());
        return to_route('admin.affectations.index')->with('success', 'affectation crée avec succès');
    }

    public function index() { 
        $affectations = Affectation::with(['user', 'bien'])->get();
        return view('admin.affectations.index', compact('affectations'));
    }

    public function edit($id)
    {
        $affectation = Affectation::findOrFail($id);
        $users = CreateUsers::all();
        $biens = CreateBiens::all();
        return view('admin.affectations.edit', compact('affectation', 'users', 'biens'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:create_users,id',
            'bien_id' => 'required|exists:create_biens,id',
        ]);

        $affectation = Affectation::findOrFail($id);
        $affectation->update($request->all());

        return redirect()->route('admin.affectations.index')->with('success', 'Affectation mise à jour avec succès.');
    }

    
    public function destroy($id)
    {
        $affectation = Affectation::findOrFail($id);
        $affectation->delete();

        return redirect()->route('admin.affectations.index')->with('success', 'Affectation supprimée');
    }
}
