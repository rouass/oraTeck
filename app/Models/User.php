<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Passport\HasApiTokens;
use DateTimeInterface;
use App\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'first_name','last_name','email','password','date_of_birth','phone_number' , 'role'
    ];

    protected $casts = [
        'password' => 'hashed',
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

    public function chiefDoctor(): HasOne
    {
        return $this->hasOne(ChiefDoctor::class);
    }

    public function profile()
    {
        return match ($this->role) {
            'medecin' => $this->medecin,
            'patient' => $this->patient,
            'assistant' => $this->assistant,
            'admin' => $this->admin,
            'chief_doctor' => $this->chiefDoctor,
            default => null
        };
    }

    public function getFirstName(): string
    {
        return $this->attributes['first_name'];
    }
    
    public function setFirstName(string $firstName): self
    {
        $this->attributes['first_name'] = $firstName;
        return $this;
    }
    
    public function getLastName(): string
    {
        return $this->attributes['last_name'];
    }
    
    public function setLastName(string $lastName): self
    {
        $this->attributes['last_name'] = $lastName;
        return $this;
    }
    
    public function getEmail(): string
    {
        return $this->email;
    }
    
    public function setEmail(string $email): self
    {
        $this->attributes['email'] = $email;
        return $this;
    }
    
    public function getDateOfBirth(): string
    {
        return $this->attributes['date_of_birth'];
    }
    
    public function setDateOfBirth(string $dob): self
    {
        $this->attributes['date_of_birth'] = $dob;
        return $this;
    }
    
    public function getPhoneNumber(): string
    {
        return $this->attributes['phone_number'];
    }
    
    public function setPhoneNumber(string $phone): self
    {
        $this->attributes['phone_number'] = $phone;
        return $this;
    }
    
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('password', 'LIKE', "%{$search}%")
                  ->orWhere('date_of_birth', 'LIKE', "%{$search}%")
                  ->orWhere('phone_number', 'LIKE', "%{$search}%")
                  ->orWhere('role', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {   
        return $query->orderBy($sortField, $sortDirection);
    }

}
