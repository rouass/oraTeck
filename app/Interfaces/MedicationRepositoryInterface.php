<?php

namespace App\Interfaces;

use App\Models\Medication;
use Illuminate\Database\Eloquent\Collection;

interface MedicationRepositoryInterface {
    public function getMedicationsByIds(array $medicationIds): Collection;
    public function getDosageOptions(int $id): array;
    public function findByName(string $name): ?Medication;
    public function searchByName(string $query): Collection;
    public function createMedication(array $medicationData): Medication;
}