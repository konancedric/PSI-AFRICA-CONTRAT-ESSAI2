<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaisseSortie extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'ref',
        'nature',
        'fournisseur',
        'montant',
        'created_by'
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'name');
    }
}
