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
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable {

    use SoftDeletes;
    use HasFactory, Notifiable, HasApiTokens;

    const ROLE_ADMIN = 1;
    const ROLE_CHIEF_DOCTOR = 2;
    const ROLE_DOCTOR = 3;
    const ROLE_ASSISTANT = 4;
    const ROLE_PATIENT = 5;

    protected $fillable = ['first_name','last_name','email','password','date_of_birth','phone_number','role','cin_document','contract_document','contract_type','cin_document_url','contract_document_url'];
    protected $casts = [
        'password' => 'hashed',
        'role' => 'integer',
        'contract_type' => 'integer'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'cin_document_url',
        'contract_document_url',
    ];
    public function doctor()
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
        return match ((int)$this->role) {
            self::ROLE_DOCTOR => $this->doctor,
            self::ROLE_PATIENT => $this->patient,
            self::ROLE_ASSISTANT => $this->assistant,
            self::ROLE_ADMIN => $this->admin,
            self::ROLE_CHIEF_DOCTOR => $this->chiefDoctor,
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
    
    public function setPassword(string $password): self
    {
        $this->attributes['password'] = Hash::make($password);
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
    
    public function getRole(): int
    {
        return (int)$this->attributes['role'];
    }
    
    public function setRole(int $role): self
    {
        $this->attributes['role'] = $role;
        return $this;
    }
    
    public function getFullName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    
    public function getCinDocumentUrlAttribute(): ?string
    {
        return $this->cin_document ? Storage::disk('private')->url($this->cin_document) : null;
    }

    public function getContractDocumentUrlAttribute(): ?string
    {
        return $this->contract_document ? Storage::disk('private')->url($this->contract_document) : null;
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

    public function scheduledNotifications(): HasMany
    {
        return $this->hasMany(ScheduledNotification::class);
    }

    public function notificationPreferences(): HasMany
    {
        return $this->hasMany(UserNotificationPreference::class);
    }

    public function getNotificationPreference(string $notificationType): ?UserNotificationPreference
    {
        return $this->notificationPreferences()
            ->whereHas('notificationType', function ($query) use ($notificationType) {
                $query->where('name', $notificationType);
            })
            ->first();
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {   
        return $query->orderBy($sortField, $sortDirection);
    }


}