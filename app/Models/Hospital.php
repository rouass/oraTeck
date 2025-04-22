<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;

class Hospital extends Model {
    protected $fillable = ['name', 'address', 'email'];

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'hospital_patient')
            ->withPivot(['registered_at'])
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

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {
        return $query->orderBy($sortField, $sortDirection);
    }

    public function isPatientRegistered($patientId)
    {
        return $this->patients()->where('patient_id', $patientId)->exists();
    }

    public function registerPatient($patientId)
    {
        if (!$this->isPatientRegistered($patientId)) {
            $this->patients()->attach($patientId, [
                'registered_at' => now()
            ]);
        }
        
        return $this;
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}