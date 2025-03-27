<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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
            ->withPivot('is_active');
    }
    
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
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
}