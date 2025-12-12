<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TypeBien;
use App\Models\CreateBiens;

class BienForm extends Component
{
    public $typesBienId;
    public $typesBiens;
    public $marque;
    public $modele;
    public $num_serie;


    public function mount() {
        $this->typesBiens = TypeBien::all();
    }

    public function render()
    {
        return view('livewire.bienform');
    }

    public function submit() {

        CreateBiens::create([
            'marque'=> $this->marque,
            'modele'=> $this->modele,
            'num_serie'=> $this->num_serie,
            'type_bien_id'=> $this->typesBienId
        ]);
    }
}
