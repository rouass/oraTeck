<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;

class DepartmentDoctor extends Pivot 
{
    protected $fillable = ['doctor_id', 'department_id', 'is_active'];
    
    use SoftDeletes;
    protected $foreignKey = 'doctor_id';
    protected $relatedKey = 'department_id';
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function getDoctorId(): string
    {
        return (string) $this->getAttribute('doctor_id');
    }

    public function getDepartmentId(): string
    {
        return (string) $this->getAttribute('department_id');
    }

    public function getIsActive(): bool
    {
        return (bool) $this->getAttribute('is_active');
    }

    public function setIsActive(bool $isActive): self
    {
        $this->setAttribute('is_active', $isActive);
        return $this;
    }
    public function softDeleteDepartment(): self
    {
        $this->setAttribute('is_active', false);
        $this->save();
        
        $this->delete();
        
        return $this;
    }

    public function restoreDepartment()
    {
        $this->restore();
        $this->is_active = true;
        $this->save();
        return $this;
    }

    public function scopeWithoutTrashed($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeWithTrashed($query)
    {
        return $query;
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}

