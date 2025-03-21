<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInvitation extends Model
{
    protected $fillable = [
        'email', 'token', 'expires_at', 'status', 'invitation_type'
    ];

    public $timestamps = true;

    protected $casts = [
        'created_at' => 'integer',
        'updated_at' => 'integer',
        'expires_at' => 'integer'
    ];
    
    public function fromDateTime($value)
    {
        return $value ? strtotime($value) : null;
    }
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

}