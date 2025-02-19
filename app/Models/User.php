<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Passport\HasApiTokens;


class User extends Authenticatable
{
    use HasFactory, Notifiable,  HasApiTokens;

    protected $fillable = [
        'first_name','last_name','email','password','date_of_birth','phone_number' , 'role',

    ];

    protected $casts = [
        'password' => 'hashed',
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

    public function profile()
    {
        return match ($this->role) {
            'medecin' => $this->medecin,
            'patient' => $this->patient,
            'assistant' => $this->assistant,
            'admin' => $this->admin,
            default => null
        };
    }

    protected static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            $latestUser = self::orderBy('user_id', 'desc')->first();

            $nextID = $latestUser ? intval(substr($latestUser->user_id, 3)) + 1 : 1;

            do {
                $model->user_id = 'KH_' . sprintf("%03d", $nextID++);
            } while (self::where('user_id', $model->user_id)->exists());
        });
    }
    public $timestamps = false;

}
