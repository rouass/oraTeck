<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Passport\HasApiTokens;


class User extends Authenticatable
{
    use HasFactory, Notifiable,  HasApiTokens;

    protected $fillable = [
        'first_name','last_name','email','password','date_of_birth','phone_number' , 'role','status'
    ];

    protected $casts = [
        'password' => 'hashed',
        'created_at' => 'integer',
        'updated_at' => 'integer',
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

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }

    public function profile()
    {
        return match ($this->role) {
            'medecin' => $this->medecin,
            'patient' => $this->patient,
            'assistant' => $this->assistant,
            'admin' => $this->admin,
            default => null
        };
    }


    public $timestamps = true;
    
    public function fromDateTime($value)
    {
        return $value ? strtotime($value) : null;
    }


}