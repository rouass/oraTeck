<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Department extends Model
{
    protected $fillable = ['name', 'block_id'];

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
        return $this->belongsToMany(Doctor::class, 'department_doctor');
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }

}