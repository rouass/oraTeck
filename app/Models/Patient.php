<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use DateTimeInterface;
use Illuminate\Support\Str;

class Patient extends Model {
    protected $fillable = [
        'user_id',
        'gender', 
        'blood_group',
        'medical_record_id',
        'access_key',
        'emergency_contact_name',
        'emergency_contact_phone',
        'cin',
        'password_changed'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'id', 'medical_record_id');
    }

    public function allergies()
    {
        return $this->belongsToMany(Allergy::class, 'allergy_patient')->withPivot(['document_path']);
    }

    public function hospitals()
    {
        return $this->belongsToMany(Hospital::class, 'hospital_patient');
    }

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_patient')
            ->withTimestamps();
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_patient')
            ->withPivot(['is_active']);
    }
    
    public function notificationSettings()
    {
        return $this->hasOne(PatientNotificationSetting::class);
    }
    
    public function prescriptionReminders()
    {
        return $this->hasMany(PrescriptionReminder::class);
    }
    
    public function hasEnabledReminders(): bool
    {
        $settings = $this->notificationSettings;
        return $settings ? $settings->receive_prescription_reminders : false;
    }
    
    public function toggleReminders(bool $enabled = null): bool
    {
        $settings = $this->notificationSettings ?? $this->notificationSettings()->create([
            'receive_prescription_notifications' => true,
            'receive_prescription_reminders' => false
        ]);
        
        $settings->receive_prescription_reminders = $enabled ?? !$settings->receive_prescription_reminders;
        $settings->save();
        
        return $settings->receive_prescription_reminders;
    }
    
    public function saveWebPushSubscription(array $subscription): bool
    {
        $settings = $this->notificationSettings ?? $this->notificationSettings()->create([
            'receive_prescription_notifications' => true,
            'receive_prescription_reminders' => false
        ]);
        
        $settings->web_push_enabled = true;
        $settings->web_push_endpoint = $subscription['endpoint'] ?? null;
        $settings->web_push_p256dh = $subscription['keys']['p256dh'] ?? null;
        $settings->web_push_auth = $subscription['keys']['auth'] ?? null;
        
        return $settings->save();
    }

    public function getFullNameAttribute()
    {
        return $this->user->first_name . ' ' . $this->user->last_name;
    }

    public function generateAccessKey()
    {
        $key = random_int(0, 999999);
        $this->access_key  = str_pad($key, 6, 0, STR_PAD_LEFT);
        $this->access_key_expiry = now()->addMonth()->timestamp;
        $this->save();
        
        return $this->access_key;
    }

    public function verifyAccessKey($key)
    {
        return $this->access_key === $key && $this->access_key_expiry > now();
    }

    public function deactivateAccessKey()
    {
        $this->access_key_expiry = now()->subDay();
        $this->save();
    }

    public function needsPasswordChange(): bool
    {
        return !$this->password_changed;
    }

    public function markPasswordChanged()
    {
        $this->password_changed = true;
        $this->save();
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('gender', 'LIKE', "%{$search}%")
                  ->orWhere('blood_group', 'LIKE', "%{$search}%")
                  ->orWhere('emergency_contact_name', 'LIKE', "%{$search}%")
                  ->orWhere('emergency_contact_phone', 'LIKE', "%{$search}%")
                  ->orWhere('cin', 'LIKE', "%{$search}%");
                $q->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('first_name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%");
                });
            });
        }
        
        return $query;
    }

    public function scopeSort(Builder $query, ?string $sortField, ?string $sortDirection): Builder 
    {
        return $query->orderBy($sortField, $sortDirection);
    }

    public function scopeByAccessKey(Builder $query, string $accessKey): Builder
    {
        return $query->where('access_key', $accessKey)
                    ->where('access_key_expiry', '>', now());
    }

    public function getId()
    {
        return $this->attributes['id'];
    }
    
    public function setId($value)
    {
        $this->attributes['id'] = $value;
    }
    
    public function getUserId()
    {
        return $this->attributes['user_id'];
    }
    
    public function setUserId($value)
    {
        $this->attributes['user_id'] = $value;
    }
    
    public function getGender()
    {
        return $this->attributes['gender'];
    }
    
    public function setGender($value)
    {
        $this->attributes['gender'] = $value;
    }
    
    public function getBloodGroup()
    {
        return $this->attributes['blood_group'];
    }
    
    public function setBloodGroup($value)
    {
        $this->attributes['blood_group'] = $value;
    }
    
    public function getMedicalRecordId()
    {
        return $this->attributes['medical_record_id'];
    }
    
    public function setMedicalRecordId($value)
    {
        $this->attributes['medical_record_id'] = $value;
    }

    public function getAccessKey()
    {
        return $this->attributes['access_key'];
    }

    public function setAccessKey($value)
    {
        $this->attributes['access_key'] = $value;
    }
    
    public function getCin()
    {
        return $this->attributes['cin'] ?? null;
    }
    
    public function setCin($value)
    {
        $this->attributes['cin'] = $value;
    }

    public function isRegisteredAtHospital($hospitalId)
    {
        return $this->hospitals()->where('hospital_id', $hospitalId)->exists();
    }

    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}