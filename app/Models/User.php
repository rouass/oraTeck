<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name','last_name','email','password','date_of_birth','phone_number'
    ];

    protected $casts = [
        'date_of_birth' => 'timestamp',
        'email_verified_at' => 'timestamp',
        'password' => 'hashed',
        'created_at' => 'unsignedBigInteger',
        'updated_at' => 'unsignedBigInteger',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function medecin(): HasOne
    {
        return $this->hasOne(Doctor::class);
    }

    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    public function assistant(): HasOne
    {
        return $this->hasOne(Assistant::class);
    }

    public function profil()
    {
        return match ($this->role) {
            'medecin' => $this->medecin,
            'patient' => $this->patient,
            'assistant' => $this->assistant,
            default => null
        };
    }

}
