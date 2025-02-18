<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'email'];

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    protected $casts = [
        'created_at' => 'unsignedBigInteger',
        'updated_at' => 'unsignedBigInteger',
    ];

}
