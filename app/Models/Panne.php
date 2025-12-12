<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Panne extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'date_signalement',
        'bien_id',
        'type_id',
        'consultant_id',
        'etat',
        'affectation_id'
    ];

    public function bien(): BelongsTo {
        return $this->belongsTo(CreateBiens::class);
    }

    public function typebien(): BelongsTo {
        return $this->belongsTo(TypeBien::class, 'type_id');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(CreateUsers::class);
    }

    public function intervention():HasOne {
        return $this->hasOne(Intervention::class);
    }

    public function affectation(): BelongsTo {
        return $this->belongsTo(Affectation::class, 'affectation_id');
    }

}
