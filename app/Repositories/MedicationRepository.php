<?php

namespace App\Repositories;

use App\Models\Medication;
use Illuminate\Database\Eloquent\Collection;

class MedicationRepository
{
    public function createOrUpdate(array $data): Medication
    {
        return Medication::updateOrCreate(
            ['name' => $data['name']],
            $data
        );
    }
    
    public function getByName(string $name): ?Medication
    {
        return Medication::where('name', $name)->first();
    }
}