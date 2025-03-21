<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class Hospital extends Model
{
    protected $fillable = ['name', 'address', 'email'];

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setAddress(string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }
    
    protected $casts = [
        'created_at' => 'integer',
        'updated_at' => 'integer',
    ];

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {   
        return $query->orderBy($sortField, $sortDirection);
    }

    public $timestamps = true;
    
    public function fromDateTime($value)
    {
        return $value ? strtotime($value) : null;
    }

}