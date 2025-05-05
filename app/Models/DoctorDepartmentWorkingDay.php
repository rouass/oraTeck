<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class DoctorDepartmentWorkingDay extends Model {
    protected $fillable = ['doctor_id', 'department_id', 'day', 'start_time', 'end_time'];
    
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
 
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    
    public function departmentDoctor()
    {
        return $this->belongsTo(DepartmentDoctor::class, ['doctor_id', 'department_id'], ['doctor_id', 'department_id']);
    }
    
    public function getDoctorId(): string
    {
        return (string) $this->getAttribute('doctor_id');
    }
    
    public function getDepartmentId(): string
    {
        return (string) $this->getAttribute('department_id');
    }
    
    public function getDay(): int
    {
        return (int) $this->getAttribute('day');
    }
    
    public function setDay(int $day): self
    {
        $this->setAttribute('day', $day);
        return $this;
    }
    
    public function getStartTime(): ?string
    {
        return $this->getAttribute('start_time');
    }
    
    public function setStartTime(?string $startTime): self
    {
        $this->setAttribute('start_time', $startTime);
        return $this;
    }
    
    public function getEndTime(): ?string
    {
        return $this->getAttribute('end_time');
    }
    
    public function setEndTime(?string $endTime): self
    {
        $this->setAttribute('end_time', $endTime);
        return $this;
    }
    
    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}