<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BonLivraison extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 
        'valide'
    ];

    public function biens(): HasMany {
        return $this->hasMany(CreateBiens::class);
    }
}
