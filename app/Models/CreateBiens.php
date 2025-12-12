<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class CreateBiens extends Model
{
    use HasFactory;

    protected $fillable = [
        'marque',
        'modele',
        'modele_ram',
        'num_serie',
        'type_bien_id',
        'type_biens',
        'capacite_ram',
        'annee',
        'taille',
        'clavier',
        'quantite',
        'couleur_imp',
        'type_disque_dur',
        'type_licence_w',
        'multifonction'
    ];

    public function affectations(): HasMany {
        return $this->hasMany(Affectation::class);
    }

    public function panne(): HasMany {
        return $this->hasMany(Panne::class);
    }

    public function typebien(): BelongsTo {
        return $this->belongsTo(TypeBien::class, 'type_bien_id');
    }

    public function intervention():HasMany {
        return $this->hasMany(Intervention::class);
    }
}
