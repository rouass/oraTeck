<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Allergy extends Model
{
    protected $fillable = ['name' , 'severity'];
    
    public function medications()
    {
        return $this->belongsToMany(Medication::class, 'allergy_medications');
    }

    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'allergy_patient')->withPivot(['document_path']);
    }
    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
    public function getId()
    {
        return $this->attributes['id'];
    }
    
    public function setId($value)
    {
        $this->attributes['id'] = $value;
    }

    public function getName()
    {
        return $this->attributes['name'];
    }
    
    public function setName($value)
    {
        $this->attributes['name'] = $value;
    }
    public function getSeverity()
    {
        return $this->attributes['severity'];
    }
    
    public function setSeverity($value)
    {
        $this->attributes['severity'] = $value;
    }
}
