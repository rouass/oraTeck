<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
<<<<<<< HEAD
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class HospitalRepository extends BaseRepository
{
    public function __construct(Hospital $hospital)
    {
        parent::__construct($hospital);
=======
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
>>>>>>> 01386e3c0b560c4925b681c6c5cf30d684fc6192
    }
}