<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = ['description_summ','patient_id'];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    protected $casts = [
        'created_at' => 'unsignedBigInteger',
        'updated_at' => 'unsignedBigInteger',
    ];

}
