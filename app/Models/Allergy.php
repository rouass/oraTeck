<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Allergy extends Model
{
    use HasFactory;

    protected $fillable = ['name' , 'severity' , 'document_path'];

    public function patients()
    {
        return $this->belongsToMany(Patient::class);
    }

    protected $casts = [
        'created_at' => 'bigInteger',
        'updated_at' => 'bigInteger',
    ];
    public $timestamps = false;

}
