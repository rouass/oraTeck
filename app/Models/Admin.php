<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
    use HasFactory;

    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    protected $casts = [
        'created_at' => 'integer',
        'updated_at' => 'integer',
    ];

    public $timestamps = false;

}
