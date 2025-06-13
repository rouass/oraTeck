<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;

class Block extends Model
{
    protected $fillable = ['name', 'hospital_id', 'floor_number', 'capacity'];

    protected $casts = [
        'floor_number' => 'integer',
        'capacity' => 'integer',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setFloorNumber(?int $floor_number): self
    {
        $this->floor_number = $floor_number;
        return $this;
    }

    public function setCapacity(?int $capacity): self
    {
        $this->capacity = $capacity;
        return $this;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('floor_number', 'LIKE', "%{$search}%")
                  ->orWhere('capacity', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {
        return $query->orderBy($sortField, $sortDirection);
    }

    public function setHospitalId(int $hospital_id): self
    {
        $this->hospital_id = $hospital_id;
        return $this;
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}