<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sous_direction extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom'
    ];

    public function affectations(): HasMany {
        return $this->hasMany(Affectation::class);
    }

    public function direction(): HasMany {
        return $this->hasMany(Direction::class);
    }

    public function service(): HasMany {
        return $this->hasMany(Service::class);
    }
}
