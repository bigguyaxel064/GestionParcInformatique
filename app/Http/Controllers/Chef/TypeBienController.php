<?php

namespace App\Http\Controllers\Chef;

use App\Http\Controllers\Controller;
use App\Http\Requests\TybienRequest;
use App\Models\CreateBiens;
use App\Models\TypeBien;
use Barryvdh\DomPDF\Facade\PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Mockery\Matcher\Type;

class TypeBienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('chef.bons.index', [
            'type_biens'=> TypeBien::orderBy('created_at', 'desc')->paginate(5)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $type_bien = new TypeBien();
        return view('chef.bons.form', [
            'type_bien'=> $type_bien
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TybienRequest $request)
    {
        $type_bien = TypeBien::create($request->validated());
        return to_route('chef.bons.index')->with('success', 'Bien ajouté');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TypeBien $type_bien)
    {
        return view('chef.bons.form', [
            'type_bien'=> $type_bien
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TybienRequest $request, TypeBien $type_bien)
    {
    $type_bien->update($request->validated());
    return to_route('chef.bons.index')->with('success', 'Bien modifié.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TypeBien $type_bien)
    {
    $type_bien->delete();
    return to_route('chef.bons.index')->with('success', 'Bien supprimé.');
    }

    public function validatepdf(Request $request)
{
    $type_biens = TypeBien::all();
    $date = now();
    $filePath = 'BonValidé' .$date->format('YmdHis') .'.pdf';
    $directory = public_path('pdfs');
  
    if (!File::exists($directory)) {
        File::makeDirectory($directory, 0755, true);
    }
    
    $pdf = Pdf::loadView('chef.bons.pdf', [
        'type_biens' => $type_biens,
        'date' => $date,
        'filePath' => $filePath, 
    ]);

    $fileFullPath = $directory . '/' . $filePath;
    $pdf->save($fileFullPath);

    
    return response()->download($fileFullPath);
}

}
