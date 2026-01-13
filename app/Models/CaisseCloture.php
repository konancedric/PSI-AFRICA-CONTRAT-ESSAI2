<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaisseCloture extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_cloture',
        'total_entrees',
        'total_sorties',
        'solde',
        'nb_entrees',
        'nb_sorties',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'date_cloture' => 'date',
        'total_entrees' => 'decimal:2',
        'total_sorties' => 'decimal:2',
        'solde' => 'decimal:2',
        'nb_entrees' => 'integer',
        'nb_sorties' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'name');
    }
}
