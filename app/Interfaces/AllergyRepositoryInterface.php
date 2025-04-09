<?php

namespace App\Interfaces;

use App\Models\Allergy;
use Illuminate\Database\Eloquent\Collection;

interface AllergyRepositoryInterface
{
    public function getAllergiesByPatientId(int $patientId): Collection;
    public function getAllergiesByMedicationIds(array $medicationIds): Collection;
}