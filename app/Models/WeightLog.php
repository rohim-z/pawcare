<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeightLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id',
        'weight',
        'recorded_date',
        'notes',
    ];

    protected $casts = [
        'recorded_date' => 'date',
        'weight' => 'decimal:2',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}