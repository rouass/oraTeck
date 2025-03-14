<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInvitation extends Model
{
    protected $fillable = [
        'email', 'token', 'expires_at', 'status', 'invitation_type'
    ];

    public $timestamps = true;

    protected $casts = [
        'created_at' => 'integer',
        'updated_at' => 'integer',
        'expires_at' => 'integer'
    ];
    
    public function fromDateTime($value)
    {
        return $value ? strtotime($value) : null;
    }

}