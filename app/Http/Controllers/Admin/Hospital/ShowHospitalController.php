<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\InvalidCredentialsException;

class ShowHospitalController
{
    public function __construct(private readonly HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $hospital = $this->hospitalRepositoryInterface->findById($id);
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_retrieved'), Response::HTTP_OK, true);
        }catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}