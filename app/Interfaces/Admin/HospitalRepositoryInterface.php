<?php

namespace App\Interfaces\Admin;

use App\Models\Hospital;

interface HospitalRepositoryInterface
{
    public function createHospital(array $data): Hospital;
    
    public function deleteHospital(int $hospitalId): void;
}