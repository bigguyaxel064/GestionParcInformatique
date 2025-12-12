<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Direction extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom'
    ];

    public function affectations(): HasMany {
        return $this->hasMany(Affectation::class);
    }

    public function sous_direction(): BelongsTo {
        return $this->belongsTo(Sous_direction::class);
    }

    public function service(): BelongsTo {
        return $this->belongsTo(Service::class);
    }
}
