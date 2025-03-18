<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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

    public function scopeApplySearch($query, $searchTerm)
    {
        return $query->when($searchTerm, function($q) use ($searchTerm) {
            $q->where(function($query) use ($searchTerm) {
                $query->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('address', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        });
    }

    public function scopeApplySorting($query, $sortField, $sortDirection)
    {
        $allowedFields = ['name', 'address', 'email', 'created_at', 'updated_at'];
        return $query->when(in_array($sortField, $allowedFields), 
            fn($q) => $q->orderBy($sortField, $sortDirection ?? 'asc')
        );
    }
    public $timestamps = true;
    
    public function fromDateTime($value)
    {
        return $value ? strtotime($value) : null;
    }

}