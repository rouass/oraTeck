<?php

namespace App\Interfaces;

use App\Models\Medication;
use Illuminate\Database\Eloquent\Collection;

interface MedicationRepositoryInterface
{
    public function getMedicationsByIds(array $medicationIds): Collection;
    public function getDosageOptions(int $id): array;
}