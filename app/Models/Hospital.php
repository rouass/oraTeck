<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;

class Hospital extends Model
{
    protected $fillable = [
        'name', 
        'address', 
        'city',
        'state',
        'postal_code',
        'country',
        'email',
        'phone_number',
        'website',
        'bed_capacity',
    ];

    protected $casts = [
        'bed_capacity' => 'integer',
    ];

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'hospital_patient')
            ->using(HospitalPatient::class)
            ->withTimestamps();
    }

    public function doctors()
    {
        return $this->hasManyThrough(Doctor::class, Department::class);
    }

    public function departments()
    {
        return $this->hasManyThrough(Department::class, Block::class);
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setAddress(string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function setCity(string $city): self
    {
        $this->city = $city;
        return $this;
    }

    public function setState(string $state): self
    {
        $this->state = $state;
        return $this;
    }

    public function setPostalCode(string $postalCode): self
    {
        $this->postal_code = $postalCode;
        return $this;
    }

    public function setCountry(string $country): self
    {
        $this->country = $country;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setPhoneNumber(?string $phoneNumber): self
    {
        $this->phone_number = $phoneNumber;
        return $this;
    }

    public function setWebsite(?string $website): self
    {
        $this->website = $website;
        return $this;
    }

    public function setBedCapacity(int $bedCapacity): self
    {
        $this->bed_capacity = $bedCapacity;
        return $this;
    }

    public function setHospitalType(string $hospitalType): self
    {
        $this->hospital_type = $hospitalType;
        return $this;
    }

    public function getFullAddress(): string
    {
        return "{$this->address}, {$this->city}, {$this->state} {$this->postal_code}, {$this->country}";
    }


    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%")
                  ->orWhere('city', 'LIKE', "%{$search}%")
                  ->orWhere('state', 'LIKE', "%{$search}%")
                  ->orWhere('country', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone_number', 'LIKE', "%{$search}%");
            });
        }
        
        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {
        return $query->orderBy($sortField, $sortDirection);
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('hospital_type', $type);
    }

    public function scopeByCountry(Builder $query, string $country): Builder
    {
        return $query->where('country', $country);
    }

    public function scopeByState(Builder $query, string $state): Builder
    {
        return $query->where('state', $state);
    }

    public function scopeByCity(Builder $query, string $city): Builder
    {
        return $query->where('city', $city);
    }

    public function scopeMinBedCapacity(Builder $query, int $capacity): Builder
    {
        return $query->where('bed_capacity', '>=', $capacity);
    }

    public function isPatientRegistered($patientId)
    {
        return $this->patients()->where('patient_id', $patientId)->exists();
    }

    public function registerPatient($patientId)
    {
        if (!$this->isPatientRegistered($patientId)) {
            $this->patients()->attach($patientId);
        }
        
        return $this;
    }

    protected $dateFormat = 'U';
        
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}