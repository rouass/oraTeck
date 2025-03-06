<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Http\JsonResponse; 
use App\Exceptions\InvalidCredentialsException;

class HospitalRepository implements HospitalRepositoryInterface 
{
    public function createHospital(array $data): Hospital
    {
        return Hospital::create($data);
    }

    public function deleteHospital(int $hospitalId): void
    {
        $hospital = Hospital::findOrFail($hospitalId);
        $hospital->delete();
    }
}