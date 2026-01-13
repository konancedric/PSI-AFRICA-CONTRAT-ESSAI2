<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaisseEntree extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'ref',
        'nom',
        'prenoms',
        'nature',
        'montant',
        'mode_paiement',
        'is_document',
        'tiers_nom',
        'montant_verse_tiers',
        'marge',
        'created_by'
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'decimal:2',
        'montant_verse_tiers' => 'decimal:2',
        'marge' => 'decimal:2',
        'is_document' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'name');
    }
}
