<?php

namespace App\Services\Admin;

use App\Repositories\Admin\HospitalRepository;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Hospital;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse; 
use App\Exceptions\InvalidCredentialsException;

class HospitalService
{
    private HospitalRepository $hospitalRepository;

    public function __construct(HospitalRepository $hospitalRepository)
    {
        $this->hospitalRepository = $hospitalRepository;
    }

    public function addHospital(array $data): Hospital
    {   
        DB::beginTransaction();
        try {
            return $this->hospitalRepository->createHospital($data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }
    
    public function removeHospital(int $hospitalId): void
    {
        DB::beginTransaction();
        try {
            $this->hospitalRepository->deleteHospital($hospitalId);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw new  \Exception(trans('messages.error_occurred'));
        }
    }
}