<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    protected $casts = [
        'created_at' => 'integer',
        'updated_at' => 'integer',
    ];

    public $timestamps = true;
    
    public function fromDateTime($value)
    {
        return $value ? strtotime($value) : null;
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
