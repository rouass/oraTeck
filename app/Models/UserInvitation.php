<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInvitation extends Model
{       
    use SoftDeletes;

    protected $fillable = [
        'email', 'token', 'expires_at', 'status', 'invitation_type'
    ];

    public function getEmail(): string
    {
        return $this->attributes['email'] ;
    }

    public function setEmail(string $email): self
    {
        $this->attributes['email'] = $email;
        return $this;
    }

    public function getToken(): string
    {
        return $this->attributes['token'] ;
    }

    public function setToken(string $token): self
    {
        $this->attributes['token'] = $token;
        return $this;
    }

    public function getExpiresAt(): int
    {
        return $this->attributes['expires_at'] ;
    }

    public function setExpiresAt(int $expiresAt): self
    {
        $this->attributes['expires_at'] = $expiresAt;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->attributes['status'] ;
    }

    public function setStatus(string $status): self
    {
        $this->attributes['status'] = $status;
        return $this;
    }

    public function getInvitationType(): string
    {
        return $this->attributes['invitation_type'];
    }

    public function setInvitationType(string $invitationType): self
    {
        $this->attributes['invitation_type'] = $invitationType;
        return $this;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('token', 'LIKE', "%{$search}%")
                  ->orWhere('invitation_type', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {   
        return $query->orderBy($sortField, $sortDirection);
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }

    public function scopeWithoutTrashed($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeWithTrashed($query)
    {
        return $query;
    }

}