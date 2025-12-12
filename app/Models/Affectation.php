<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Affectation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bien_id'
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(CreateUsers::class, 'user_id');
    }

    public function bien(): BelongsTo {
        return $this->belongsTo(CreateBiens::class, 'bien_id');
    }

    public function panne(): HasOne {
        return $this->hasOne(Panne::class, 'bien_id', 'bien_id');
    }

    public function intervention():HasOne {
        return $this->hasOne(Intervention::class);
    }
}
