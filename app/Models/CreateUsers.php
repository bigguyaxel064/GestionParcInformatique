<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreateUsers extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'email',
        'num_tel',
        'num_ip',
        'direction',
        'sous_direction',
        'service'
    ];

    public function affectations(): HasMany {
        return $this->hasMany(Affectation::class);
    }

    public function panne(): HasMany {
        return $this->hasMany(Panne::class);
    }

}
