<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Passport\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name','last_name','email','password','date_of_birth','phone_number'
    ];

    protected $casts = [
        'date_of_birth' => 'timestamp',
        'email_verified_at' => 'bigInteger',
        'two_factor_confirmed_at' => 'bigInteger',
        'password' => 'hashed',
        'created_at' => 'integer',
        'updated_at' => 'integer',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function medecin(): HasOne
    {
        return $this->hasOne(Doctor::class);
    }

    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    public function assistant(): HasOne
    {
        return $this->hasOne(Assistant::class);
    }
    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class);
    }
    public function profil()
    {
        return match ($this->role) {
            'medecin' => $this->medecin,
            'patient' => $this->patient,
            'assistant' => $this->assistant,
            'admin' => $this->adminProfile(),
            default => null
        };
    }
    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
//     protected function casts(): array
//     {
//         return [
//             'email_verified_at' => 'datetime',
//             'password' => 'hashed',
//         ];
//     }
// }]
}
