<?php

namespace App\Repositories;

use App\Models\Allergy;
use Illuminate\Database\Eloquent\Collection;
use App\Models\AllergyMedication;

class AllergyRepository
{
    public function createOrUpdate(array $data): Allergy
    {
        return Allergy::firstOrCreate(
            ['name' => $data['name']],
            $data
        );
    }
    
    public function associateWithMedication(int $allergyId, int $medicationId): void
    {
        AllergyMedication::firstOrCreate([
            'medication_id' => $medicationId,
            'allergy_id' => $allergyId
        ]);
    }
}