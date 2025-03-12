<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = ['name', 'address', 'email'];

    public function blocks()
    {
        return $this->hasMany(Block::class);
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