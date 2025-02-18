<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [ 'speciality',];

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
    // public function documentsCreated()
    // {
    //     return $this->hasMany(Document::class, 'owner_id');
    // }
    // public function documentsAccessible()
    // {
    //     return $this->belongsToMany(Document::class, 'document_doctor', 'doctor_id', 'document_id');
    // }
    protected $casts = [
        'created_at' => 'bigInteger',
        'updated_at' => 'bigInteger',
    ];
    public $timestamps = false;

}
