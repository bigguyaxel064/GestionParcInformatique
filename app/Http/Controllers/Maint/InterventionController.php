<?php

namespace App\Http\Controllers\Maint;

use App\Http\Controllers\Controller;
use App\Http\Requests\InterventionRequest;
use App\Models\CreateBiens;
use App\Models\Intervention;
use App\Models\Panne;
use App\Models\TypeBien;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('maintenancier.int.index', [
            'interventions'=> Intervention::orderBy('created_at', 'desc')->paginate(5),
            'pannes'=> Panne::where('etat', '=', '0')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    
     public function create() {
        $intervention = new Intervention();
        $biens = CreateBiens::all();
        $type_biens = TypeBien::all();
        $pannes = Panne::where('etat', 0)->get();
        return view('maintenancier.int.form', [
            'intervention'=> $intervention,
            'biens'=> $biens,
            'type_biens'=> $type_biens,
            'pannes'=> $pannes
        ]);
     }

     public function store(Request $request) {
        $request->validate([
            'type_id'=> 'required|exists:type_biens,id',
            'bien_id'=> 'required|exists:create_biens,id',
            'panne_id'=> 'required|exists:pannes,id'
        ]);

        $intervention = Intervention::create($request->only('type_id', 'bien_id', 'panne_id'));

        if($request->has('panne_id')){
            $panne = Panne::findOrFail($request->input('panne_id'));
            if($panne) {
                $panne->update(['etat'=> $request->input('etat', 0)]);
            }
        }

        return to_route('maintenancier.intervention.index')->with('success', 'Intervention avec succès.');
     }

    /**
     * Show the form for editing the specified resource.
     */


     public function edit(Intervention $intervention){
        $type_biens = TypeBien::all();
        $biens = CreateBiens::all();
        $pannes = Panne::where('etat', 0)->orWhere('id', $intervention->panne_id)->get();
        return view('maintenancier.int.form', [
            'intervention' => $intervention,
            'type_biens' => $type_biens,
            'biens' => $biens,
            'pannes' => $pannes,
        ]);
    }

    public function update(Request $request, Intervention $intervention) {
        $request->validate([
            'type_id'=> 'required|exists:type_biens,id',
            'bien_id'=> 'required|exists:create_biens,id',
            'panne_id'=> 'required|exists:pannes,id'
        ]);

        $intervention->update($request->only('type_id', 'bien_id', 'panne_id'));

        if($request->has('panne_id')){
            $panne = Panne::findOrFail($request->input('panne_id'));
            if($panne) {
                $panne->update(['etat' => $request->input('etat', 0)]);
            }
        }

        return to_route('maintenancier.intervention.index')->with('success', 'Intervention enregistrée avec succès.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Intervention $intervention)
    {
        $intervention->delete();
        return to_route('maintenancier.intervention.index')->with('success', 'Intervenu.');
    }
}
