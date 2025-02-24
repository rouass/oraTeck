<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [ 'speciality','user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_doctor', 'doctor_id', 'department_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

}
