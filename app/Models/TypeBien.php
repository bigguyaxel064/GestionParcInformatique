<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeBien extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'nombre'
    ];

    public function biens(): HasMany {
        return $this->hasMany(CreateBiens::class);
    }

    public function panne(): HasMany {
        return $this->hasMany(Panne::class);
    }

    public function intervention():HasMany {
        return $this->hasMany(Intervention::class);
    }
}
