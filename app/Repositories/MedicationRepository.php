<?php

namespace App\Repositories;

use App\Interfaces\MedicationRepositoryInterface;
use App\Models\Medication;
use Illuminate\Database\Eloquent\Collection;

class MedicationRepository implements MedicationRepositoryInterface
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
    
    public function getMedicationsByIds(array $medicationIds): Collection
    {
        return Medication::whereIn('id', $medicationIds)->get();
    }
}