<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom'
    ];

    public function affectations(): HasMany {
        return $this->hasMany(Affectation::class);
    }

    public function direction(): BelongsTo {
        return $this->belongsTo(Direction::class);
    }

    public function sous_direction(): BelongsTo {
        return $this->belongsTo(Affectation::class);
    }
}
