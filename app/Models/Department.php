<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    protected $fillable = ['name', 'block_id'];
    use SoftDeletes;
    
    public function block()
    {
        return $this->belongsTo(Block::class);
    }
    
    public function assistants()
    {
        return $this->hasMany(Assistant::class);
    }
    
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    
    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'department_doctor')
            ->using(DepartmentDoctor::class)
            ->withPivot('is_active')
            ->wherePivot('deleted_at', null);
    }
    
    public function workingDays()
    {
        return $this->hasMany(DoctorDepartmentWorkingDay::class);
    }
    
    public function getDoctorWorkingDays(string $doctorId)
    {
        return $this->workingDays()->where('doctor_id', $doctorId)->pluck('day')->toArray();
    }
    
    public function patients()
    {
        return $this->belongsToMany(Patient::class)
            ->using(DepartmentPatient::class)
            ->withTimestamps();
    }
    
    public function getId(): string
    {
        return (string) $this->getAttribute('id');
    }
    
    public function getName(): string
    {
        return $this->getAttribute('name');
    }
    
    public function getBlockId(): string
    {
        return (string) $this->getAttribute('block_id');
    }
    
    public function setName(string $name): self
    {
        $this->setAttribute('name', $name);
        return $this;
    }
    
    public function setBlockId(string $blockId): self
    {
        $this->setAttribute('block_id', $blockId);
        return $this;
    }
    
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('name', 'LIKE', "%{$search}%");
            });
        }
        
        return $query;
    }
    
    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder
    {
        return $query->orderBy($sortField, $sortDirection);
    }
    
    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}