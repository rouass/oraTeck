<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use DateTimeInterface;

class DepartmentDoctor extends Pivot  
{
    protected $fillable = ['doctor_id', 'department_id', 'is_active'];
    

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

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}