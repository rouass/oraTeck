<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'hospital_id'];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    protected $casts = [
        'created_at' => 'unsignedBigInteger',
        'updated_at' => 'unsignedBigInteger',
    ];
}
