<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Block extends Model
{
    protected $fillable = ['name', 'hospital_id'];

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

    public function setHospitalId(int $hospital_id): self
    {
        $this->hospital_id = $hospital_id;
        return $this;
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
}
