<?php
namespace App\Http\Controllers\Admin\Hospital;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\InvalidCredentialsException;

class HospitalShowController
{
    protected $hospitalService;

    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $hospital = $this->hospitalService->getHospitalById($id);
            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_retrieved'), Response::HTTP_OK, true);
        } catch (InvalidCredentialsException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
    
}