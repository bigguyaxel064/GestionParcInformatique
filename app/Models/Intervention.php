<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_id',
        'bien_id',
        'panne_id'
    ];

    public function typebien(): BelongsTo {
        return $this->belongsTo(TypeBien::class, 'type_id');
    }

    public function bien(): BelongsTo {
        return $this->belongsTo(CreateBiens::class, 'bien_id');
    }

    public function panne(): BelongsTo {
        return $this->belongsTo(Panne::class);
    }
}
