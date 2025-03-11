<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Services\Admin\hospitalRepositoryInterface;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\InvalidCredentialsException;

class ShowHospitalController
{
    protected $hospitalRepositoryInterface;

    public function __construct(HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
        $this->hospitalRepositoryInterface = $hospitalRepositoryInterface;
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $hospital = $this->hospitalRepositoryInterface->findById($id);
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_retrieved'), Response::HTTP_OK, true);
        } catch (InvalidCredentialsException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}