<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Assistant extends Model
{
    protected $fillable = ['user_id', 'department_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }

    public function setDepartmentId(int $departmentId): self
    {
        $this->attributes['department_id'] = $departmentId;
        return $this;
    }

    public function getUserEmail(): ?string
    {
        return $this->user->email;
    }

}
