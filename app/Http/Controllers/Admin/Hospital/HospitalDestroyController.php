<?php
namespace App\Http\Controllers\Admin\Hospital;
use App\Services\Admin\HospitalService;
use App\Classes\ApiResponseClass;
use App\Exceptions\InvalidCredentialsException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class HospitalDestroyController
{
    protected $hospitalService;
    
    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $this->hospitalService->deleteHospital($id);
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_deleted'), Response::HTTP_OK, true);
        } catch (InvalidCredentialsException $e) {
            ApiResponseClass::throwError($e, trans('messages.admin.hospital_not_found'));
        } catch (\Exception $e) {
            ApiResponseClass::throwError($e, trans('messages.admin.hospital_delete_failed'));
        }
    }

}