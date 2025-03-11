<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\HospitalUpdateRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;
use App\Interfaces\Admin\HospitalRepositoryInterface;

class HospitalUpdateController
{
    protected $hospitalRepositoryInterface;

    public function __construct(HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
        $this->hospitalRepositoryInterface = $hospitalRepositoryInterface;
    }

    public function __invoke(HospitalUpdateRequest $request, $id): JsonResponse
    {
        try {
            $hospital = $this->hospitalRepositoryInterface->update($id, $request->validated());
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_updated'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }
}