<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use DateTimeInterface;

class AllergyMedication extends Model
{
    protected $fillable = ['medication_id', 'allergy_id'];

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }

    public function allergy()
    {
        return $this->belongsTo(Allergy::class);
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
    
}