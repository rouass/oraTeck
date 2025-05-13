<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;

class Doctor extends Model
{
    protected $fillable = ['speciality', 'user_id'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function departments()
    {
        return $this->belongsToMany(Department::class)
            ->using(DepartmentDoctor::class)
            ->withPivot('is_active')
            ->withTimestamps();
    }
    
    public function workingDays()
    {
        return $this->hasMany(DoctorDepartmentWorkingDay::class);
    }
    
    public function getDepartmentWorkingDays(string $departmentId)
    {
        return $this->workingDays()->where('department_id', $departmentId)->pluck('day')->toArray();
    }
    
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
    
    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'doctor_patient')
            ->withPivot(['is_active']);
    }
    
    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class);
    }
    
    public function hasAccessToPatient($patientId)
    {
        return $this->patients()
            ->where('patient_id', $patientId)
            ->where('is_active', true)
            ->exists();
    }
    
    public function getUserEmail(): string
    {
        return $this->user->getEmail();
    }
    
    public function getId(): string
    {
        return (string) $this->getAttribute('id');
    }
    
    public function getSpeciality(): string
    {
        return $this->getAttribute('speciality');
    }
    
    public function getUserId(): string
    {
        return (string) $this->getAttribute('user_id');
    }
    
    public function setSpeciality(string $speciality): self
    {
        $this->setAttribute('speciality', $speciality);
        return $this;
    }
    
    public function setUserId(string $userId): self
    {
        $this->setAttribute('user_id', $userId);
        return $this;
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
                $q->orWhereHas('user', function ($q) use ($search) {
                    $q->where('first_name', 'LIKE', "%{$search}%")
                      ->orWhere('last_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                })
                ->orWhere('speciality', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }
    
    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder
    {
        return $query->orderBy($sortField, $sortDirection);
    }
}