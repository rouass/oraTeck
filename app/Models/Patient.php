<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
class Patient extends Model
{
    protected $fillable = ['user_id','gender', 'blood_group','medical_record_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'id','medical_record_id');
    }

    public function allergies()
    {
        return $this->belongsToMany(Allergy::class, 'allergy_patient')->withPivot(['document_path']);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('gender', 'LIKE', "%{$search}%")
                  ->orWhere('blood_group', 'LIKE', "%{$search}%");
                  
                $q->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('first_name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%");
                });
            });
        }
        
        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {   
        return $query->orderBy($sortField, $sortDirection);
    }

    public function getId()
    {
        return $this->attributes['id'];
    }
    
    public function setId($value)
    {
        $this->attributes['id'] = $value;
    }
    
    public function getUserId()
    {
        return $this->attributes['user_id'];
    }
    
    public function setUserId($value)
    {
        $this->attributes['user_id'] = $value;
    }
    
    public function getGender()
    {
        return $this->attributes['gender'];
    }
    
    public function setGender($value)
    {
        $this->attributes['gender'] = $value;
    }
    
    public function getBloodGroup()
    {
        return $this->attributes['blood_group'];
    }
    
    public function setBloodGroup($value)
    {
        $this->attributes['blood_group'] = $value;
    }
    
    public function getMedicalRecordId()
    {
        return $this->attributes['medical_record_id'];
    }
    
    public function setMedicalRecordId($value)
    {
        $this->attributes['medical_record_id'] = $value;
    }

}