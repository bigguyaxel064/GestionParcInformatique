<?php

namespace App\Http\Controllers\Consul;

use App\Http\Controllers\Controller;
use App\Http\Requests\PanneRequest;
use App\Models\Affectation;
use App\Models\CreateBiens;
use App\Models\CreateUsers;
use App\Models\Intervention;
use App\Models\Panne;
use App\Models\TypeBien;
use Illuminate\Http\Request;

class ConsController extends Controller
{
    // app/Http/Controllers/Consul/ConsController.php

public function index() {
    $affectations = Affectation::with('panne.intervention', 'bien.typebien')->get();
    return view('consultant.affectations', [
        'affectations' => $affectations,
    ]);
}


    public function panne() {
        $panne = new Panne();
        $biens = CreateBiens::all();
        $type_biens = TypeBien::all();
        $affectations = Affectation::all();
        return view('consultant.form', [
            'panne'=> $panne,
            'biens'=> $biens,
            'type_biens'=> $type_biens,
            'affectations'=> $affectations
        ]);
    }

    public function dopanne(PanneRequest $request) 
    {
        $panne = Panne::create($request->validated());
        return to_route('consultant.affectations')->with('success', 'Problème signalé.');
    }
}
