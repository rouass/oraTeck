<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function prescriptions()
    {
        return $this->belongsToMany(Prescription::class)->withPivot('dosage', 'frequency', 'duration');
    }

    protected $casts = [
        'created_at' => 'unsignedBigInteger',
        'updated_at' => 'unsignedBigInteger',
    ];
}
