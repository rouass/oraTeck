<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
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
        'created_at' => 'integer',
        'updated_at' => 'integer',
    ];
    
    public $timestamps = true;

    public function fromDateTime($value)
    {
        return $value ? strtotime($value) : null;
    }
}
